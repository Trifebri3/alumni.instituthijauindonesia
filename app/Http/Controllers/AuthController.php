<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if (Session::has('api_token') && Session::has('user')) {
            return redirect()->route('dashboard');
        }

        $ssoError = match ($request->query('error')) {
            'account_not_registered' => 'Akun Google Anda belum terdaftar. Portal Alumni hanya menerima login — silakan daftar akun terlebih dahulu di Portal Program (program.instituthijauindonesia.or.id).',
            'account_blocked' => 'Akun Anda sedang ditangguhkan/diblokir oleh admin program. Silakan hubungi pihak penyelenggara.',
            'google_failed' => 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.',
            default => null,
        };

        return view('auth.login', compact('ssoError'));
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $apiUrl = config('services.master.api_url', 'https://program.instituthijauindonesia.or.id/api');

        try {
            $response = Http::withoutVerifying()->timeout(15)->post($apiUrl . '/auth/login', [
                'email' => $request->email,
                'password' => $request->password,
            ]);
        } catch (\Throwable $e) {
            Log::error('Alumni Login API Error: ' . $e->getMessage());
            return back()->with('error', 'Tidak dapat terhubung ke server Portal Program. Silakan coba lagi.')->withInput();
        }

        if ($response->successful() && isset($response->json()['data']['token'], $response->json()['data']['user'])) {
            return $this->establishSession($request, $response->json()['data'], 'Berhasil masuk ke Portal Alumni!');
        }

        return back()->with('error', $response->json()['message'] ?? 'Email atau password salah.')->withInput();
    }

    /**
     * Arahkan user ke Google OAuth melalui Portal Program (Master Identity)
     * dengan intended=alumni agar kembali ke Portal Alumni membawa one-time SSO token.
     */
    public function redirectToGoogle()
    {
        $masterWebUrl = config('services.master.web_url', 'https://program.instituthijauindonesia.or.id');

        return redirect()->away(rtrim($masterWebUrl, '/') . '/auth/google?intended=alumni');
    }

    /**
     * Terima one-time SSO token dari Portal Program, tukar via API server-to-server,
     * dan simpan sesi akun + role + data alumni secara lengkap.
     */
    public function ssoCallback(Request $request)
    {
        $token = (string) $request->query('token', '');

        if (strlen($token) !== 64) {
            return redirect()->route('login')->with('error', 'Token SSO tidak valid atau tidak ditemukan. Silakan login kembali.');
        }

        $apiUrl = config('services.master.api_url', 'https://program.instituthijauindonesia.or.id/api');

        try {
            $response = Http::withoutVerifying()->timeout(15)->post($apiUrl . '/sso/validate', [
                'token' => $token,
            ]);
        } catch (\Throwable $e) {
            Log::error('Alumni SSO Validate Error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Gagal memverifikasi sesi SSO ke Portal Program. Silakan coba lagi.');
        }

        if ($response->successful() && isset($response->json()['data']['token'], $response->json()['data']['user'])) {
            return $this->establishSession($request, $response->json()['data'], 'Berhasil masuk ke Portal Alumni melalui SSO!');
        }

        $message = $response->json()['message'] ?? 'Sesi SSO tidak valid atau telah kedaluwarsa. Silakan login kembali.';
        return redirect()->route('login')->with('error', $message);
    }

    private function establishSession(Request $request, array $data, string $message)
    {
        $request->session()->regenerate();

        Session::put('api_token', $data['token']);
        Session::put('user', $data['user']);
        Session::put('my_programs', $data['programs'] ?? []);
        Session::put('last_synced_at', 0); // Paksa sync profil & sertifikat alumni pada request awal

        self::syncAlumniDataFromMaster(true);

        return redirect()->route('dashboard')->with('success', $message);
    }

    /**
     * Sinkronisasi profil, role, riwayat alumni, dan sertifikat dari Portal Program.
     */
    public static function syncAlumniDataFromMaster(bool $force = false): bool
    {
        $apiToken = Session::get('api_token');
        if (empty($apiToken)) {
            return false;
        }

        $lastSynced = (int) Session::get('last_synced_at', 0);
        if (!$force && $lastSynced > 0 && (now()->timestamp - $lastSynced) < 300) {
            return true;
        }

        $apiUrl = config('services.master.api_url', 'https://program.instituthijauindonesia.or.id/api');
        $anySuccess = false;

        try {
            $alumniMe = Http::withoutVerifying()->timeout(5)->withToken($apiToken)->get($apiUrl . '/alumni/me');
            if ($alumniMe->successful() && is_array($alumniMe->json('data'))) {
                $me = $alumniMe->json('data');
                $currentUser = Session::get('user', []);
                Session::put('user', [
                    'id' => $me['id'] ?? ($currentUser['id'] ?? null),
                    'name' => $me['name'] ?? ($currentUser['name'] ?? ''),
                    'email' => $me['email'] ?? ($currentUser['email'] ?? ''),
                    'avatar' => $me['avatar'] ?? ($currentUser['avatar'] ?? null),
                    'role' => $me['role'] ?? ($currentUser['role'] ?? 'student'),
                    'roles' => $me['roles'] ?? ($currentUser['roles'] ?? []),
                    'managed_program_ids' => $me['managed_program_ids'] ?? ($currentUser['managed_program_ids'] ?? []),
                ]);
                Session::put('alumni_profile', $me['alumni_profile'] ?? null);
                Session::put('is_verified_alumni_flag', (bool) ($me['is_verified_alumni'] ?? false));
                Session::put('has_piagam_flag', (bool) ($me['has_piagam'] ?? false));
                $anySuccess = true;
            }

            $alumniPrograms = Http::withoutVerifying()->timeout(5)->withToken($apiToken)->get($apiUrl . '/alumni/programs');
            if ($alumniPrograms->successful() && is_array($alumniPrograms->json('data'))) {
                Session::put('alumni_programs', $alumniPrograms->json('data'));
                $anySuccess = true;
            }

            $alumniCerts = Http::withoutVerifying()->timeout(5)->withToken($apiToken)->get($apiUrl . '/alumni/certificates');
            if ($alumniCerts->successful() && is_array($alumniCerts->json('data'))) {
                Session::put('alumni_certificates', $alumniCerts->json('data'));
                $anySuccess = true;
            }

            $passedPrograms = Http::withoutVerifying()->timeout(5)->withToken($apiToken)->get($apiUrl . '/user/programs');
            if ($passedPrograms->successful() && is_array($passedPrograms->json('data'))) {
                Session::put('my_programs', $passedPrograms->json('data'));
                $anySuccess = true;
            }

            Session::put('last_synced_at', now()->timestamp);
            return $anySuccess;
        } catch (\Throwable $e) {
            Log::warning('Alumni Session Sync Warning: ' . $e->getMessage());
            return false;
        }
    }

    public function syncSession()
    {
        $synced = self::syncAlumniDataFromMaster(true);

        if ($synced) {
            return back()->with('success', 'Data alumni, program, dan sertifikat berhasil disinkronkan dari Portal Program.');
        }

        return back()->with('error', 'Gagal menyinkronkan data dari Portal Program. Silakan coba lagi.');
    }

    public function logout(Request $request)
    {
        Session::forget([
            'api_token',
            'user',
            'my_programs',
            'alumni_profile',
            'alumni_programs',
            'alumni_certificates',
            'is_verified_alumni_flag',
            'has_piagam_flag',
            'last_synced_at',
        ]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari Portal Alumni.');
    }
}

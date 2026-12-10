<?php

namespace App\Services;

use App\Models\AlumniChapter;
use App\Models\AlumniProfile;
use Illuminate\Support\Facades\Session;

class AlumniNetworkService
{
    public static function isVerifiedAlumniFromSession(): bool
    {
        $user = Session::get('user', []);
        $role = $user['role'] ?? 'student';
        if (in_array($role, ['super_admin', 'admin_program'], true)) {
            return true;
        }

        if (Session::get('is_verified_alumni_flag', false) || Session::get('has_piagam_flag', false)) {
            return true;
        }

        if (!empty(Session::get('alumni_profile'))) {
            return true;
        }

        if (!empty(Session::get('alumni_programs')) || !empty(Session::get('alumni_certificates'))) {
            return true;
        }

        return false;
    }

    public static function syncProfileFromSession(): ?AlumniProfile
    {
        $user = Session::get('user', []);
        if (empty($user['email'])) {
            return null;
        }

        $alumniProfileData = Session::get('alumni_profile');
        $alumniPrograms = collect(Session::get('alumni_programs', []))->pluck('program_name')->filter()->values()->all();
        $myPrograms = collect(Session::get('my_programs', []))->pluck('program_name')->filter()->values()->all();
        $certPrograms = collect(Session::get('alumni_certificates', []))->pluck('program_name')->filter()->values()->all();
        $allPrograms = array_values(array_unique(array_merge($alumniPrograms, $myPrograms, $certPrograms)));

        $profile = AlumniProfile::firstOrNew(['email' => $user['email']]);
        $profile->master_user_id = $user['id'] ?? $profile->master_user_id;
        $profile->name = $user['name'] ?? ($profile->name ?: 'Alumni IHI');
        if (empty($profile->slug)) {
            $baseSlug = \Illuminate\Support\Str::slug($profile->name) ?: 'alumni';
            $slug = $baseSlug;
            $i = 2;
            while (AlumniProfile::where('slug', $slug)->where('id', '!=', $profile->id ?? 0)->exists()) {
                $slug = $baseSlug . '-' . $i++;
            }
            $profile->slug = $slug;
        }
        $profile->avatar_url = $user['avatar'] ?? ($alumniProfileData['photo_url'] ?? $profile->avatar_url);
        $profile->role = $user['role'] ?? ($profile->role ?: 'student');
        $profile->membership_status = self::isVerifiedAlumniFromSession() ? 'verified_alumni' : 'registered';
        if (!empty($alumniProfileData['alumni_number'])) {
            $profile->alumni_number = $alumniProfileData['alumni_number'];
        } elseif (empty($profile->alumni_number)) {
            $nextNum = (AlumniProfile::max('id') ?? 0) + 1;
            $profile->alumni_number = sprintf('IHI-%s-%04d', now()->format('Y'), $nextNum);
        }
        if (empty($profile->bio) && !empty($alumniProfileData['bio'])) {
            $profile->bio = $alumniProfileData['bio'];
        }
        if (!empty($allPrograms)) {
            $profile->programs_json = $allPrograms;
        }
        $profile->last_active_at = now();
        $profile->save();

        self::recomputeEmblemsAndScore($profile);

        return $profile->fresh();
    }

    public static function recomputeEmblemsAndScore(AlumniProfile $profile): void
    {
        $emblems = [];
        $programs = $profile->programs_json ?? [];
        foreach ($programs as $prog) {
            $emblems[] = ['label' => $prog, 'type' => 'program', 'tier' => 'official'];
        }

        $verifiedReports = $profile->impactReports()->where('verification_status', 'verified')->count();
        $articlesCount = $profile->posts()->where('post_type', 'article')->count();
        $postsCount = $profile->posts()->count();
        $chaptersCount = $profile->chapters()->count();

        if ($verifiedReports >= 1) {
            $emblems[] = ['label' => 'Impact Creator', 'type' => 'achievement', 'tier' => 'gold'];
        }
        if ($articlesCount >= 1) {
            $emblems[] = ['label' => 'Published Author', 'type' => 'achievement', 'tier' => 'emerald'];
        }
        if ($chaptersCount >= 1) {
            $emblems[] = ['label' => 'Community Builder', 'type' => 'achievement', 'tier' => 'sky'];
        }
        if ($postsCount >= 1) {
            $emblems[] = ['label' => 'Verified Contributor', 'type' => 'achievement', 'tier' => 'teal'];
        }

        $score = (count($programs) * 20) + ($verifiedReports * 30) + ($articlesCount * 15) + ($postsCount * 5) + ($chaptersCount * 10);

        $profile->forceFill([
            'emblems_json' => $emblems,
            'impact_score' => $score,
        ])->saveQuietly();
    }

    public static function ensureDefaultChapters(): void
    {
        if (AlumniChapter::count() > 0) {
            return;
        }

        $defaults = [
            ['slug' => 'jawa-barat', 'name' => 'Alumni Jawa Barat', 'chapter_type' => 'regional', 'region_or_topic' => 'Jawa Barat', 'description' => 'Jaringan kolaborasi aksi lingkungan dan kepemimpinan alumni wilayah Jawa Barat.', 'coordinator_name' => 'Koordinator Wilayah Jabar'],
            ['slug' => 'jabodetabek', 'name' => 'Alumni Jabodetabek', 'chapter_type' => 'regional', 'region_or_topic' => 'DKI Jakarta & Sekitarnya', 'description' => 'Komunitas alumni Jabodetabek untuk diskusi kebijakan, mentoring, dan proyek sosial.', 'coordinator_name' => 'Koordinator Jabodetabek'],
            ['slug' => 'jawa-tengah', 'name' => 'Alumni Jawa Tengah', 'chapter_type' => 'regional', 'region_or_topic' => 'Jawa Tengah', 'description' => 'Pusat kolaborasi proyek masyarakat dan edukasi lingkungan di Jawa Tengah.', 'coordinator_name' => 'Koordinator Jateng'],
            ['slug' => 'sumatera', 'name' => 'Alumni Sumatera', 'chapter_type' => 'regional', 'region_or_topic' => 'Sumatera', 'description' => 'Jaringan alumni lintas provinsi Sumatera untuk konservasi dan ketahanan pangan.', 'coordinator_name' => 'Koordinator Sumatera'],
            ['slug' => 'environmental-tech', 'name' => 'Environmental Technology', 'chapter_type' => 'thematic', 'region_or_topic' => 'Teknologi Hijau & IoT', 'description' => 'Ruang kolaborasi riset teknologi lingkungan, data iklim, dan inovasi digital.', 'coordinator_name' => 'Lead Environmental Tech'],
            ['slug' => 'climate-action', 'name' => 'Climate Action & Sustainability', 'chapter_type' => 'thematic', 'region_or_topic' => 'Aksi Iklim & Ekonomi Sirkular', 'description' => 'Gerakan bersama mitigasi perubahan iklim, zero waste, dan edukasi publik.', 'coordinator_name' => 'Lead Climate Action'],
        ];

        foreach ($defaults as $ch) {
            AlumniChapter::create($ch);
        }
    }

    public static function syncAllFromProgram(bool $fresh = false): array
    {
        $apiUrl = rtrim((string) config('services.master.api_url'), '/');
        $headers = array_filter([
            'X-ALUMNI-CLIENT-KEY' => config('services.master.alumni_client_key'),
            'X-LMS-API-KEY' => config('services.master.api_key'),
            'Accept' => 'application/json',
        ]);

        $response = \Illuminate\Support\Facades\Http::timeout(25)
            ->withHeaders($headers)
            ->get($apiUrl . '/alumni/directory-sync');

        if (! $response->successful()) {
            return [
                'success' => false,
                'synced' => 0,
                'message' => 'Gagal menghubungi API Program (' . $response->status() . ')',
            ];
        }

        $items = $response->json('data', []);
        $synced = 0;
        $syncedEmails = [];

        foreach ($items as $item) {
            if (empty($item['email']) || in_array($item['role'] ?? 'student', ['super_admin', 'admin_program'], true)) {
                continue;
            }

            $syncedEmails[] = $item['email'];

            $profile = AlumniProfile::firstOrNew(['email' => $item['email']]);
            $profile->master_user_id = $item['master_user_id'] ?? $profile->master_user_id;
            $profile->name = $item['name'] ?? ($profile->name ?: 'Alumni IHI');
            if (empty($profile->slug)) {
                $baseSlug = \Illuminate\Support\Str::slug($profile->name) ?: 'alumni';
                $slug = $baseSlug;
                $counter = 2;
                while (AlumniProfile::where('slug', $slug)->where('id', '!=', $profile->id ?? 0)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }
                $profile->slug = $slug;
            }
            $profile->avatar_url = $item['avatar'] ?? $profile->avatar_url;
            $profile->role = $item['role'] ?? ($profile->role ?: 'student');
            if (! in_array($profile->membership_status, ['suspended', 'alumni_inactive'], true)) {
                $profile->membership_status = 'verified_alumni';
            }
            if (! empty($item['nomor_induk_list']) && is_array($item['nomor_induk_list'])) {
                $profile->alumni_number = implode(', ', $item['nomor_induk_list']);
            } elseif (! empty($item['alumni_number'])) {
                $profile->alumni_number = $item['alumni_number'];
            }
            $profile->bio = $profile->bio ?: ($item['bio'] ?? null);
            $profile->province = $profile->province ?: ($item['province'] ?? null);
            $profile->city = $profile->city ?: ($item['city'] ?? null);
            $profile->profession = $profile->profession ?: ($item['profession'] ?? null);
            $profile->organization = $profile->organization ?: ($item['organization'] ?? null);
            $profile->programs_json = ! empty($item['programs']) ? $item['programs'] : ($profile->programs_json ?? []);
            $profile->is_public_portfolio = $profile->exists ? $profile->is_public_portfolio : true;
            $profile->save();

            self::recomputeEmblemsAndScore($profile);
            $synced++;
        }

        $demoted = 0;
        if ($fresh) {
            AlumniProfile::where('email', 'like', '%@demo-alumni.ihi.or.id')->delete();
        }
        if ($response->json('success') === true) {
            $demoteQuery = AlumniProfile::where('membership_status', 'verified_alumni')
                ->where(function ($q) {
                    $q->whereNull('role')->orWhereNotIn('role', ['super_admin', 'admin_program']);
                });
            if (! $fresh) {
                $demoteQuery->where('email', 'not like', '%@demo-alumni.ihi.or.id');
            }
            if (! empty($syncedEmails)) {
                $demoteQuery->whereNotIn('email', $syncedEmails);
            }
            $demoted = $demoteQuery->update([
                'membership_status' => 'registered',
                'is_public_portfolio' => false,
                'is_featured' => false,
            ]);
        }

        return [
            'success' => true,
            'synced' => $synced,
            'demoted' => $demoted,
            'message' => "Berhasil menyinkronkan {$synced} akun alumni terverifikasi dari Portal Program" . ($demoted > 0 ? " ({$demoted} akun non-alumni dibersihkan)." : '.'),
        ];
    }
}

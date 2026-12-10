<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AlumniSsoLoginTest extends TestCase
{
    use RefreshDatabase;
    public function test_login_page_shows_google_sso_and_redirects_to_portal_program_with_alumni_intent(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Portal')
            ->assertSee('Masuk dengan Google')
            ->assertSee(route('login.google'));

        $this->get(route('login.google'))
            ->assertRedirect(config('services.master.web_url') . '/auth/google?intended=alumni');
    }

    public function test_sso_callback_authenticates_alumni_and_renders_dashboard_with_programs_and_certificates(): void
    {
        Http::fake([
            '*/sso/validate' => Http::response([
                'status' => 'success',
                'data' => [
                    'token' => 'sanctum-alumni-token',
                    'user' => [
                        'id' => 44,
                        'name' => 'Dewi Alumni',
                        'email' => 'dewi@example.com',
                        'avatar' => 'https://lh3.googleusercontent.com/dewi.jpg',
                        'role' => 'student',
                        'roles' => [],
                        'managed_program_ids' => [],
                    ],
                    'programs' => [
                        [
                            'program_id' => 12,
                            'program_name' => 'Sekolah Hijau Angkatan 1',
                            'program_description' => 'Program unggulan',
                            'nomor_induk' => 'IHI-044',
                        ],
                    ],
                ],
            ], 200),
            '*/alumni/me' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 44,
                    'name' => 'Dewi Alumni',
                    'email' => 'dewi@example.com',
                    'avatar' => 'https://lh3.googleusercontent.com/dewi.jpg',
                    'role' => 'student',
                    'roles' => [],
                    'alumni_profile' => [
                        'alumni_number' => 'ALM-IHI-2026-044',
                        'uuid' => 'uuid-alumni-44',
                        'bio' => 'Aktivis lingkungan',
                        'photo_url' => null,
                    ],
                ],
            ], 200),
            '*/alumni/programs' => Http::response([
                'success' => true,
                'data' => [
                    [
                        'uuid' => 'prog-uuid-1',
                        'program_name' => 'Sekolah Hijau Angkatan 1',
                        'year' => '2026',
                        'extra_info' => null,
                    ],
                ],
            ], 200),
            '*/alumni/certificates' => Http::response([
                'success' => true,
                'data' => [
                    [
                        'uuid' => 'cert-uuid-1',
                        'certificate_number' => 'CERT-IHI-044',
                        'program_name' => 'Sekolah Hijau Angkatan 1',
                        'year' => '2026',
                        'download_url' => 'https://program.instituthijauindonesia.or.id/alumni/certificate/cert-uuid-1/download',
                        'verification_url' => 'https://program.instituthijauindonesia.or.id/verify-alumni/cert-uuid-1',
                    ],
                ],
            ], 200),
            '*/user/programs' => Http::response([
                'status' => 'success',
                'data' => [
                    [
                        'program_id' => 12,
                        'program_name' => 'Sekolah Hijau Angkatan 1',
                        'program_description' => 'Program unggulan',
                        'nomor_induk' => 'IHI-044',
                    ],
                ],
            ], 200),
        ]);

        $this->get('/sso/callback?token=' . str_repeat('e', 64))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('api_token', 'sanctum-alumni-token')
            ->assertSessionHas('user.email', 'dewi@example.com');

        $this->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Dewi Alumni')
            ->assertSee('ALM-IHI-2026-044')
            ->assertSee('Sekolah Hijau Angkatan 1')
            ->assertSee('CERT-IHI-044');
    }

    public function test_email_password_login_and_logout_work_with_role_display(): void
    {
        Http::fake([
            '*/auth/login' => Http::response([
                'status' => 'success',
                'data' => [
                    'token' => 'sanctum-superadmin-alumni',
                    'user' => [
                        'id' => 1,
                        'name' => 'Super Admin IHI',
                        'email' => 'super@example.com',
                        'avatar' => null,
                        'role' => 'super_admin',
                        'roles' => ['Super Admin'],
                        'managed_program_ids' => [],
                    ],
                    'programs' => [],
                ],
            ], 200),
            '*/alumni/me' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 1,
                    'name' => 'Super Admin IHI',
                    'email' => 'super@example.com',
                    'avatar' => null,
                    'role' => 'super_admin',
                    'roles' => ['Super Admin'],
                    'alumni_profile' => null,
                ],
            ], 200),
            '*/alumni/programs' => Http::response(['success' => true, 'data' => []], 200),
            '*/alumni/certificates' => Http::response(['success' => true, 'data' => []], 200),
            '*/user/programs' => Http::response(['status' => 'success', 'data' => []], 200),
        ]);

        $this->post(route('login.process'), [
            'email' => 'super@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Super Admin')
            ->assertSee('Super Admin IHI');

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_sso_callback_rejects_invalid_token(): void
    {
        $this->get('/sso/callback?token=invalid')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');
    }

    public function test_non_alumni_without_piagam_is_blocked_from_dashboard(): void
    {
        Http::fake([
            '*/sso/validate' => Http::response([
                'status' => 'success',
                'data' => [
                    'token' => 'non-alumni-token',
                    'user' => [
                        'id' => 88,
                        'name' => 'Calon Peserta',
                        'email' => 'calon@example.com',
                        'role' => 'student',
                        'roles' => [],
                    ],
                    'programs' => [],
                ],
            ], 200),
            '*/alumni/me' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 88,
                    'name' => 'Calon Peserta',
                    'email' => 'calon@example.com',
                    'role' => 'student',
                    'roles' => [],
                    'has_piagam' => false,
                    'is_verified_alumni' => false,
                    'alumni_profile' => null,
                ],
            ], 200),
            '*/alumni/programs' => Http::response(['success' => true, 'data' => []], 200),
            '*/alumni/certificates' => Http::response(['success' => true, 'data' => []], 200),
            '*/user/programs' => Http::response(['status' => 'success', 'data' => []], 200),
        ]);

        $this->get('/sso/callback?token=' . str_repeat('f', 64))
            ->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertStatus(403)
            ->assertSee('Akses Dashboard Diblokir Sementara');

        $this->get(route('network.feed'))->assertStatus(403);
        $this->post(route('network.impact-map.store'), ['title' => 'Test'])->assertStatus(403);
    }

    public function test_verified_alumni_can_use_feed_impact_map_directory_opportunities_and_chapters(): void
    {
        $this->withSession([
            'api_token' => 'verified-token',
            'user' => [
                'id' => 44,
                'name' => 'Dewi Alumni',
                'email' => 'dewi@example.com',
                'role' => 'student',
            ],
            'is_verified_alumni_flag' => true,
            'has_piagam_flag' => true,
            'my_programs' => [['program_id' => 12, 'program_name' => 'Green Leadership Indonesia']],
            'last_synced_at' => now()->timestamp,
        ]);

        $this->get(route('dashboard'))->assertOk()->assertSee('ALUMNI DIGITAL ID');
        $this->post(route('network.feed.store'), [
            'post_type' => 'article',
            'title' => 'Aksi Zero Waste Bandung',
            'content' => 'Berhasil mengurangi 500kg sampah plastik.',
            'hashtags' => 'ZeroWaste,ClimateAction',
        ])->assertRedirect();

        $this->get(route('network.feed'))->assertOk()->assertSee('Aksi Zero Waste Bandung');
        $this->get(route('network.impact-map'))->assertOk()->assertSee('INDONESIA ALUMNI IMPACT MAP');
        $this->get(route('network.directory'))->assertOk()->assertSee('Dewi Alumni');
        $this->get(route('network.opportunities'))->assertOk()->assertSee('Opportunity Center');
        $this->get(route('network.chapters'))->assertOk()->assertSee('Alumni Jawa Barat');
        $this->get(route('network.knowledge'))->assertOk()->assertSee('Aksi Zero Waste Bandung');

        // User biasa tidak bisa akses meja admin
        $this->get(route('network.admin'))->assertStatus(403);

        // Admin Program bisa ACC laporan dampak, takedown postingan, & kirim teguran, tapi tidak bisa ubah status keanggotaan (Super Admin only)
        $post = \App\Models\ImpactPost::first();
        $alumniProfile = \App\Models\AlumniProfile::where('email', 'dewi@example.com')->first();

        $this->withSession([
            'api_token' => 'admin-prog-token',
            'user' => ['id' => 10, 'name' => 'Admin Program', 'email' => 'ap@instituthijauindonesia.or.id', 'role' => 'admin_program'],
            'is_verified_alumni_flag' => true,
            'last_synced_at' => now()->timestamp,
        ]);

        $this->get(route('network.admin'))->assertOk()->assertSee('Moderasi &amp; ACC', false);
        $this->post(route('network.admin.post.moderate', $post), ['action' => 'takedown', 'reason' => 'Spam'])->assertRedirect();
        $this->assertDatabaseHas('impact_posts', ['id' => $post->id, 'moderation_status' => 'taken_down']);

        $this->post(route('network.admin.alumni.warn', $alumniProfile), ['severity' => 'sedang', 'reason' => 'Pelanggaran etika'])->assertRedirect();
        $this->assertDatabaseHas('alumni_warnings', ['alumni_profile_id' => $alumniProfile->id, 'severity' => 'sedang']);

        $this->post(route('network.admin.alumni.status', $alumniProfile), ['membership_status' => 'suspended'])->assertStatus(403);

        // Super Admin bisa management & ubah status keanggotaan keseluruhan platform
        $this->withSession([
            'api_token' => 'super-admin-token',
            'user' => ['id' => 1, 'name' => 'Super Admin', 'email' => 'dti@instituthijauindonesia.or.id', 'role' => 'super_admin'],
            'is_verified_alumni_flag' => true,
            'last_synced_at' => now()->timestamp,
        ]);

        $this->get(route('network.admin'))->assertOk()->assertSee('Management Platform (Super Admin)');
        $this->post(route('network.admin.alumni.status', $alumniProfile), ['membership_status' => 'under_review'])->assertRedirect();
        $this->assertDatabaseHas('alumni_profiles', ['id' => $alumniProfile->id, 'membership_status' => 'under_review']);
    }

    public function test_public_alumni_impact_gallery_pages_are_accessible_without_login(): void
    {
        $alumni = \App\Models\AlumniProfile::create([
            'master_user_id' => 99,
            'name' => 'Tri Febriansah',
            'slug' => 'tri-febriansah',
            'email' => 'tri@instituthijauindonesia.or.id',
            'headline' => 'Environmental Technologist',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'membership_status' => 'verified_alumni',
            'is_featured' => true,
            'alumni_number' => 'IHI-2026-0099',
            'programs_json' => [['program_name' => 'Green Leadership Indonesia', 'batch' => '2026']],
            'skills_json' => ['AI', 'Sustainability'],
        ]);

        $story = \App\Models\ImpactPost::create([
            'alumni_profile_id' => $alumni->id,
            'post_type' => 'article',
            'title' => 'Membangun Ekosistem Digital Hijau',
            'content' => 'Cerita perjalanan membangun teknologi untuk lingkungan.',
            'moderation_status' => 'published',
            'is_featured' => true,
            'published_at' => now(),
        ]);

        $achievement = \App\Models\ImpactPost::create([
            'alumni_profile_id' => $alumni->id,
            'post_type' => 'achievement',
            'title' => 'National Green Innovation Award 2026',
            'content' => 'Penghargaan inovasi teknologi lingkungan tingkat nasional.',
            'moderation_status' => 'published',
            'published_at' => now(),
        ]);

        $project = \App\Models\ImpactPost::create([
            'alumni_profile_id' => $alumni->id,
            'post_type' => 'project',
            'title' => 'Solar Smart Irrigation',
            'content' => 'Sistem irigasi pintar bertenaga surya untuk petani lokal.',
            'location' => 'Kabupaten Bandung, Jawa Barat',
            'moderation_status' => 'published',
            'published_at' => now(),
        ]);

        $this->get('/')->assertOk()->assertSee('Tri Febriansah')->assertSee('Membangun Ekosistem Digital Hijau');
        $this->get('/explore')->assertOk()->assertSee('Tri Febriansah');
        $this->get('/stories')->assertOk()->assertSee('Membangun Ekosistem Digital Hijau');
        $this->get('/activities')->assertOk();
        $this->get('/achievements')->assertOk()->assertSee('National Green Innovation Award 2026');
        $this->get('/projects')->assertOk()->assertSee('Solar Smart Irrigation');
        $this->get('/impact-map')->assertOk()->assertSee('INDONESIA ALUMNI IMPACT MAP');
        $this->get('/alumni/tri-febriansah')->assertOk()->assertSee('Environmental Technologist')->assertSee('Solar Smart Irrigation');
        $this->get('/showcase/' . $story->id)->assertOk()->assertSee('Membangun Ekosistem Digital Hijau');
        $this->get('/showcase/' . $achievement->id)->assertOk()->assertSee('National Green Innovation Award 2026');
        $this->get('/showcase/' . $project->id)->assertOk()->assertSee('Solar Smart Irrigation');
    }

    public function test_presentation_seeder_populates_dummy_alumni_posts_and_map_reports(): void
    {
        $this->seed(\Database\Seeders\AlumniPresentationSeeder::class);

        $this->assertGreaterThanOrEqual(6, \App\Models\AlumniProfile::count());
        $this->assertGreaterThanOrEqual(8, \App\Models\ImpactPost::count());
        $this->assertGreaterThanOrEqual(6, \App\Models\ImpactReport::where('verification_status', 'verified')->count());
        $this->get('/')->assertOk()->assertSee('Nadia Lestari');
        $this->get('/impact-map')->assertOk()->assertSee('Instalasi Microgrid Surya Komunal Pesisir');
    }

    public function test_admin_can_bulk_sync_all_verified_alumni_from_program_api(): void
    {
        Http::fake([
            '*/alumni/directory-sync' => Http::response([
                'success' => true,
                'count' => 2,
                'data' => [
                    [
                        'master_user_id' => 501,
                        'name' => 'Budi Alumni Program',
                        'email' => 'budi.alumni@example.com',
                        'avatar' => 'https://example.com/budi.jpg',
                        'role' => 'student',
                        'alumni_number' => 'IHI-2026-0501',
                        'province' => 'Jawa Timur',
                        'city' => 'Surabaya',
                        'programs' => [['program_id' => 1, 'program_name' => 'Green Leadership Indonesia', 'batch' => '2026']],
                    ],
                    [
                        'master_user_id' => 502,
                        'name' => 'Rina Alumni Program',
                        'email' => 'rina.alumni@example.com',
                        'avatar' => null,
                        'role' => 'student',
                        'alumni_number' => 'IHI-2026-0502',
                        'province' => 'Bali',
                        'city' => 'Denpasar',
                        'programs' => [['program_id' => 2, 'program_name' => 'Youth Climate Innovation Lab', 'batch' => '2026']],
                    ],
                ],
            ], 200),
        ]);

        $this->withSession([
            'api_token' => 'super-admin-token',
            'user' => ['id' => 1, 'name' => 'Super Admin', 'email' => 'dti@instituthijauindonesia.or.id', 'role' => 'super_admin'],
            'is_verified_alumni_flag' => true,
            'last_synced_at' => now()->timestamp,
        ]);

        \App\Models\AlumniProfile::create([
            'master_user_id' => 999,
            'name' => 'Peserta Bukan Alumni',
            'email' => 'peserta.only@example.com',
            'role' => 'student',
            'membership_status' => 'verified_alumni',
            'is_public_portfolio' => true,
        ]);

        $this->post(route('network.admin.alumni.sync'))->assertRedirect();
        $this->assertDatabaseHas('alumni_profiles', ['email' => 'budi.alumni@example.com', 'city' => 'Surabaya', 'membership_status' => 'verified_alumni']);
        $this->assertDatabaseHas('alumni_profiles', ['email' => 'rina.alumni@example.com', 'province' => 'Bali', 'membership_status' => 'verified_alumni']);
        $this->assertDatabaseHas('alumni_profiles', ['email' => 'peserta.only@example.com', 'membership_status' => 'registered', 'is_public_portfolio' => 0]);
    }
}

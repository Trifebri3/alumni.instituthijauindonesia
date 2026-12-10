<?php

namespace App\Http\Controllers;

use App\Models\AlumniChapter;
use App\Models\AlumniOpportunity;
use App\Models\AlumniProfile;
use App\Models\AlumniWarning;
use App\Models\ImpactPost;
use App\Models\ImpactPostComment;
use App\Models\ImpactPostLike;
use App\Models\ImpactReport;
use App\Services\AlumniNetworkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AlumniNetworkController extends Controller
{
    public function dashboard()
    {
        AuthController::syncAlumniDataFromMaster();
        AlumniNetworkService::ensureDefaultChapters();

        $profile = AlumniNetworkService::syncProfileFromSession();
        $user = Session::get('user', []);
        $myPrograms = Session::get('my_programs', []);
        $alumniProfile = Session::get('alumni_profile');
        $alumniPrograms = Session::get('alumni_programs', []);
        $alumniCertificates = Session::get('alumni_certificates', []);

        $recentReports = $profile ? $profile->impactReports()->latest()->take(5)->get() : collect();
        $recentPosts = $profile ? $profile->posts()->latest()->take(5)->get() : collect();

        $networkStats = [
            'verified_alumni' => AlumniProfile::nonAdmin()->where('membership_status', 'verified_alumni')->count(),
            'verified_impacts' => ImpactReport::where('verification_status', 'verified')->count(),
            'total_beneficiaries' => (int) ImpactReport::where('verification_status', 'verified')->sum('beneficiaries_count'),
            'articles_count' => ImpactPost::where('post_type', 'article')->count(),
        ];

        return view('dashboard', compact(
            'user',
            'profile',
            'myPrograms',
            'alumniProfile',
            'alumniPrograms',
            'alumniCertificates',
            'recentReports',
            'recentPosts',
            'networkStats'
        ));
    }

    public function updateProfile(Request $request)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        if (!$profile) {
            return back()->with('error', 'Profil tidak ditemukan.');
        }

        $validated = $request->validate([
            'headline' => ['nullable', 'string', 'max:160'],
            'bio' => ['nullable', 'string', 'max:1500'],
            'province' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'profession' => ['nullable', 'string', 'max:120'],
            'organization' => ['nullable', 'string', 'max:150'],
            'skills' => ['nullable', 'string', 'max:500'],
        ]);

        $skills = collect(explode(',', (string) ($validated['skills'] ?? '')))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->values()
            ->all();

        $profile->update([
            'headline' => $validated['headline'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'province' => $validated['province'] ?? null,
            'city' => $validated['city'] ?? null,
            'profession' => $validated['profession'] ?? null,
            'organization' => $validated['organization'] ?? null,
            'skills_json' => $skills,
            'is_public_portfolio' => $request->boolean('is_public_portfolio', true),
            'show_forum_activity' => $request->boolean('show_forum_activity', true),
        ]);

        return back()->with('success', 'Profil & portofolio alumni berhasil diperbarui.');
    }

    public function feed(Request $request)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        $type = $request->string('type')->trim()->value();

        $query = ImpactPost::with(['author:id,name,alumni_number,avatar_url,headline,programs_json', 'comments.author:id,name,avatar_url'])
            ->where('moderation_status', 'published')
            ->latest();

        if ($type && $type !== 'all') {
            $query->where('post_type', $type);
        }
        if ($q = $request->string('q')->trim()->value()) {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%");
            });
        }

        $posts = $query->paginate(12)->withQueryString();
        $likedIds = $profile ? ImpactPostLike::where('alumni_profile_id', $profile->id)->pluck('impact_post_id')->all() : [];

        return view('network.feed', compact('profile', 'posts', 'type', 'likedIds'));
    }

    public function storePost(Request $request)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        $validated = $request->validate([
            'post_type' => ['required', 'in:general,article,activity,achievement,project,research,opportunity'],
            'title' => ['nullable', 'string', 'max:200'],
            'category' => ['nullable', 'string', 'max:80'],
            'content' => ['required', 'string', 'max:5000'],
            'hashtags' => ['nullable', 'string', 'max:300'],
        ]);

        $tags = collect(explode(',', (string) ($validated['hashtags'] ?? '')))
            ->map(fn ($t) => ltrim(trim($t), '#'))
            ->filter()
            ->values()
            ->all();

        ImpactPost::create([
            'alumni_profile_id' => $profile->id,
            'post_type' => $validated['post_type'],
            'title' => $validated['title'] ?? null,
            'category' => $validated['category'] ?? null,
            'content' => $validated['content'],
            'hashtags_json' => $tags,
            'shared_to_forum' => $request->boolean('shared_to_forum'),
        ]);

        AlumniNetworkService::recomputeEmblemsAndScore($profile);

        return back()->with('success', 'Postingan berhasil diterbitkan ke Alumni Impact Network.');
    }

    public function toggleLike(ImpactPost $post)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        $existing = ImpactPostLike::where('impact_post_id', $post->id)
            ->where('alumni_profile_id', $profile->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $post->decrement('likes_count');
        } else {
            ImpactPostLike::create([
                'impact_post_id' => $post->id,
                'alumni_profile_id' => $profile->id,
            ]);
            $post->increment('likes_count');
        }

        return back();
    }

    public function storeComment(Request $request, ImpactPost $post)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        $validated = $request->validate(['body' => ['required', 'string', 'max:1500']]);

        ImpactPostComment::create([
            'impact_post_id' => $post->id,
            'alumni_profile_id' => $profile->id,
            'body' => $validated['body'],
        ]);
        $post->increment('comments_count');

        return back()->with('success', 'Komentar ditambahkan.');
    }

    public function impactMap(Request $request)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        $layer = $request->string('layer')->trim()->value();
        $province = $request->string('province')->trim()->value();

        $query = ImpactReport::with('author:id,name,alumni_number,avatar_url')
            ->where('verification_status', 'verified')
            ->latest('activity_date');

        if ($layer && $layer !== 'all') {
            $query->where('category', $layer);
        }
        if ($province) {
            $query->where('province', $province);
        }

        $reports = $query->get();
        $myPendingReports = $profile ? $profile->impactReports()->latest()->get() : collect();
        $provinces = ImpactReport::where('verification_status', 'verified')
            ->distinct()
            ->orderBy('province')
            ->pluck('province');

        $mapStats = [
            'alumni' => AlumniProfile::nonAdmin()->where('membership_status', 'verified_alumni')->count(),
            'activities' => ImpactReport::where('verification_status', 'verified')->count(),
            'projects' => ImpactReport::where('verification_status', 'verified')->where('category', 'environmental_project')->count(),
            'provinces' => $provinces->count(),
            'beneficiaries' => (int) ImpactReport::where('verification_status', 'verified')->sum('beneficiaries_count'),
        ];

        return view('network.impact-map', compact('profile', 'reports', 'myPendingReports', 'provinces', 'layer', 'province', 'mapStats'));
    }

    public function storeImpactReport(Request $request)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'program_name' => ['nullable', 'string', 'max:150'],
            'category' => ['required', 'in:community_activity,environmental_project,research_innovation,social_initiative'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-11,7'],
            'longitude' => ['nullable', 'numeric', 'between:95,142'],
            'activity_date' => ['required', 'date'],
            'beneficiaries_count' => ['nullable', 'integer', 'min:0'],
            'team_size' => ['nullable', 'integer', 'min:1'],
            'description' => ['required', 'string', 'max:4000'],
            'outcomes' => ['nullable', 'string', 'max:2000'],
            'documentation_url' => ['nullable', 'string', 'max:500'],
        ]);

        $user = Session::get('user', []);
        $autoApprove = in_array($user['role'] ?? 'student', ['super_admin', 'admin_program'], true);

        ImpactReport::create(array_merge($validated, [
            'alumni_profile_id' => $profile->id,
            'beneficiaries_count' => $validated['beneficiaries_count'] ?? 0,
            'team_size' => $validated['team_size'] ?? 1,
            'verification_status' => $autoApprove ? 'verified' : 'pending',
            'verified_by' => $autoApprove ? ($user['name'] ?? 'Admin') : null,
            'verified_at' => $autoApprove ? now() : null,
        ]));

        AlumniNetworkService::recomputeEmblemsAndScore($profile);

        return back()->with('success', $autoApprove
            ? 'Laporan dampak berhasil dicatat dan langsung tampil di Impact Map!'
            : 'Laporan dampak berhasil diajukan! Menunggu verifikasi Admin sebelum tampil di Impact Map.');
    }

    public function directory(Request $request)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        $query = AlumniProfile::nonAdmin()->where('membership_status', 'verified_alumni')->latest('impact_score');

        if ($q = $request->string('q')->trim()->value()) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('city', 'like', "%{$q}%")
                    ->orWhere('province', 'like', "%{$q}%")
                    ->orWhere('profession', 'like', "%{$q}%")
                    ->orWhere('alumni_number', 'like', "%{$q}%");
            });
        }
        if ($prov = $request->string('province')->trim()->value()) {
            $query->where('province', $prov);
        }

        $alumniList = $query->paginate(18)->withQueryString();
        $followingIds = $profile ? $profile->following()->pluck('alumni_profiles.id')->all() : [];
        $provinces = AlumniProfile::whereNotNull('province')->where('province', '!=', '')->distinct()->orderBy('province')->pluck('province');

        return view('network.directory', compact('profile', 'alumniList', 'followingIds', 'provinces'));
    }

    public function showPortfolio(AlumniProfile $alumni)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        $alumni->load(['posts' => fn ($q) => $q->latest()->take(10), 'impactReports' => fn ($q) => $q->where('verification_status', 'verified')->latest()]);
        $isFollowing = $profile ? $profile->following()->where('following_id', $alumni->id)->exists() : false;

        return view('network.portfolio', compact('profile', 'alumni', 'isFollowing'));
    }

    public function toggleFollow(AlumniProfile $alumni)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        if ($profile->id === $alumni->id) {
            return back();
        }

        if ($profile->following()->where('following_id', $alumni->id)->exists()) {
            $profile->following()->detach($alumni->id);
        } else {
            $profile->following()->attach($alumni->id);
        }

        return back();
    }

    public function opportunities(Request $request)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        $type = $request->string('type')->trim()->value();
        $query = AlumniOpportunity::with('author:id,name,alumni_number,avatar_url')->where('status', 'open')->latest();
        if ($type && $type !== 'all') {
            $query->where('type', $type);
        }
        $opportunities = $query->paginate(12)->withQueryString();

        return view('network.opportunities', compact('profile', 'opportunities', 'type'));
    }

    public function storeOpportunity(Request $request)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        $validated = $request->validate([
            'type' => ['required', 'in:job,scholarship,volunteer,collaboration,project_partnership,research_partner,funding,mentorship'],
            'title' => ['required', 'string', 'max:200'],
            'organization' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:120'],
            'required_skills' => ['nullable', 'string', 'max:255'],
            'contact_or_url' => ['nullable', 'string', 'max:300'],
            'description' => ['required', 'string', 'max:3000'],
        ]);

        AlumniOpportunity::create(array_merge($validated, [
            'alumni_profile_id' => $profile->id,
            'status' => 'open',
        ]));

        return back()->with('success', 'Peluang kolaborasi berhasil dipublikasikan!');
    }

    public function chapters()
    {
        AlumniNetworkService::ensureDefaultChapters();
        $profile = AlumniNetworkService::syncProfileFromSession();
        $chapters = AlumniChapter::withCount('members')->orderBy('chapter_type')->orderBy('name')->get();
        $joinedIds = $profile ? $profile->chapters()->pluck('alumni_chapters.id')->all() : [];

        return view('network.chapters', compact('profile', 'chapters', 'joinedIds'));
    }

    public function toggleChapter(AlumniChapter $chapter)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        if ($profile->chapters()->where('alumni_chapter_id', $chapter->id)->exists()) {
            $profile->chapters()->detach($chapter->id);
            $msg = 'Anda keluar dari chapter ' . $chapter->name;
        } else {
            $profile->chapters()->attach($chapter->id, ['role' => 'member']);
            $msg = 'Berhasil bergabung ke chapter ' . $chapter->name;
        }
        AlumniNetworkService::recomputeEmblemsAndScore($profile);

        return back()->with('success', $msg);
    }

    public function knowledge(Request $request)
    {
        $profile = AlumniNetworkService::syncProfileFromSession();
        $category = $request->string('category')->trim()->value();
        $query = ImpactPost::with('author:id,name,alumni_number,avatar_url')
            ->where('moderation_status', 'published')
            ->whereIn('post_type', ['article', 'research', 'project'])
            ->latest();

        if ($category) {
            $query->where('category', $category);
        }

        $articles = $query->paginate(12)->withQueryString();

        return view('network.knowledge', compact('profile', 'articles', 'category'));
    }

    public function adminVerification(Request $request)
    {
        $user = Session::get('user', []);
        $role = $user['role'] ?? 'student';
        abort_unless(in_array($role, ['super_admin', 'admin_program'], true), 403);

        $isSuperAdmin = $role === 'super_admin';
        $activeTab = $request->string('tab')->trim()->value() ?: ($isSuperAdmin ? 'overview' : 'reports');
        if (!$isSuperAdmin && $activeTab === 'overview') {
            $activeTab = 'reports';
        }

        $profile = AlumniNetworkService::syncProfileFromSession();
        $pendingReports = ImpactReport::with('author:id,name,email,alumni_number')
            ->orderByRaw("CASE WHEN verification_status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(12);

        $recentPosts = ImpactPost::with('author:id,name,email,alumni_number')
            ->latest()
            ->take(20)
            ->get();

        $alumniActivity = AlumniProfile::withCount(['posts', 'impactReports', 'warnings'])
            ->orderByDesc('impact_score')
            ->take(25)
            ->get();

        $recentWarnings = AlumniWarning::with('alumni:id,name,email,alumni_number')
            ->latest()
            ->take(15)
            ->get();

        $provinceBreakdown = AlumniProfile::whereNotNull('province')
            ->where('province', '!=', '')
            ->selectRaw('province, count(*) as total')
            ->groupBy('province')
            ->orderByDesc('total')
            ->get();

        $institutionalStats = [
            'total_alumni' => AlumniProfile::nonAdmin()->where('membership_status', 'verified_alumni')->count(),
            'pending_reports' => ImpactReport::where('verification_status', 'pending')->count(),
            'verified_reports' => ImpactReport::where('verification_status', 'verified')->count(),
            'taken_down_posts' => ImpactPost::where('moderation_status', 'taken_down')->count(),
            'total_warnings' => AlumniWarning::count(),
            'total_opportunities' => AlumniOpportunity::where('status', 'open')->count(),
            'total_posts' => ImpactPost::count(),
        ];

        return view('network.admin-verification', compact(
            'profile',
            'isSuperAdmin',
            'activeTab',
            'pendingReports',
            'recentPosts',
            'alumniActivity',
            'recentWarnings',
            'provinceBreakdown',
            'institutionalStats'
        ));
    }

    public function verifyReport(Request $request, ImpactReport $report)
    {
        $user = Session::get('user', []);
        abort_unless(in_array($user['role'] ?? 'student', ['super_admin', 'admin_program'], true), 403);

        $status = $request->input('action') === 'reject' ? 'rejected' : 'verified';
        $report->update([
            'verification_status' => $status,
            'verified_by' => $user['name'] ?? 'Admin',
            'verified_at' => now(),
        ]);

        if ($report->author) {
            AlumniNetworkService::recomputeEmblemsAndScore($report->author);
        }

        return back()->with('success', 'Laporan dampak "' . $report->title . '" diperbarui menjadi ' . strtoupper($status) . '.');
    }

    public function moderatePost(Request $request, ImpactPost $post)
    {
        $user = Session::get('user', []);
        abort_unless(in_array($user['role'] ?? 'student', ['super_admin', 'admin_program'], true), 403);

        $action = $request->input('action') === 'restore' ? 'published' : 'taken_down';
        $reason = trim((string) $request->input('reason', ''));

        $post->update([
            'moderation_status' => $action,
            'moderation_reason' => $action === 'taken_down' ? ($reason ?: 'Melanggar pedoman komunitas alumni.') : null,
            'moderated_by' => $user['name'] ?? 'Admin',
            'moderated_at' => now(),
        ]);

        $label = $action === 'taken_down' ? 'diturunkan (takedown)' : 'dipulihkan';
        return back()->with('success', "Postingan berhasil {$label}.");
    }

    public function warnAlumni(Request $request, AlumniProfile $alumni)
    {
        $user = Session::get('user', []);
        $role = $user['role'] ?? 'student';
        abort_unless(in_array($role, ['super_admin', 'admin_program'], true), 403);

        $validated = $request->validate([
            'severity' => ['required', 'in:ringan,sedang,berat'],
            'reason' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        AlumniWarning::create([
            'alumni_profile_id' => $alumni->id,
            'issued_by_name' => $user['name'] ?? 'Admin Program',
            'issued_by_role' => $role,
            'severity' => $validated['severity'],
            'reason' => $validated['reason'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Teguran resmi (' . strtoupper($validated['severity']) . ') berhasil dikirim ke ' . $alumni->name . '.');
    }

    public function updateMembershipStatus(Request $request, AlumniProfile $alumni)
    {
        $user = Session::get('user', []);
        abort_unless(($user['role'] ?? 'student') === 'super_admin', 403, 'Hanya Super Admin yang dapat mengubah status keanggotaan alumni.');

        $validated = $request->validate([
            'membership_status' => ['required', 'in:verified_alumni,under_review,alumni_inactive,suspended'],
        ]);

        $alumni->update(['membership_status' => $validated['membership_status']]);

        return back()->with('success', 'Status keanggotaan ' . $alumni->name . ' diubah menjadi ' . strtoupper(str_replace('_', ' ', $validated['membership_status'])) . '.');
    }

    public function toggleFeaturedAlumni(AlumniProfile $alumni)
    {
        $user = Session::get('user', []);
        abort_unless(in_array($user['role'] ?? 'student', ['super_admin', 'admin_program'], true), 403);

        $alumni->update(['is_featured' => ! $alumni->is_featured]);

        return back()->with('success', $alumni->name . ($alumni->is_featured ? ' ditampilkan di Featured Alumni.' : ' dihapus dari Featured Alumni.'));
    }

    public function toggleFeaturedPost(ImpactPost $post)
    {
        $user = Session::get('user', []);
        abort_unless(in_array($user['role'] ?? 'student', ['super_admin', 'admin_program'], true), 403);

        $post->update(['is_featured' => ! $post->is_featured]);

        return back()->with('success', 'Status Featured Story berhasil diperbarui.');
    }

    public function syncFromProgram()
    {
        $user = Session::get('user', []);
        abort_unless(in_array($user['role'] ?? 'student', ['super_admin', 'admin_program'], true), 403);

        $result = AlumniNetworkService::syncAllFromProgram();

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AlumniProfile;
use App\Models\ImpactPost;
use App\Models\ImpactReport;
use Illuminate\Http\Request;

class PublicGalleryController extends Controller
{
    public function home()
    {
        $stats = [
            'alumni' => AlumniProfile::nonAdmin()->where('membership_status', 'verified_alumni')->where('is_public_portfolio', true)->count(),
            'stories' => ImpactPost::where('moderation_status', 'published')->count(),
            'projects' => ImpactPost::where('moderation_status', 'published')->whereIn('post_type', ['project', 'research'])->count(),
            'achievements' => ImpactPost::where('moderation_status', 'published')->where('post_type', 'achievement')->count(),
            'impacts' => ImpactReport::where('verification_status', 'verified')->count(),
            'beneficiaries' => (int) ImpactReport::where('verification_status', 'verified')->sum('beneficiaries_count'),
        ];

        $featuredAlumni = AlumniProfile::nonAdmin()->where('membership_status', 'verified_alumni')
            ->where('is_public_portfolio', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('impact_score')
            ->take(6)
            ->get();

        $latestStories = ImpactPost::with('author:id,name,slug,alumni_number,avatar_url,profession')
            ->where('moderation_status', 'published')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(6)
            ->get();

        $achievements = ImpactPost::with('author:id,name,slug,alumni_number,avatar_url')
            ->where('moderation_status', 'published')
            ->where('post_type', 'achievement')
            ->latest()
            ->take(4)
            ->get();

        $projects = ImpactPost::with('author:id,name,slug,alumni_number,avatar_url')
            ->where('moderation_status', 'published')
            ->whereIn('post_type', ['project', 'research'])
            ->latest()
            ->take(4)
            ->get();

        $mapPoints = ImpactReport::with('author:id,name,slug')
            ->where('verification_status', 'verified')
            ->latest('activity_date')
            ->take(30)
            ->get();

        return view('public.home', compact('stats', 'featuredAlumni', 'latestStories', 'achievements', 'projects', 'mapPoints'));
    }

    public function explore(Request $request)
    {
        $query = AlumniProfile::nonAdmin()->where('membership_status', 'verified_alumni')
            ->where('is_public_portfolio', true)
            ->withCount(['posts' => fn ($q) => $q->where('moderation_status', 'published')]);

        if ($q = $request->string('q')->trim()->value()) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('profession', 'like', "%{$q}%")
                    ->orWhere('organization', 'like', "%{$q}%")
                    ->orWhere('city', 'like', "%{$q}%")
                    ->orWhere('province', 'like', "%{$q}%")
                    ->orWhere('bio', 'like', "%{$q}%");
            });
        }
        if ($prov = $request->string('province')->trim()->value()) {
            $query->where('province', $prov);
        }

        $sort = $request->string('sort')->trim()->value() ?: 'featured';
        match ($sort) {
            'newest' => $query->latest(),
            'most_published' => $query->orderByDesc('posts_count'),
            'recent_active' => $query->orderByDesc('last_active_at'),
            default => $query->orderByDesc('is_featured')->orderByDesc('impact_score'),
        };

        $alumniList = $query->paginate(12)->withQueryString();
        $provinces = AlumniProfile::where('is_public_portfolio', true)
            ->whereNotNull('province')
            ->where('province', '!=', '')
            ->distinct()
            ->orderBy('province')
            ->pluck('province');

        return view('public.explore', compact('alumniList', 'provinces', 'sort'));
    }

    public function collection(Request $request, string $section)
    {
        $meta = match ($section) {
            'stories' => [
                'title' => 'Alumni Stories & Articles',
                'subtitle' => 'Cerita perjalanan, opini, dan tulisan inspiratif dari alumni Institut Hijau Indonesia.',
                'types' => ['article', 'general'],
            ],
            'activities' => [
                'title' => 'Field Activities & Social Impact',
                'subtitle' => 'Dokumentasi kegiatan lapangan, aksi lingkungan, dan pemberdayaan masyarakat.',
                'types' => ['activity'],
            ],
            'achievements' => [
                'title' => 'Achievements & Recognition',
                'subtitle' => 'Penghargaan nasional & internasional, beasiswa, hibah, dan pengakuan profesional alumni.',
                'types' => ['achievement'],
            ],
            default => [
                'title' => 'Alumni Projects & Innovations',
                'subtitle' => 'Etalase karya, inovasi teknologi hijau, dan penelitian yang dihasilkan alumni.',
                'types' => ['project', 'research'],
            ],
        };

        $query = ImpactPost::with('author:id,name,slug,alumni_number,avatar_url,profession')
            ->where('moderation_status', 'published')
            ->whereIn('post_type', $meta['types'])
            ->latest();

        if ($q = $request->string('q')->trim()->value()) {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%");
            });
        }

        $items = $query->paginate(12)->withQueryString();
        $verifiedActivities = $section === 'activities'
            ? ImpactReport::with('author:id,name,slug')->where('verification_status', 'verified')->latest('activity_date')->take(12)->get()
            : collect();

        return view('public.collection', compact('meta', 'section', 'items', 'verifiedActivities'));
    }

    public function showPost(ImpactPost $post)
    {
        if ($post->moderation_status !== 'published') {
            abort(404);
        }
        $post->load(['author:id,name,slug,alumni_number,avatar_url,profession,organization,programs_json', 'comments.author:id,name,avatar_url']);

        return view('public.post-detail', compact('post'));
    }

    public function profile(string $slugOrId)
    {
        $alumni = AlumniProfile::where('slug', $slugOrId)
            ->orWhere('id', is_numeric($slugOrId) ? (int) $slugOrId : 0)
            ->firstOrFail();

        $alumni->load([
            'posts' => fn ($q) => $q->where('moderation_status', 'published')->latest(),
            'impactReports' => fn ($q) => $q->where('verification_status', 'verified')->latest('activity_date'),
        ]);

        return view('public.profile', compact('alumni'));
    }
}

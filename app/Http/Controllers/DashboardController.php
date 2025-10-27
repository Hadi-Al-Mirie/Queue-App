<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // Totals
        $totalUsers = User::count();
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();
        $totalPosts = Post::count();
        $postsToday = Post::whereDate('created_at', today())->count();
        $jobsPending = Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0;

        // Posts per day (last 7 days)
        $from = now()->subDays(6)->startOfDay();
        $raw = Post::selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->where('created_at', '>=', $from)
            ->groupBy('d')->orderBy('d')->pluck('c', 'd')->all();

        $labels = [];
        $series = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i)->toDateString();
            $labels[] = Carbon::parse($day)->format('D j M');
            $series[] = $raw[$day] ?? 0;
        }

        // Top authors
        $topAuthors = User::withCount('posts')
            ->orderByDesc('posts_count')
            ->take(5)
            ->get(['id', 'first_name', 'last_name', 'email']);

        // Latest posts
        $latestPosts = Post::with('author')
            ->latest()
            ->take(5)
            ->get();

        $verifiedRate = $totalUsers > 0 ? round($verifiedUsers * 100 / $totalUsers) : 0;

        return view('dashboard.home', compact(
            'totalUsers',
            'verifiedUsers',
            'totalPosts',
            'postsToday',
            'jobsPending',
            'labels',
            'series',
            'topAuthors',
            'latestPosts',
            'verifiedRate'
        ));
    }
}
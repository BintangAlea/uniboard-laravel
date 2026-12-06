<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan ringkasan statistik dan aktivitas konten pada Dashboard Admin.
     */
    public function index(): View
    {
        $totalActivePosts = Post::count();
        $totalPublishedPosts = Post::where('is_published', true)->count();
        $totalDraftPosts = Post::where('is_published', false)->count();
        $totalTrashedPosts = Post::onlyTrashed()->count();
        $totalCategories = Category::count();
        $totalPostsWithAttachments = Post::whereNotNull('attachment_path')->count();
        $totalStudents = User::where('role', 'mahasiswa')->count();
        $pendingJobsCount = DB::table('jobs')->count();

        $latestPosts = Post::with(['Category', 'Author'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalActivePosts',
            'totalPublishedPosts',
            'totalDraftPosts',
            'totalTrashedPosts',
            'totalCategories',
            'totalPostsWithAttachments',
            'totalStudents',
            'pendingJobsCount',
            'latestPosts',
        ));
    }
}

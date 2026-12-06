<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class AdminPostDataTableController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $posts = Post::with([
            'Category' => fn ($query) => $query->withTrashed(),
            'Author',
        ])->select('posts.*');

        return DataTables::eloquent($posts)
            ->addColumn('category_name', fn (Post $post): string => $post->Category?->name ?? 'Tanpa kategori')
            ->addColumn('author_name', fn (Post $post): string => $post->Author?->name ?? 'Tidak diketahui')
            ->addColumn('status', fn (Post $post): string => $post->is_published ? 'Terbit' : 'Draft')
            ->editColumn('published_at', fn (Post $post): string => $post->published_at?->format('Y-m-d H:i') ?? '-')
            ->escapeColumns('*')
            ->toJson();
    }
}

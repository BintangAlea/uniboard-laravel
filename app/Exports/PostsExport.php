<?php

namespace App\Exports;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PostsExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private bool $template = false) {}

    public function query(): Builder
    {
        $query = Post::with(['Category', 'Author'])->orderBy('id');

        return $this->template ? $query->whereRaw('1 = 0') : $query;
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        if ($this->template) {
            return ['title', 'category_slug', 'content'];
        }

        return ['id', 'title', 'category', 'author', 'status', 'published_at', 'content'];
    }

    /**
     * @return array<int, int|string|null>
     */
    public function map(mixed $post): array
    {
        if ($this->template) {
            return [];
        }

        return [
            $post->id,
            $post->title,
            $post->Category?->name,
            $post->Author?->name,
            $post->is_published ? 'published' : 'draft',
            $post->published_at?->toDateTimeString(),
            $post->content,
        ];
    }
}

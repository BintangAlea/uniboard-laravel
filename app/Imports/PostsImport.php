<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class PostsImport implements SkipsEmptyRows, ToModel, WithHeadingRow, WithValidation
{
    public function __construct(private int $authorId) {}

    public function model(array $row): Model
    {
        $category = Category::where('slug', $row['category_slug'])->firstOrFail();
        $title = trim($row['title']);

        return new Post([
            'category_id' => $category->id,
            'user_id' => $this->authorId,
            'title' => $title,
            'slug' => $this->generateUniqueSlug($title),
            'content' => $row['content'],
            'is_published' => false,
            'published_at' => null,
        ]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            '*.title' => ['required', 'string', 'max:200'],
            '*.category_slug' => ['required', 'string', 'exists:categories,slug'],
            '*.content' => ['required', 'string'],
        ];
    }

    private function generateUniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (Post::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}

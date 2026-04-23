<?php

namespace App\DTOs;

use App\Enums\PostStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;

final readonly class PostData
{
    public function __construct(
        public string      $title,
        public string      $content,
        public ?string     $excerpt,
        public int         $categoryId,
        public PostStatus  $status,
        public bool        $isFeatured,
        public array       $tagIds,
        public ?string     $coverImagePath,   // cover_image column
        public ?Carbon     $publishedAt,
        public int         $readingTime,
    ) {}

    public static function fromRequest(Request $request, ?string $coverImagePath = null): self
    {
        // Content word count → reading time
        $content     = $request->string('content')->toString();
        $readingTime = (int) max(1, ceil(str_word_count(strip_tags($content)) / 200));

        return new self(
            title:          $request->string('title')->toString(),
            content:        $content,
            excerpt:        $request->input('excerpt'),
            categoryId:     (int) $request->input('category_id'),
            status:         PostStatus::from($request->input('status', PostStatus::Draft->value)),
            isFeatured:     $request->boolean('is_featured', false),
            tagIds:         $request->input('tag_ids', []),
            coverImagePath: $coverImagePath,
            publishedAt:    $request->input('published_at')
                                ? Carbon::parse($request->input('published_at'))
                                : null,
            readingTime:    $readingTime,
        );
    }

    // DB insert/update-க்கு array
    public function toArray(): array
    {
        $data = [
            'category_id'  => $this->categoryId,
            'title'        => $this->title,
            'content'      => $this->content,
            'excerpt'      => $this->excerpt,
            'status'       => $this->status->value,
            'is_featured'  => $this->isFeatured,
            'reading_time' => $this->readingTime,
            'published_at' => $this->publishedAt,
        ];

        // cover_image update - null பாஸ் செய்தால் cover மாறாது
        if ($this->coverImagePath !== null) {
            $data['cover_image'] = $this->coverImagePath;
        }

        // status published → published_at auto-set
        if ($this->status === PostStatus::Published && is_null($this->publishedAt)) {
            $data['published_at'] = now();
        }

        return $data;
    }
}

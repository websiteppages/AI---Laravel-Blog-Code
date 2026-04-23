<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\Post;
use App\Notifications\PostCommented;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class CommentSection extends Component
{
    use WithPagination;

    public Post $post;

    #[Rule('required|string|min:3|max:1000')]
    public string $body = '';

    #[Rule('nullable|string|max:100')]
    public ?string $guestName = null;

    #[Rule('nullable|email|max:100')]
    public ?string $guestEmail = null;

    public string $sortBy  = 'latest';
    public int    $perPage = 5;

    public function mount(Post $post): void
    {
        $this->post = $post;
    }

    // ── Comments paginated ─────────────────────────────────
    #[Computed]
    public function comments()
    {
        $query = Comment::with([
                'user:id,name,avatar',
                'replies' => fn($q) => $q
                    ->where('is_approved', true)
                    ->with([
                        'user:id,name,avatar',
                        'reactions',
                    ])
                    ->withCount([
                        'likes',
                        'dislikes',
                    ])
                    ->latest(),
            ])
            ->withCount(['likes', 'dislikes'])
            ->with('reactions')
            ->where('post_id', $this->post->id)
            ->whereNull('parent_id')
            ->where('is_approved', true);

        match ($this->sortBy) {
            'oldest'  => $query->oldest(),
            'popular' => $query->orderByDesc('likes_count'),
            default   => $query->latest(),
        };

        return $query->paginate($this->perPage);
    }

    // ── Total comment count ────────────────────────────────
    #[Computed]
    public function totalCount(): int
    {
        return Comment::where('post_id', $this->post->id)
                      ->where('is_approved', true)
                      ->count();
    }

    // ── Submit top-level comment ───────────────────────────
    public function submit(): void
    {
        $rules = ['body' => 'required|string|min:3|max:1000'];

        if (!Auth::check()) {
            $rules['guestName']  = 'required|string|max:100';
            $rules['guestEmail'] = 'nullable|email|max:100';
        }

        $this->validate($rules);

        $comment = Comment::create([
            'post_id'     => $this->post->id,
            'user_id'     => Auth::id(),
            'parent_id'   => null,
            'body'        => $this->body,
            'is_approved' => Auth::check(),
            'guest_name'  => $this->guestName,
            'guest_email' => $this->guestEmail,
        ]);

        // Notification
        if (Auth::check() && $this->post->user_id !== Auth::id()) {
            try {
                $this->post->author->notify(
                    new PostCommented(Auth::user(), $this->post, $comment)
                );
            } catch (\Exception $e) {
                logger()->error('Comment notification failed: ' . $e->getMessage());
            }
        }

        $this->reset(['body', 'guestName', 'guestEmail']);
        $this->resetPage();

        // Refresh computed
        unset($this->comments);
        unset($this->totalCount);

        if (!Auth::check()) {
            session()->flash('comment_pending',
                'Your comment is pending moderation.');
        } else {
            session()->flash('comment_success', 'Comment posted!');
        }
    }

    public function changeSort(string $sort): void
    {
        $this->sortBy = $sort;
        $this->resetPage();
        unset($this->comments);
    }

    public function loadMore(): void
    {
        $this->perPage += 5;
        unset($this->comments);
    }

    // ── Listen for events from CommentItem ────────────────
    #[On('reply-submitted')]
    public function onReplySubmitted(): void
    {
        unset($this->comments);
        unset($this->totalCount);
    }

    #[On('comment-deleted')]
    public function onCommentDeleted(): void
    {
        unset($this->comments);
        unset($this->totalCount);
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.comment-section');
    }
}

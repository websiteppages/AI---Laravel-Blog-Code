<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Setting;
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

    // ── Settings ───────────────────────────────────────────
    public bool $commentsEnabled    = true;
    public bool $requireModeration  = true;
    public bool $allowGuestComments = false;

    public function mount(Post $post): void
    {
        $this->post = $post;

        // Load settings
        $this->commentsEnabled    = Setting::get('comments_enabled', '1') === '1';
        $this->requireModeration  = Setting::get('comments_moderation', '1') === '1';
        $this->allowGuestComments = Setting::get('allow_guest_comments', '0') === '1';
    }

    #[Computed]
    public function comments()
    {
        return Comment::with([
            'user:id,name,avatar',
            'replies' => fn($q) => $q
                ->where('is_approved', true)
                ->with(['user:id,name,avatar', 'reactions'])
                ->withCount(['likes', 'dislikes'])
                ->latest(),
            ])
            ->withCount(['likes', 'dislikes'])
            ->with('reactions')
            ->where('post_id', $this->post->id)
            ->whereNull('parent_id')
            ->where('is_approved', true)
            ->when($this->sortBy === 'oldest',  fn($q) => $q->oldest())
            ->when($this->sortBy === 'popular', fn($q) => $q->orderByDesc('likes_count'))
            ->when($this->sortBy === 'latest',  fn($q) => $q->latest())
            ->paginate($this->perPage);
    }

    #[Computed]
    public function totalCount(): int
    {
        return Comment::where('post_id', $this->post->id)
                      ->where('is_approved', true)
                      ->count();
    }

    // Can current user/guest submit a comment?
    public function canComment(): bool
    {
        if (!$this->commentsEnabled) return false;
        if (Auth::check()) return true;
        return $this->allowGuestComments;
    }

    public function submit(): void
    {
        if (!$this->canComment()) {
            $this->addError('body', 'Comments are currently disabled.');
            return;
        }

        // Guest validation
        if (!Auth::check() && !$this->allowGuestComments) {
            $this->addError('body', 'Please login to comment.');
            return;
        }

        $rules = ['body' => 'required|string|min:3|max:1000'];

        if (!Auth::check()) {
            $rules['guestName']  = 'required|string|max:100';
            $rules['guestEmail'] = 'nullable|email|max:100';
        }

        $this->validate($rules);

        // Auto-approve: logged-in users when moderation is off
        $autoApprove = Auth::check() && !$this->requireModeration;

        $comment = Comment::create([
            'post_id'     => $this->post->id,
            'user_id'     => Auth::id(),
            'parent_id'   => null,
            'body'        => $this->body,
            'is_approved' => Auth::check() ? $autoApprove : false,
            'guest_name'  => $this->guestName,
            'guest_email' => $this->guestEmail,
        ]);

        // Notify post author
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
        unset($this->comments, $this->totalCount);

        if (!Auth::check() || ($Auth = true && $this->requireModeration)) {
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

    #[On('reply-submitted')]
    public function onReplySubmitted(): void
    {
        unset($this->comments, $this->totalCount);
    }

    #[On('comment-deleted')]
    public function onCommentDeleted(): void
    {
        unset($this->comments, $this->totalCount);
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.comment-section');
    }
}

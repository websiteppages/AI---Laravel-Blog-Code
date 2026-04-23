<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\Post;
use App\Notifications\PostCommented;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Component;

class CommentItem extends Component
{
    // ── Props ─────────────────────────────────────────────
    public Comment $comment;
    public Post    $post;
    public int     $depth = 0;

    // ── Reply form ────────────────────────────────────────
    public bool    $showReplyForm    = false;
    public bool    $showReplies      = true;
    public bool    $submittingReply  = false;
    public bool    $showDeleteConfirm= false;
    public bool    $isEditing        = false;

    #[Rule('required|string|min:3|max:1000')]
    public string  $replyBody        = '';

    #[Rule('nullable|string|max:100')]
    public ?string $replyGuestName   = null;

    #[Rule('nullable|email|max:100')]
    public ?string $replyGuestEmail  = null;

    #[Rule('required|string|min:3|max:1000')]
    public string  $editBody         = '';

    // ── Reaction state ────────────────────────────────────
    public int     $likesCount    = 0;
    public int     $dislikesCount = 0;
    public ?string $userReaction  = null;

    // ── Mount ─────────────────────────────────────────────
    public function mount(Comment $comment, Post $post, int $depth = 0): void
    {
        $this->comment      = $comment;
        $this->post         = $post;
        $this->depth        = $depth;
        $this->editBody     = $comment->body;

        // Load reaction counts
        $this->syncReactionCounts();
    }

    private function syncReactionCounts(): void
    {
        $this->likesCount    = $this->comment->likes()->count();
        $this->dislikesCount = $this->comment->dislikes()->count();
        $this->userReaction  = $this->comment->getUserReaction(Auth::id());
    }

    // ── Computed: replies ─────────────────────────────────
    #[Computed]
    public function replies()
    {
        return Comment::with('user:id,name,avatar')
            ->withCount(['likes', 'dislikes'])
            ->where('parent_id', $this->comment->id)
            ->where('is_approved', true)
            ->latest()
            ->get();
    }

    // ── React to comment ──────────────────────────────────
    public function react(string $type): void
    {
        if (!Auth::check()) {
            $this->dispatch('require-auth',
                message: 'Please login to react to comments.');
            return;
        }

        $type     = in_array($type, ['like', 'dislike']) ? $type : 'like';
        $userId   = Auth::id();
        $existing = CommentLike::where('user_id',    $userId)
                               ->where('comment_id', $this->comment->id)
                               ->first();

        if ($existing) {
            if ($existing->type === $type) {
                // Same reaction → remove
                $existing->delete();
                $this->userReaction = null;
            } else {
                // Different → switch
                $existing->update(['type' => $type]);
                $this->userReaction = $type;
            }
        } else {
            // New reaction
            CommentLike::create([
                'user_id'    => $userId,
                'comment_id' => $this->comment->id,
                'type'       => $type,
            ]);
            $this->userReaction = $type;
        }

        // Refresh counts
        $this->comment->refresh();
        $this->syncReactionCounts();
    }

    // ── Toggle reply form ─────────────────────────────────
    public function toggleReply(): void
    {
        $this->showReplyForm = !$this->showReplyForm;

        if (!$this->showReplyForm) {
            $this->reset(['replyBody', 'replyGuestName', 'replyGuestEmail']);
            $this->resetValidation();
        }
    }

    // ── Submit reply ──────────────────────────────────────
    public function submitReply(): void
    {
        $rules = ['replyBody' => 'required|string|min:3|max:1000'];

        if (!Auth::check()) {
            $rules['replyGuestName']  = 'required|string|max:100';
            $rules['replyGuestEmail'] = 'nullable|email|max:100';
        }

        $this->validate($rules);

        $this->submittingReply = true;

        $reply = Comment::create([
            'post_id'     => $this->post->id,
            'user_id'     => Auth::id(),
            'parent_id'   => $this->comment->id,
            'body'        => $this->replyBody,
            'is_approved' => Auth::check(),
            'guest_name'  => $this->replyGuestName,
            'guest_email' => $this->replyGuestEmail,
        ]);

        // Notification
        if (Auth::check() && $this->post->user_id !== Auth::id()) {
            try {
                $this->post->author->notify(
                    new PostCommented(Auth::user(), $this->post, $reply)
                );
            } catch (\Exception $e) {
                logger()->error('Reply notification failed: ' . $e->getMessage());
            }
        }

        // Reset
        $this->reset(['replyBody', 'replyGuestName', 'replyGuestEmail']);
        $this->resetValidation();
        $this->showReplyForm   = false;
        $this->submittingReply = false;
        $this->showReplies     = true;

        // Refresh replies computed
        unset($this->replies);

        // Notify parent CommentSection
        $this->dispatch('reply-submitted');
    }

    // ── Edit ──────────────────────────────────────────────
    public function startEdit(): void
    {
        if (!Auth::check() || Auth::id() !== $this->comment->user_id) return;
        $this->isEditing = true;
        $this->editBody  = $this->comment->body;
    }

    public function cancelEdit(): void
    {
        $this->isEditing = false;
        $this->resetValidation(['editBody']);
    }

    public function saveEdit(): void
    {
        if (!Auth::check() || Auth::id() !== $this->comment->user_id) return;

        $this->validate(['editBody' => 'required|string|min:3|max:1000']);

        $this->comment->update(['body' => $this->editBody]);
        $this->comment->refresh();
        $this->isEditing = false;
    }

    // ── Delete ────────────────────────────────────────────
    public function confirmDelete(): void
    {
        $this->showDeleteConfirm = true;
    }

    public function cancelDelete(): void
    {
        $this->showDeleteConfirm = false;
    }

    public function deleteComment(): void
    {
        if (!Auth::check()) return;

        $canDelete = Auth::id() === $this->comment->user_id
            || Auth::user()->hasAnyRole(['admin', 'owner', 'moderator']);

        if (!$canDelete) return;

        $this->comment->delete();
        $this->dispatch('comment-deleted');
    }

    // ── Toggle replies visibility ─────────────────────────
    public function toggleReplies(): void
    {
        $this->showReplies = !$this->showReplies;
    }

    // ── Permissions ───────────────────────────────────────
    public function canEdit(): bool
    {
        return Auth::check() && Auth::id() === $this->comment->user_id;
    }

    public function canDelete(): bool
    {
        if (!Auth::check()) return false;
        return Auth::id() === $this->comment->user_id
            || Auth::user()->hasAnyRole(['admin', 'owner', 'moderator']);
    }

    public function render()
    {
        return view('livewire.comment-item');
    }
}

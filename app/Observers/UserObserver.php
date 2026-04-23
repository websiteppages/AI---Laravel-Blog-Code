<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Str;

class UserObserver
{
    /**
     * User create ஆவதற்கு முன் —
     * avatar இல்லையென்றால் default null-ஆக இருக்கும்.
     * Schema-ல் username இல்லை, அதனால் அந்த logic remove.
     */
    public function creating(User $user): void
    {
        // name trim — accidental spaces remove
        $user->name = trim($user->name);
    }

    /**
     * User delete ஆகும்போது —
     * அவர் எழுதிய posts-ஐ orphan ஆக விடாமல் handle செய்யவும்.
     * Schema: posts.user_id → cascadeOnDelete (migration-ல் set)
     * ஆனால் avatar file storage-ல் இருந்தால் delete செய்யவும்.
     */
    public function deleting(User $user): void
    {
        // Avatar file storage-ல் இருந்தால் delete
        if ($user->avatar) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($user->avatar);
        }
    }

    /**
     * User update ஆகும்போது —
     * பழைய avatar-ஐ replace செய்தால் old file delete.
     */
    public function updating(User $user): void
    {
        // avatar மாறினால் பழைய file delete
        if ($user->isDirty('avatar') && $user->getOriginal('avatar')) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($user->getOriginal('avatar'));
        }
    }
}

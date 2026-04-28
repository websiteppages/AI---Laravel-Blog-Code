<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

class UserObserver
{
    private function bustCaches(): void
    {
        Cache::forget('dashboard:stats');
        Cache::forget('analytics:top_authors:8');
        Cache::forget('users:top_authors:8');
        foreach ([7, 30, 90] as $days) {
            Cache::forget("analytics:overview:{$days}");
        }
    }

    public function created(User $user): void
    {
        $this->bustCaches();
    }

    public function updated(User $user): void
    {
        $this->bustCaches();
    }

    public function deleted(User $user): void
    {
        $this->bustCaches();
    }
}

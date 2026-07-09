<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Gym;
use App\Models\Member;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class SubscriptionAccessService
{
    public function currentUser(): ?User
    {
        return auth()->user();
    }

    public function currentGym(): ?Gym
    {
        $user = $this->currentUser();

        if (! $user || ! $user->gym_id) {
            return null;
        }

        return Gym::find($user->gym_id);
    }

    public function currentSubscription(): ?Subscription
    {
        $user = $this->currentUser();

        if (! $user || ! $user->gym_id) {
            return null;
        }

        return Subscription::where('gym_id', $user->gym_id)
            ->latest()
            ->first();
    }

    public function currentPlan(): ?SubscriptionPlan
    {
        return $this->currentSubscription()?->plan;
    }

    public function isPlatformAdmin(): bool
    {
        return $this->currentUser()?->isPlatformAdmin() ?? false;
    }

    public function isExpired(?Subscription $subscription = null): bool
    {
        if ($this->isPlatformAdmin()) {
            return false;
        }

        $subscription ??= $this->currentSubscription();

        if (! $subscription) {
            return false;
        }

        if (in_array($subscription->status, ['expired', 'cancelled'], true)) {
            return true;
        }

        if ($subscription->ends_at && $subscription->ends_at->lt(now())) {
            return true;
        }

        return false;
    }

    public function isTrial(?Subscription $subscription = null): bool
    {
        $subscription ??= $this->currentSubscription();

        if (! $subscription) {
            return false;
        }

        return (bool) ($subscription->metadata['trial'] ?? false) || $subscription->status === 'trial';
    }

    public function hasActiveSubscription(): bool
    {
        if ($this->isPlatformAdmin()) {
            return true;
        }

        $subscription = $this->currentSubscription();

        if (! $subscription) {
            return false;
        }

        if ($this->isExpired($subscription)) {
            return false;
        }

        return in_array($subscription->status, ['active', 'trial'], true);
    }

    public function canUseFeature(string $feature): bool
    {
        if ($this->isPlatformAdmin()) {
            return true;
        }

        $subscription = $this->currentSubscription();

        if (! $subscription || ! $this->hasActiveSubscription()) {
            return false;
        }

        $plan = $subscription->plan;

        if (! $plan) {
            return false;
        }

        if ($this->planSlugIs(['enterprise'])) {
            return true;
        }

        $features = array_map(
            fn ($value) => $this->normalizeFeatureKey($value),
            Arr::wrap($plan->features ?? [])
        );

        return in_array($this->normalizeFeatureKey($feature), $features, true);
    }

    public function canCreate(string $resource): bool
    {
        if ($this->isPlatformAdmin()) {
            return true;
        }

        if (! $this->hasActiveSubscription()) {
            return false;
        }

        return match ($resource) {
            'member' => $this->remainingMembers() !== 0,
            'trainer' => $this->remainingTrainers() !== 0,
            'branch' => $this->remainingBranches() !== 0,
            default => true,
        };
    }

    public function remainingMembers(): ?int
    {
        $limit = $this->planLimit('member_limit');

        if ($limit === null) {
            return null;
        }

        return max(0, $limit - $this->memberCount());
    }

    public function remainingTrainers(): ?int
    {
        $limit = $this->planLimit('trainer_limit');

        if ($limit === null) {
            return null;
        }

        return max(0, $limit - $this->trainerCount());
    }

    public function remainingBranches(): ?int
    {
        $limit = $this->planLimit('branch_limit');

        if ($limit === null) {
            return null;
        }

        return max(0, $limit - $this->branchCount());
    }

    public function isStarter(): bool
    {
        return $this->planSlugIs(['starter', 'basic-trial', 'basic']);
    }

    public function isProfessional(): bool
    {
        return $this->planSlugIs(['professional']);
    }

    public function isEnterprise(): bool
    {
        return $this->planSlugIs(['enterprise']);
    }

    public function planName(): string
    {
        return $this->currentPlan()?->name ?? 'No active plan';
    }

    public function getContext(): array
    {
        return [
            'subscription' => $this->currentSubscription(),
            'plan' => $this->currentPlan(),
            'can_use_feature' => fn (string $feature) => $this->canUseFeature($feature),
            'remaining_members' => $this->remainingMembers(),
            'remaining_trainers' => $this->remainingTrainers(),
            'remaining_branches' => $this->remainingBranches(),
            'is_active' => $this->hasActiveSubscription(),
            'is_expired' => $this->isExpired(),
            'is_trial' => $this->isTrial(),
        ];
    }

    protected function planLimit(string $field): ?int
    {
        $plan = $this->currentPlan();

        if (! $plan) {
            return null;
        }

        $value = (int) ($plan->{$field} ?? 0);

        return $value > 0 ? $value : null;
    }

    protected function memberCount(): int
    {
        return $this->currentGym()?->members()->count() ?? 0;
    }

    protected function trainerCount(): int
    {
        return $this->currentGym()?->trainers()->count() ?? 0;
    }

    protected function branchCount(): int
    {
        return $this->currentGym()?->branches()->count() ?? 0;
    }

    protected function planSlugIs(array $slugs): bool
    {
        $plan = $this->currentPlan();

        if (! $plan) {
            return false;
        }

        return in_array(Str::slug($plan->slug), array_map(fn ($slug) => Str::slug($slug), $slugs), true);
    }

    protected function normalizeFeatureKey(string $feature): string
    {
        return Str::of($feature)
            ->trim()
            ->lower()
            ->replace([' ', '-'], '_')
            ->toString();
    }
}

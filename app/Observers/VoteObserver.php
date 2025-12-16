<?php

namespace App\Observers;

use App\Models\Vote;
use App\Models\User;
use App\Models\Badge;
use App\Models\Notification;

class VoteObserver
{
    public function created(Vote $vote)
    {
        $this->updateReputation($vote, $vote->value);
    }

    public function updated(Vote $vote)
    {
        if ($vote->isDirty('value')) {
            $oldValue = $vote->getOriginal('value');
            $newValue = $vote->value;
            $diff = $newValue - $oldValue;
            
            $this->updateReputation($vote, $diff);
        }
    }

    public function deleted(Vote $vote)
    {
        $this->updateReputation($vote, -($vote->value));
    }

    protected function updateReputation(Vote $vote, $change)
    {
        $votable = $vote->votable;
        
        if (!$votable) {
            return;
        }

        $user = null;
        if (method_exists($votable, 'user')) {
            $user = $votable->user;
        }
        
        if (!$user) {
            return;
        }
        
        if ($user->id === $vote->user_id) {
            return; 
        }

        $user->increment('reputation_score', $change);

        $this->checkBadgeEligibility($user);
    }

    protected function checkBadgeEligibility(User $user)
    {
        $user->refresh();
        
        if ($user->reputation_score >= 1) {
            $this->awardBadge($user, 'Anak Ayam');
        }
        
        if ($user->reputation_score >= 100) {
            $this->awardBadge($user, 'Ayam');
        }
        
        if ($user->reputation_score >= 500) {
            $this->awardBadge($user, 'Kalkun');
        }
        
        if ($user->reputation_score >= 1000) {
            $this->awardBadge($user, 'Dinosaurus');
        }
        
        $threadCount = $user->threads()->count();
        if ($threadCount >= 50) {
            $this->awardBadge($user, 'Kontributor Pemula');
        }
        
        $postCount = $user->posts()->count();
        if ($postCount >= 100) {
            $this->awardBadge($user, 'Sepuh');
        }
    }

    protected function awardBadge(User $user, $badgeName)
    {
        $badge = Badge::where('name', $badgeName)->first();
        
        if ($badge && !$user->badges()->where('badge_id', $badge->id)->exists()) {
            $user->badges()->attach($badge->id);
            
            Notification::create([
                'user_id' => $user->id,
                'type' => 'badge',
                'notifiable_type' => Badge::class,
                'notifiable_id' => $badge->id,
                'message' => 'You earned the badge: ' . $badge->name,
                'action_url' => route('badges.show', $badge->id),
            ]);
        }
    }
}
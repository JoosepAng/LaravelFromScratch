<?php

namespace App\Policies;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class IdeaPolicy
{

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Idea $idea): bool
    {
        return $user->is($idea->user);
    }

      /**
     * Determine whether the user can ate create the model.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

      /**
     * Determine whether the user can ate create the model.
     */
    public function update(User $user): bool
    {
        return $user->isAdmin();
    }



}

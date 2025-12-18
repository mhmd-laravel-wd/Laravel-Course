<?php

namespace App\Policies;

use App\Models\User;
use App\Models\post;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function index(User $user): bool
    {
        return $user->role->name == 'user';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function show(User $user, post $post): bool
    {
        return $user->id == $post->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        //6
        return $user->role->name == 'super_admin';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function edit(User $user, post $post): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function destroy(User $user, post $post): bool
    {
        return false;
    }
}

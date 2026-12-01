<?php

namespace App\Policies;

use App\Models\User;
use App\Models\article;
use Illuminate\Auth\Access\Response;

class ArticlePolicy
{
    public function update(User $user, Article $article): bool
    {
        return $user->isAdmin() || $user->id === $article->user_id;
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->isAdmin() || $user->id === $article->user_id;
    }

}

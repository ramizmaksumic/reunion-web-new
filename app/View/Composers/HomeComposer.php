<?php

namespace App\View\Composers;

use App\Models\Post;
use App\Models\Project;
use Illuminate\View\View;

class HomeComposer
{
    public function compose(View $view): void
    {
        $cards = collect(config('homepage.projects'));
        $active = Project::query()
            ->whereIn('slug', $cards->pluck('slug')->filter())
            ->where('status', 'aktivan')
            ->get(['slug'])
            ->keyBy('slug');

        $posts = Post::query()
            ->with('category:id,name')
            ->where('created_at', '<=', now())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get(['id', 'slug', 'title', 'image', 'category_id']);

        $view->with([
            'projects' => $cards->map(fn (array $card) => $card + ['project' => $active->get($card['slug'])]),
            'posts' => $posts,
        ]);
    }
}

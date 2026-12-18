<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Http\Request;

final class Analytics
{
    public static function page(Request $request): ?array
    {
        $id = config('analytics.measurement_id');
        if (config('analytics.enabled') !== true || ! is_string($id)
            || ! preg_match('/\AG-[A-Z0-9]{10}\z/', $id)) {
            return null;
        }

        $name = $request->route()?->getName();
        $type = match ($name) {
            'home' => 'home',
            'services' => 'service_listing',
            'web-design', 'web-shop', 'seo-optimization', 'website-maintenance', 'social-media-management', 'web-dev', 'social-media', 'google-ads', 'pr-komunikacija',
            'foto-video', 'branding', 'team-building', 'b4b' => 'service_detail',
            'portfolio' => 'portfolio_listing',
            'single-portfolio' => 'project_detail',
            'post' => 'blog_listing',
            'single-post' => 'blog_article',
            'o-nama' => 'about',
            'contact' => 'contact',
            'project-inquiry' => 'inquiry',
            'privacy-policy', 'cookie-policy' => 'legal',
            default => null,
        };
        if (! $type) {
            return null;
        }

        $path = '/'.trim($request->route()->uri(), '/');
        if ($type === 'project_detail' || $type === 'blog_article') {
            $project = $type === 'project_detail';
            $model = $request->route($project ? 'project' : 'post');
            $class = $project ? Project::class : Post::class;
            if (! ($model instanceof $class) || ! $model->exists
                || ! preg_match('/\A(?!.*\d{6})(?=.*[a-z])[a-z0-9]+(?:-[a-z0-9]+)*\z/', $model->slug)
                || strlen($model->slug) > 80) {
                return null;
            }
            $path = route($name, [$model->slug], false);
        }

        return [
            'id' => $id,
            'debug' => config('analytics.debug') === true,
            'type' => $type,
            'location' => SeoUrl::ORIGIN.$path,
        ];
    }
}

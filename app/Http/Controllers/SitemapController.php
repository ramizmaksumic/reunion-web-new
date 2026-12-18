<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Support\SeoUrl;
use Illuminate\Http\Response;
use XMLWriter;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $routes = [
            'home', 'o-nama', 'services', 'web-design', 'web-shop', 'seo-optimization', 'website-maintenance', 'social-media-management', 'web-dev', 'social-media',
            'google-ads', 'pr-komunikacija', 'foto-video', 'branding', 'team-building',
            'b4b', 'contact', 'portfolio', 'post', 'project-inquiry',
            'privacy-policy', 'cookie-policy',
            'ramiz-maksumic', 'maher-al-osta', 'irma-kajan',
        ];

        $urls = collect($routes)->map(fn ($name) => route($name, [], false));

        // Public listings and detail routes expose saved posts and projects.
        // Project status describes the project's operational state.
        foreach (Post::query()->select('id', 'slug')->lazyById() as $post) {
            if ($this->isRoutableSlug($post->slug)) {
                $urls->push(route('single-post', ['post' => rawurlencode($post->slug)], false));
            }
        }

        foreach (Project::query()->select('id', 'slug')->lazyById() as $project) {
            if ($this->isRoutableSlug($project->slug)) {
                $urls->push(route('single-portfolio', ['project' => rawurlencode($project->slug)], false));
            }
        }

        $xml = new XMLWriter();
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElementNs(null, 'urlset', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        foreach ($urls->unique() as $path) {
            $xml->startElement('url');
            $xml->writeElement('loc', SeoUrl::ORIGIN . $path);
            $xml->endElement();
        }

        $xml->endElement();
        $xml->endDocument();

        return response($xml->outputMemory(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    private function isRoutableSlug(string $slug): bool
    {
        return ! in_array($slug, ['', '.', '..'], true) && ! str_contains($slug, '/');
    }
}

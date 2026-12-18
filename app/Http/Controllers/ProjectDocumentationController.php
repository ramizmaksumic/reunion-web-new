<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProjectDocumentationController extends Controller
{
    public function download(Project $project, int $node): StreamedResponse
    {
        $item = $project->structureNodes()->where('type', 'file')->findOrFail($node);
        $path = $item->attachmentPath();
        $disk = Storage::disk('documentation');
        abort_unless($path && $disk->fileExists($path), 404);

        return $disk->download($path, basename($path), [
            'Content-Type' => 'application/octet-stream',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }

    public function show(Project $project): Response
    {
        $nodes = $project->structureNodes()
            ->whereNull('parent_id')
            ->orderBy('order')
            ->with('children.children') // za MVP je dovoljno
            ->get();

        return response()->view('projects.documentation', compact('project', 'nodes'))
            ->header('Cache-Control', 'private, no-store');
    }
}

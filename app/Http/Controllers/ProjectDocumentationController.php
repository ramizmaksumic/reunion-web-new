<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class ProjectDocumentationController extends Controller
{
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

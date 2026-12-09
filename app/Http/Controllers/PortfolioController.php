<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\SeoUrl;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $page = ($request->query->all() + ['page' => '1'])['page'];
        abort_unless(is_string($page) && preg_match('/^[1-9][0-9]*$/D', $page)
            && filter_var($page, FILTER_VALIDATE_INT) !== false, 404);

        return view('portfolio', ['canonicalUrl' => SeoUrl::portfolio((int) $page)]);
    }

    public function portfolioSingle(Project $project)
    {

        return view('portfolio-single', compact('project'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

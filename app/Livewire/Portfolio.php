<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Pagination\Paginator;
use Livewire\Component;
use Livewire\WithPagination;

class Portfolio extends Component
{
    use WithPagination;


    public string $activeCategory = 'all';

    public function setCategory(string $slug)
    {
        $this->activeCategory = $slug;
        $this->resetPage();
    }
    public function render()
    {
        $query = Project::query()
            ->when($this->activeCategory !== 'all', function ($query) {
                $query->whereHas('category', fn ($category) => $category->where('slug', $this->activeCategory));
            })
            ->orderBy('id');

        $perPage = 9;
        $page = Paginator::resolveCurrentPage();
        $total = $query->count();
        $lastPage = max(1, (int) ceil($total / $perPage));

        if (request()->routeIs('portfolio')) {
            abort_if($page > $lastPage, 404);
        }

        return view('livewire.portfolio', [
            'categories' => Category::all(),
            'projects' => $query->paginate($perPage, page: $page, total: $total),
        ])->extends('portfolio')->section('div');
    }
}

<?php

namespace App\Livewire;

use App\Services\BlogService;
use Livewire\Component;
use Livewire\WithPagination;

class BlogManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $category = '';
    public array $categories = [];

    public function mount(): void
    {
        $this->categories = app(BlogService::class)->getCategories()->toArray();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $blogService = app(BlogService::class);

        if ($this->category) {
            $blogs = $blogService->blogRepository->byCategory($this->category);
        } else {
            $blogs = $blogService->getPublished(12);
        }

        return view('livewire.blog-manager', compact('blogs'));
    }
}

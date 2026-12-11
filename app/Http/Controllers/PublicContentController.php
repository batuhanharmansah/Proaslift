<?php

namespace App\Http\Controllers;

use App\Services\SeoContentService;
use Illuminate\View\View;

class PublicContentController extends Controller
{
    public function __construct(
        private readonly SeoContentService $seo
    ) {
    }

    public function home(): View
    {
        return view('welcome', [
            'seo' => $this->seo,
            'modules' => $this->seo->modules(),
            'blogPosts' => $this->seo->blogPosts(),
        ]);
    }

    public function module(string $slug): View
    {
        $module = $this->seo->findModule($slug);
        abort_if($module === null, 404);

        $allModules = $this->seo->modules();
        $otherModules = array_filter(
            $allModules,
            static fn (array $item): bool => $item['slug'] !== $slug
        );

        return view('public.module', [
            'seo' => $this->seo,
            'module' => $module,
            'otherModules' => $otherModules,
        ]);
    }

    public function blogIndex(): View
    {
        return view('public.blog.index', [
            'seo' => $this->seo,
            'posts' => $this->seo->blogPosts(),
            'modules' => $this->seo->modules(),
        ]);
    }

    public function blogShow(string $slug): View
    {
        $post = $this->seo->findBlogPost($slug);
        abort_if($post === null, 404);

        $otherPosts = array_filter(
            $this->seo->blogPosts(),
            static fn (array $item): bool => $item['slug'] !== $slug
        );

        return view('public.blog.show', [
            'seo' => $this->seo,
            'post' => $post,
            'otherPosts' => $otherPosts,
            'modules' => $this->seo->modules(),
        ]);
    }
}

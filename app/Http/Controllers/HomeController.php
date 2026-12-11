<?php

namespace App\Http\Controllers;

use App\Services\BlogService;
use App\Services\SeoService;
use App\Support\PageFaqs;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected BlogService $blogService,
        protected SeoService $seoService
    ) {}

    public function index(): View
    {
        $recentPosts = $this->blogService->getRecentPosts(3);

        $faqs = PageFaqs::for('home');

        $seo = $this->seoService->forPage(
            title: 'Personal Injury Lawyer Queens & NY | Shapiro the Hero',
            description: 'Need a Hero? Call Shapiro. Adam L. Shapiro, a former insurance defense lawyer, helps people hurt in Queens and across New York. Call (970) 742-7476.',
            canonicalUrl: url('/'),
            options: ['faqs' => $faqs]
        );

        return view('pages.home', compact('recentPosts', 'seo', 'faqs'));
    }
}

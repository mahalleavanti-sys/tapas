<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    /**
     * Valid blog post slugs mapped to their Blade view names.
     *
     * @var array<string, string>
     */
    private const BLOG_VIEWS = [
        'benefits-of-yoga' => 'pages.blogs.benefits-of-yoga',
        'best-yoga-poses-help-in-sciatica-pain' => 'pages.blogs.best-yoga-poses-help-in-sciatica-pain',
        'how-to-overcome-postpartum-depression-through-yoga' => 'pages.blogs.how-to-overcome-postpartum-depression-through-yoga',
        'prenatal-yoga-for-pregnant-women' => 'pages.blogs.prenatal-yoga-for-pregnant-women',
    ];

    public function home(): View
    {
        return view('pages.home');
    }

    public function schedule(): View
    {
        return view('pages.schedule');
    }

    public function pricing(): View
    {
        return view('pages.pricing');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function blog(): View
    {
        return view('pages.blog');
    }

    public function faq(): View
    {
        return view('pages.faq');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function blogPost(string $slug): View
    {
        $view = self::BLOG_VIEWS[$slug] ?? null;
        abort_if($view === null, 404);

        return view($view);
    }
}

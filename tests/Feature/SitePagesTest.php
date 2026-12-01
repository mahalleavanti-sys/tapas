<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    #[DataProvider('mainPagesProvider')]
    public function test_main_pages_render_successfully(string $uri, string $expectedTitle, string $expectedText): void
    {
        $response = $this->get($uri);

        $response->assertOk();
        $response->assertSee($expectedTitle, false);
        $response->assertSee($expectedText, false);
    }

    public static function mainPagesProvider(): array
    {
        return [
            'home' => ['/', '<title>Tapas Yoga Studio</title>', 'Why it\'s important'],
            'schedule' => ['/schedule', '<title>Tapas Yoga :: Schedule</title>', 'Schedule 2026'],
            'pricing' => ['/pricing', '<title>Tapas Yoga :: Pricing</title>', 'Pay as you wish'],
            'about' => ['/about', '<title>Tapas Yoga :: About Us</title>', 'Discover the power within...'],
            'blog' => ['/blog', '<title>Tapas Yoga :: Blog</title>', 'Benefits Of Yoga'],
            'faq' => ['/faq', '<title>Tapas Yoga :: FAQ</title>', 'Frequently Ask Question'],
            'contact' => ['/contact', '<title>Tapas Yoga :: Contact Us</title>', 'Send us a message'],
        ];
    }

    #[DataProvider('blogPostsProvider')]
    public function test_blog_posts_render_successfully(string $slug, string $expectedTitle): void
    {
        $response = $this->get("/blogs/{$slug}");

        $response->assertOk();
        $response->assertSee($expectedTitle, false);
        $response->assertSee('Mrunali Thakare', false);
    }

    public static function blogPostsProvider(): array
    {
        return [
            'benefits-of-yoga' => [
                'benefits-of-yoga',
                '<title>Tapas Yoga :: Benefits Of Yoga</title>',
            ],
            'sciatica' => [
                'best-yoga-poses-help-in-sciatica-pain',
                '<title>Tapas Yoga :: Best Yoga Poses Help In Sciatica Pain</title>',
            ],
            'postpartum' => [
                'how-to-overcome-postpartum-depression-through-yoga',
                '<title>Tapas Yoga :: How To Overcome Postpartum Depression Through Yoga?</title>',
            ],
            'prenatal' => [
                'prenatal-yoga-for-pregnant-women',
                '<title>Tapas Yoga :: Prenatal Yoga For Pregnant Women</title>',
            ],
        ];
    }

    public function test_unknown_blog_post_returns_404(): void
    {
        $this->get('/blogs/non-existent-article')->assertNotFound();
    }

    #[DataProvider('legacyHtmlRedirectsProvider')]
    public function test_legacy_html_urls_redirect_to_laravel_routes(string $legacyUri, string $targetUri): void
    {
        $response = $this->get($legacyUri);

        $response->assertStatus(301);
        $response->assertRedirect($targetUri);
    }

    public static function legacyHtmlRedirectsProvider(): array
    {
        return [
            ['/index.html', '/'],
            ['/schedule.html', '/schedule'],
            ['/pricing.html', '/pricing'],
            ['/about.html', '/about'],
            ['/blog.html', '/blog'],
            ['/faq.html', '/faq'],
            ['/contact.html', '/contact'],
            ['/blogs/benefits-of-yoga.html', '/blogs/benefits-of-yoga'],
            ['/blogs/best-yoga-poses-help-in-sciatica-pain.html', '/blogs/best-yoga-poses-help-in-sciatica-pain'],
            ['/blogs/how-to-overcome-postpartum-depression-through-yoga.html', '/blogs/how-to-overcome-postpartum-depression-through-yoga'],
            ['/blogs/prenatal-yoga-for-pregnant-women.html', '/blogs/prenatal-yoga-for-pregnant-women'],
        ];
    }

    public function test_home_page_includes_revolution_slider_and_home_footer_cta(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('rev_slider_1_1', false);
        $response->assertSee('cta-buttons-row', false);
        $response->assertSee('+91 8830974594', false);
        $response->assertSee('tel:+918830974594', false);
        $response->assertSee('mailto:tapascenterindia@gmail.com', false);
        $response->assertDontSee('8856023590', false);
        $response->assertDontSee('hi@tapas.studio', false);
        $response->assertSee('/assets/css/yoga3.css', false);
        $response->assertSee('/plugins/rs-plugin-5.3.1/css/settings.css', false);
    }

    public function test_contact_page_includes_email_script(): void
    {
        $response = $this->get('/contact');

        $response->assertOk();
        $response->assertSee('/assets/js/email.js', false);
        $response->assertSee('Have questions or want to book a session?', false);
        $response->assertSee('tel:+918830974594', false);
        $response->assertSee('+91 8830974594', false);
        $response->assertSee('mailto:tapascenterindia@gmail.com', false);
        $response->assertSee('tapascenterindia@gmail.com', false);
        $response->assertDontSee('8856023590', false);
        $response->assertDontSee('hi@tapas.studio', false);
    }
}

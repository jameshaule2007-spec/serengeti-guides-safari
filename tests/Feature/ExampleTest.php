<?php

namespace Tests\Feature;

use App\Support\Content;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Tests\TestCase;

// Hakikisha kurasa zote zinafunguka (lugha 3) na fomu zinafanya kazi.
class ExampleTest extends TestCase
{
    private array $pages = ['/', '/safaris', '/safaris/great-migration-river-crossings', '/day-trips', '/trekking',
        '/great-migration', '/destinations', '/destinations/serengeti', '/guides', '/guides/joseph', '/gallery',
        '/about', '/reviews', '/blog', '/blog/what-to-pack-for-safari', '/contact', '/contact-us', '/faq', '/terms', '/privacy'];

    public function test_all_pages_load_in_every_language(): void
    {
        foreach (['', '/fr', '/it'] as $prefix) {
            foreach ($this->pages as $p) {
                $this->get($prefix.($p === '/' && $prefix ? '' : $p))->assertOk();
            }
        }
        $this->get('/sitemap.xml')->assertOk()->assertSee('/fr/blog');
    }

    public function test_french_pages_are_translated_and_links_keep_the_language(): void
    {
        $this->get('/fr')->assertOk()->assertSee('lang="fr"', false)->assertSee('Organiser mon safari')
            ->assertSee('href="/fr/safaris"', false);
    }

    public function test_every_blog_post_loads(): void
    {
        foreach (Content::posts() as $p) {
            $this->get("/blog/{$p['slug']}")->assertOk()->assertSee('In this article')->assertSee('About the author');
        }
        $this->get('/blog')->assertOk()->assertSee('Most read')->assertSee('Tanzania travel guide');
    }

    public function test_old_journal_links_redirect_to_blog(): void
    {
        $this->get('/journal')->assertRedirect('/blog');
        $this->get('/fr/journal/what-to-pack-for-safari')->assertRedirect('/fr/blog/what-to-pack-for-safari');
    }

    public function test_search_finds_safaris_and_articles(): void
    {
        $this->get('/search?q=serengeti')->assertOk()->assertSee('results for')->assertSee('/safaris/', false)->assertSee('/blog/', false);
        $this->get('/fr/search?q=zzzz')->assertOk()->assertSee('Aucun résultat');
        $this->get('/search')->assertOk();
    }

    public function test_unknown_pages_return_404(): void
    {
        $this->get('/safaris/no-such-safari')->assertNotFound()->assertSee('get lost sometimes');
    }

    public function test_contact_form_sends_request(): void
    {
        $this->withoutMiddleware(ValidateCsrfToken::class)
            ->post('/contact', ['arrival' => '2027-08', 'name' => 'Test', 'email' => 'test@example.com', 'adults' => 2])
            ->assertRedirect('/contact')
            ->assertSessionHas('sent');
    }

    public function test_contact_form_validates(): void
    {
        $this->withoutMiddleware(ValidateCsrfToken::class)
            ->post('/contact', ['arrival' => 'bad', 'email' => 'nope'])
            ->assertSessionHasErrors(['arrival', 'name', 'email']);
    }

    public function test_contact_us_message_sends_and_keeps_language(): void
    {
        $this->withoutMiddleware(ValidateCsrfToken::class)
            ->post('/fr/contact-us', ['name' => 'Test', 'email' => 'test@example.com', 'message' => 'Hello'])
            ->assertRedirect('/fr/contact-us')
            ->assertSessionHas('sent');

        $this->withoutMiddleware(ValidateCsrfToken::class)
            ->post('/contact-us', ['email' => 'nope'])
            ->assertSessionHasErrors(['name', 'email', 'message']);
    }
}

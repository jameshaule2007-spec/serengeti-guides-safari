<?php

namespace Tests\Feature;

use Tests\TestCase;

// Hakikisha kurasa zote zinafunguka na fomu zinafanya kazi.
class ExampleTest extends TestCase
{
    public function test_all_pages_load(): void
    {
        $pages = ['/', '/safaris', '/safaris/great-migration-river-crossings', '/great-migration', '/destinations',
            '/destinations/serengeti', '/guides', '/guides/joseph', '/about', '/reviews', '/journal',
            '/journal/what-to-pack-for-safari', '/contact', '/faq', '/terms', '/privacy', '/sitemap.xml'];

        foreach ($pages as $p) {
            $this->get($p)->assertOk();
        }
    }

    public function test_every_journal_post_loads(): void
    {
        foreach (\App\Support\Content::posts() as $p) {
            $this->get("/journal/{$p['slug']}")->assertOk()->assertSee('In this article')->assertSee('About the author');
        }
        $this->get('/journal')->assertOk()->assertSee('Most read')->assertSee('Tanzania travel guide');
    }

    public function test_unknown_pages_return_404(): void
    {
        $this->get('/safaris/no-such-safari')->assertNotFound()->assertSee('get lost sometimes');
    }

    public function test_contact_form_sends_request(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->post('/contact', ['arrival' => '2027-08', 'name' => 'Test', 'email' => 'test@example.com', 'adults' => 2])
            ->assertRedirect('/contact')
            ->assertSessionHas('sent');
    }

    public function test_contact_form_validates(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->post('/contact', ['arrival' => 'bad', 'email' => 'nope'])
            ->assertSessionHasErrors(['arrival', 'name', 'email']);
    }
}

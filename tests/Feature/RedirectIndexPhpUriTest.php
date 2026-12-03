<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedirectIndexPhpUriTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_php_paths_redirect_once_to_the_clean_url(): void
    {
        Page::query()->create([
            'slug' => 'contato',
            'template' => 'custom',
            'status' => 'published',
            'published_at' => now(),
            'seo_title' => 'Contato',
            'content' => ['sections' => []],
        ]);

        $base = rtrim((string) config('app.url'), '/');

        $this->get('/index.php')
            ->assertStatus(301)
            ->assertRedirect($base.'/');

        $this->get('/index.php/')
            ->assertStatus(301)
            ->assertRedirect($base.'/');

        $this->get('/index.php/contato?x=1')
            ->assertStatus(301)
            ->assertRedirect($base.'/contato?x=1');

        $this->get('/index.php/manutencao-de-sites-wordpress')
            ->assertStatus(301)
            ->assertRedirect($base.'/manutencao-de-sites-wordpress');

        $this->get('/contato')->assertOk();
    }
}

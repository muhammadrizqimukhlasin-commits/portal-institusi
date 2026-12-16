<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Politeknik Negeri Banjarmasin');
        $response->assertSee('Prestasi Mahasiswa');
        $response->assertSee('Tim Robotik Poliban Raih Juara 1');
    }

    public function test_public_pages_render_successfully(): void
    {
        foreach (['profile', 'study-programs', 'facilities', 'news.index'] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_news_detail_page_renders_successfully(): void
    {
        $response = $this->get(route('news.show', 'tim-robotik-poliban-raih-juara-1-kontes-robot-indonesia'));

        $response->assertOk();
        $response->assertSee('Tim Robotik Poliban Raih Juara 1 Kontes Robot Indonesia Regional Kalimantan');
        $response->assertSee('Berita Lainnya');
    }

    public function test_news_search_filters_posts(): void
    {
        $response = $this->get(route('news.index', ['q' => 'Robotik']));

        $response->assertOk();
        $response->assertSee('Tim Robotik Poliban Raih Juara 1');
        $response->assertDontSee('Peresmian Gedung Laboratorium Terpadu Energi Terbarukan');
    }

    public function test_news_search_empty_state_is_shown(): void
    {
        $response = $this->get(route('news.index', ['q' => 'kata-kunci-tidak-ada']));

        $response->assertOk();
        $response->assertSee('Berita tidak ditemukan');
    }

    public function test_unknown_news_slug_returns_not_found(): void
    {
        $this->get(route('news.show', 'slug-yang-tidak-ada'))->assertNotFound();
    }
}

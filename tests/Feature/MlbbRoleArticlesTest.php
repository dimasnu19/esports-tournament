<?php

namespace Tests\Feature;

use App\Support\MlbbRoleGuide;
use Tests\TestCase;

class MlbbRoleArticlesTest extends TestCase
{
    public function test_home_page_displays_six_mlbb_roles_with_svg_icons_and_article_links(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        $roles = MlbbRoleGuide::all();
        $this->assertCount(6, $roles);

        foreach ($roles as $role) {
            $response->assertSee($role['label']);
            $response->assertSee(route('articles.show', $role['slug']), false);
        }

        $response->assertSee('<svg xmlns="http://www.w3.org/2000/svg"', false);
        $response->assertDontSee('10 Wave (10 Tim)');
        $response->assertDontSee('Playoff BO3 & BO5');
    }

    public function test_each_mlbb_role_article_page_renders_role_details_and_svg_icon(): void
    {
        foreach (MlbbRoleGuide::all() as $role) {
            $response = $this->get(route('articles.show', $role['slug']));

            $response->assertStatus(200);
            $response->assertSee($role['title']);
            $response->assertSee($role['summary']);
            $response->assertSee($role['hero_examples'][0]);
            $response->assertSee('<svg xmlns="http://www.w3.org/2000/svg"', false);
        }
    }

    public function test_articles_index_page_lists_all_six_mlbb_role_guides(): void
    {
        $response = $this->get(route('articles'));

        $response->assertStatus(200);
        $response->assertSee('Panduan Role / Posisi MLBB', false);

        foreach (MlbbRoleGuide::all() as $role) {
            $response->assertSee($role['label'], false);
            $response->assertSee(route('articles.show', $role['slug']), false);
        }
    }
}

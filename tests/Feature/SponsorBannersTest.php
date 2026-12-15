<?php

namespace Tests\Feature;

use Tests\TestCase;

class SponsorBannersTest extends TestCase
{
    public function test_home_page_displays_three_official_sponsor_banners_with_external_links(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        $expectedBanners = [
            [
                'title' => 'TURNAMEN DANA X WARKOPOLI',
                'image' => 'assets/landing/img/sponsor/baner1.png',
                'url' => 'https://www.dana.id',
            ],
            [
                'title' => 'TOP UP DIAMOND MLBB KILAT',
                'image' => 'assets/landing/img/sponsor/baner2.png',
                'url' => 'https://www.codashop.com/id-id/mobile-legends',
            ],
            [
                'title' => 'MABAR ANTI LAG & GEAR PRO',
                'image' => 'assets/landing/img/sponsor/baner3.png',
                'url' => 'https://duniagames.co.id',
            ],
        ];

        foreach ($expectedBanners as $banner) {
            $this->assertFileExists(public_path($banner['image']));
            $response->assertSee($banner['image'], false);
            $response->assertSee('alt="' . e($banner['title']) . '"', false);
            $response->assertSee('href="' . $banner['url'] . '" target="_blank" rel="noopener noreferrer"', false);
        }

        $response->assertSee('sponsor-banner-card', false);
        $response->assertDontSee('sponsor-banner-content', false);
        $response->assertDontSee('offer-bg1.jpg');
        $response->assertDontSee('offer-bg2.jpg');
        $response->assertDontSee('offer-bg3.png');
    }
}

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
                'badge' => 'DANA x Warkopoli',
                'title' => 'TURNAMEN DANA X WARKOPOLI',
                'cta' => 'Daftar & Bayar Praktis Pakai DANA',
                'url' => 'https://www.dana.id',
            ],
            [
                'badge' => 'Official Top-Up Partner',
                'title' => 'TOP UP DIAMOND MLBB KILAT',
                'cta' => 'Diskon & Cashback Spesial Peserta',
                'url' => 'https://www.codashop.com/id-id/mobile-legends',
            ],
            [
                'badge' => 'Official Gaming Partner',
                'title' => 'MABAR ANTI LAG & GEAR PRO',
                'cta' => 'Cek Promo Paket Gaming & Aksesoris',
                'url' => 'https://duniagames.co.id',
            ],
        ];

        foreach ($expectedBanners as $banner) {
            $response->assertSee($banner['badge']);
            $response->assertSee($banner['title']);
            $response->assertSee($banner['cta']);
            $response->assertSee('href="' . $banner['url'] . '" target="_blank" rel="noopener noreferrer"', false);
        }

        $response->assertSee('sponsor-banner-card', false);
        $response->assertSee('fa-arrow-up-right-from-square', false);
        $response->assertDontSee('offer-bg1.jpg');
        $response->assertDontSee('offer-bg2.jpg');
        $response->assertDontSee('offer-bg3.png');
    }
}

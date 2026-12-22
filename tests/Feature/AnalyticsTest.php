<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_analytics_and_consent_banner_are_hidden_without_measurement_id(): void
    {
        config([
            'analytics.ga4_id' => '',
            'analytics.enabled' => true,
            'analytics.debug' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('googletagmanager.com/gtag/js', false)
            ->assertDontSee('id="cookie-consent-banner"', false);
    }

    public function test_analytics_consent_banner_and_debug_mode_follow_config(): void
    {
        config([
            'analytics.ga4_id' => 'G-TEST123456',
            'analytics.enabled' => true,
            'analytics.debug' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://www.googletagmanager.com/gtag/js?id=G-TEST123456', false)
            ->assertSee("gtag('consent', 'default'", false)
            ->assertSee("analytics_storage: 'denied'", false)
            ->assertSee('debug_mode: false', false)
            ->assertSee('window.temuTrack', false)
            ->assertSee('window.temuPageView', false)
            ->assertSee('id="cookie-consent-banner"', false)
            ->assertSee('Terima analitik')
            ->assertSee('Tolak');

        config(['analytics.debug' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('debug_mode: true', false);
    }

    public function test_analytics_can_be_disabled_even_when_measurement_id_exists(): void
    {
        config([
            'analytics.ga4_id' => 'G-TEST123456',
            'analytics.enabled' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('googletagmanager.com/gtag/js', false)
            ->assertDontSee('id="cookie-consent-banner"', false);
    }

    public function test_privacy_policy_discloses_analytics_and_provides_cookie_preference_button(): void
    {
        config([
            'analytics.ga4_id' => 'G-TEST123456',
            'analytics.enabled' => true,
        ]);

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('Google Analytics 4')
            ->assertSee('temumua_cookie_consent')
            ->assertSee('Ubah preferensi cookie analitik')
            ->assertSee('window.temuOpenConsent', false)
            ->assertSee('id="cookie-consent-banner"', false);
    }
}

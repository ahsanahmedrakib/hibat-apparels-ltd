<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageTest extends TestCase
{
    public function test_home_page_is_displayed(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Hibat Apparels');
        $response->assertSee('Functional Outerwear');
        $response->assertSee('Product portfolio');
        $response->assertSee('aria-label="Chat on WhatsApp"', false);
        $response->assertSee('https://wa.me/8801816880452', false);
        $response->assertSee('+880 1816 880452');
    }

    public function test_about_page_is_displayed(): void
    {
        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertSee('About Hibat');
        $response->assertSee('Our services include');
        $response->assertSee('Certifications');
    }

    public function test_products_page_lists_every_product_category(): void
    {
        $response = $this->get(route('products'));

        $response->assertOk();

        foreach (config('site.products') as $product) {
            $response->assertSee($product['name']);
        }
    }

    public function test_contact_page_lists_every_office(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk();

        foreach (config('site.locations') as $location) {
            $response->assertSee($location['address']);
        }

        $response->assertSee('1s0x3755c5000d6da539%3A0xfe8fdbbd1c8439bc', false);
        $response->assertSee('1s0x3755c51fabc1004f%3A0x9bccd8abdfc0e005', false);
    }

    public function test_locations_route_returns_404(): void
    {
        $response = $this->get('/locations');

        $response->assertNotFound();
        $response->assertSee('Back to home');
        $response->assertSee('Skip to content');
        $response->assertSee('Compliance');
    }

    public function test_contact_page_is_displayed(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk();
        $response->assertSee('Tell us about your project');
        $response->assertSee('action="'.route('contact.store').'"', false);
    }
}

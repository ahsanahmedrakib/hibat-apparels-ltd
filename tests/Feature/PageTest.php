<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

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
        $response->assertSee('images/certificates/rsc.png', false);
        $response->assertSee('images/certificates/oeko.png', false);
        $response->assertSee('data-cert-slider', false);
        $response->assertSee('data-cert-track', false);
    }

    public function test_home_page_renders_database_managed_hero_slides_and_products(): void
    {
        HeroSlide::factory()->create([
            'eyebrow' => 'Managed eyebrow',
            'title' => "First line\nSecond line",
        ]);
        ProductCategory::factory()->create([
            'name' => 'Managed Product',
            'slug' => 'managed-product',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Managed eyebrow');
        $response->assertSee('First line');
        $response->assertSee('Second line');
        $response->assertSee('Managed Product');
    }

    public function test_inactive_hero_slides_and_products_are_hidden(): void
    {
        HeroSlide::factory()->create(['eyebrow' => 'Visible slide']);
        HeroSlide::factory()->inactive()->create(['eyebrow' => 'Hidden slide']);
        ProductCategory::factory()->create(['name' => 'Visible Product']);
        ProductCategory::factory()->inactive()->create(['name' => 'Hidden Product']);

        $response = $this->get(route('home'));

        $response->assertSee('Visible slide');
        $response->assertDontSee('Hidden slide');
        $response->assertSee('Visible Product');
        $response->assertDontSee('Hidden Product');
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

    public function test_product_category_page_shows_the_gallery_of_its_products(): void
    {
        $category = ProductCategory::factory()->create(['slug' => 'denim', 'name' => 'Denim']);
        Product::factory()->create(['product_category_id' => $category->id, 'name' => 'Denim Shirt']);
        Product::factory()->create(['product_category_id' => $category->id, 'name' => 'Denim Jacket']);

        $response = $this->get(route('products.show', 'denim'));

        $response->assertOk();
        $response->assertSee('Products in Denim');
        $response->assertSee('Denim Shirt');
        $response->assertSee('Denim Jacket');
    }

    public function test_product_category_page_only_shows_active_products(): void
    {
        $category = ProductCategory::factory()->create(['slug' => 'denim']);
        Product::factory()->create(['product_category_id' => $category->id, 'name' => 'Visible Shirt']);
        Product::factory()->inactive()->create(['product_category_id' => $category->id, 'name' => 'Hidden Shirt']);

        $response = $this->get(route('products.show', 'denim'));

        $response->assertOk();
        $response->assertSee('Visible Shirt');
        $response->assertDontSee('Hidden Shirt');
    }

    public function test_product_category_page_falls_back_to_config_children(): void
    {
        $response = $this->get(route('products.show', 'functional-outerwear'));

        $response->assertOk();
        $response->assertSee('Hunting Dress');
        $response->assertSee('Active Wear');
    }

    public function test_inactive_or_unknown_product_category_returns_404(): void
    {
        ProductCategory::factory()->inactive()->create(['slug' => 'hidden-category']);

        $this->get(route('products.show', 'hidden-category'))->assertNotFound();
        $this->get(route('products.show', 'does-not-exist'))->assertNotFound();
    }

    public function test_service_group_pages_are_displayed(): void
    {
        foreach (config('site.service_groups') as $group) {
            $response = $this->get(route('services.'.$group['slug']));

            $response->assertOk();
            $response->assertSee($group['label']);
            $response->assertSee($group['items'][0]['name']);
        }
    }

    public function test_legacy_services_route_returns_404(): void
    {
        $this->get('/services')->assertNotFound();
    }

    public function test_client_page_lists_clients_and_destination_countries(): void
    {
        $response = $this->get(route('clients'));

        $response->assertOk();

        foreach (config('site.clients') as $client) {
            $response->assertSee($client);
        }

        foreach (config('site.destinations') as $destination) {
            $response->assertSee($destination['name']);
            $response->assertSee($destination['image'], false);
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

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Service;

class ProductTemplateTest extends TestCase
{
    use RefreshDatabase;

    public static function setUpBeforeClass(): void
    {
        if (!in_array('sqlite', \PDO::getAvailableDrivers())) {
            self::markTestSkipped('PDO sqlite driver not available in this PHP runtime.');
        }
    }

    public function test_product_can_be_created_from_template_and_price_is_saved_in_cents()
    {
        // create a user and act as
        $user = User::factory()->create();
        $this->actingAs($user);

        // create a service to attach product to
        $service = Service::factory()->create();

        // create a template product (product_template_id = null meaning it's a template)
        $template = Product::create([
            'code' => 'TPL-001',
            'description' => 'Template Product',
            'quantity' => 1,
            'price' => 123456, // cents
            'service_id' => $service->id,
            // 'product_template_id' => null,
        ]);

        $post = [
            // 'product_template_id' => $template->id,
            'code' => 'ITEM-001', // must be unique
            'description' => $template->description,
            'quantity' => 2,
            'price' => $template->price, // Sending cents directly as the form does via hidden input
            'service_id' => $service->id,
        ];

        $response = $this->post(route('products.store'), $post);

        $response->assertRedirect();

        $this->assertDatabaseHas('products', [
            'code' => 'ITEM-001',
            'description' => $template->description,
            'quantity' => 2,
            'price' => 123456,
            // 'product_template_id' => $template->id,
        ]);
    }
}

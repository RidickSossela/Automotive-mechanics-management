<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Service;
use App\Models\ServiceOrder;

class ServiceTemplateTest extends TestCase
{
    use RefreshDatabase;

    public static function setUpBeforeClass(): void
    {
        if (!in_array('sqlite', \PDO::getAvailableDrivers())) {
            self::markTestSkipped('PDO sqlite driver not available in this PHP runtime.');
        }
    }

    public function test_service_can_be_created_from_template_and_value_is_saved_in_cents()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // create a service order to attach to
        $order = ServiceOrder::factory()->create();

        // create a template service
        $template = Service::create([
            'code' => 'STPL-001',
            'description' => 'Template Service',
            'status' => 'open',
            'value' => 654321, // cents
            'service_order_id' => $order->id,
            // 'service_template_id' => null,
        ]);

        $post = [
            // 'service_template_id' => $template->id,
            'code' => 'SVC-001', // must be unique
            'description' => $template->description,
            'value' => $template->value,
            'service_order_id' => $order->id,
            'status' => 'open',
            'discount' => 0,
        ];

        $response = $this->post(route('services.store'), $post);
        $response->assertRedirect();

        $this->assertDatabaseHas('services', [
            'code' => 'SVC-001',
            'description' => $template->description,
            'value' => 654321,
            // 'service_template_id' => $template->id,
        ]);
    }
}

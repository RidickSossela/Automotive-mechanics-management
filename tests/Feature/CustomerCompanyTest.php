<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Company;
use App\Models\Customer;

class CustomerCompanyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // skip if sqlite PDO driver not available in the environment
        if (!extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('PDO SQLite extension is required to run these feature tests.');
        }

        parent::setUp();
    }

    public function test_cannot_create_two_customers_with_same_company_nationalId()
    {
        // create first customer via company inline
        $response1 = $this->post(route('customers.store'), [
            'type' => 'company',
            'company' => [
                'nationalId' => '123456789',
                'name' => 'Acme Ltd',
            ],
        ]);

        $response1->assertRedirect();
        $this->assertDatabaseHas('companies', ['nationalId' => '123456789']);
        $company = Company::where('nationalId', '123456789')->first();
        $this->assertDatabaseHas('customers', ['company_id' => $company->id]);

        // attempt to create another customer with same nationalId
        $response2 = $this->post(route('customers.store'), [
            'type' => 'company',
            'company' => [
                'nationalId' => '123456789',
                'name' => 'Acme Clone',
            ],
        ]);

        // Should redirect back with errors
        $response2->assertSessionHasErrors();
        $this->assertCount(1, Customer::where('company_id', $company->id)->get());
    }

    public function test_update_cannot_change_company_association_to_existing_company()
    {
        // create two companies/customers
        $this->post(route('customers.store'), [
            'type' => 'company',
            'company' => [
                'nationalId' => 'AAA111',
                'name' => 'First Co',
            ],
        ]);

        $this->post(route('customers.store'), [
            'type' => 'company',
            'company' => [
                'nationalId' => 'BBB222',
                'name' => 'Second Co',
            ],
        ]);

        $first = Customer::whereHas('company', function($q){ $q->where('nationalId','AAA111'); })->first();
        $second = Customer::whereHas('company', function($q){ $q->where('nationalId','BBB222'); })->first();

        // attempt to change second customer's company by submitting a company_id equal to first's company id
        $response = $this->put(route('customers.update', $second), [
            'type' => 'company',
            'company_id' => $first->company_id,
            'company' => [
                // empty company payload simulating attempt to change association
            ],
        ]);

        $response->assertSessionHasErrors();

        // ensure associations unchanged
        $this->assertDatabaseHas('customers', ['id' => $first->id, 'company_id' => $first->company_id]);
        $this->assertDatabaseHas('customers', ['id' => $second->id, 'company_id' => $second->company_id]);
    }
}

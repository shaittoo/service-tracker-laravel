<?php

use App\Models\ServiceRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates a service request from the form', function () {
    $response = $this->post('/service-requests', [
        'customer_name' => 'Maria',
        'appliance' => 'Washer',
        'issue' => 'Not draining',
        'status' => 'new',
    ]);

    $response->assertRedirect('/service-requests');
    expect(ServiceRequest::where('customer_name', 'Maria')->exists())->toBeTrue();
});

it('rejects a request with missing fields', function () {
    $response = $this->post('/service-requests', []);

    $response->assertSessionHasErrors(['customer_name', 'appliance', 'issue', 'status']);
    expect(ServiceRequest::count())->toBe(0);
});

it('updates the status through the API', function () {
    $serviceRequest = ServiceRequest::create([
        'customer_name' => 'Jose',
        'appliance' => 'Dryer',
        'issue' => 'No heat',
        'status' => 'new',
    ]);

    $this->patchJson("/api/service-requests/{$serviceRequest->id}/status", ['status' => 'scheduled'])
        ->assertOk()
        ->assertJson(['status' => 'scheduled']);

    expect($serviceRequest->fresh()->status)->toBe('scheduled');
});

it('rejects an invalid status through the API', function () {
    $serviceRequest = ServiceRequest::create([
        'customer_name' => 'Ana',
        'appliance' => 'Oven',
        'issue' => 'Won\'t turn on',
        'status' => 'new',
    ]);

    $this->patchJson("/api/service-requests/{$serviceRequest->id}/status", ['status' => 'banana'])
        ->assertStatus(422);
});

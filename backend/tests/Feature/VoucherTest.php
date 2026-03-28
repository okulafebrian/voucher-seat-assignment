<?php

use App\Enums\AircraftType;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('generates a voucher successfully', function () {
    $response = $this->postJson('/api/generate', [
        'name' => 'Vincent',
        'id' => '123',
        'flightNumber' => 'GA123',
        'date' => '2026-04-01',
        'aircraft' => AircraftType::ATR->value,
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'seats',
        ])
        ->assertJson(['success' => true]);

    $json = $response->json();
    expect($json['seats'])->toBeArray();
    expect(count($json['seats']))->toBe(3);

    $this->assertDatabaseHas('vouchers', [
        'flight_number' => 'GA123',
        'flight_date' => '2026-04-01',
    ]);
});

test('validates generate voucher input', function () {
    $response = $this->postJson('/api/generate', [
        'name' => '',
        'id' => '',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'id', 'flightNumber', 'date', 'aircraft']);
});

test('checks voucher exists true', function () {
    Voucher::create([
        'crew_name' => 'Vincent',
        'crew_id' => '123',
        'flight_number' => 'GA123',
        'flight_date' => '2026-04-01',
        'aircraft_type' => AircraftType::ATR->value,
        'seat1' => '1A',
        'seat2' => '1C',
        'seat3' => '1D',
    ]);

    $response = $this->postJson('/api/check', [
        'flightNumber' => 'GA123',
        'date' => '2026-04-01',
    ]);

    $response->assertStatus(200)
        ->assertJson(['exists' => true]);
});

test('checks voucher exists false', function () {
    $response = $this->postJson('/api/check', [
        'flightNumber' => 'GA321',
        'date' => '2026-04-10',
    ]);

    $response->assertStatus(200)
        ->assertJson(['exists' => false]);
});

test('validates check voucher input', function () {
    $response = $this->postJson('/api/check', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['flightNumber', 'date']);
});

<?php

use App\Models\Province;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('province CRUD endpoints', function () {
    test('creates a province with valid data', function () {
        $data = [
            'code' => 'PR-01',
            'name' => 'Province One',
        ];

        $response = $this->postJson('/api/provinces', $data);

        $response
            ->assertCreated()
            ->assertJsonPath('data.code', 'PR-01')
            ->assertJsonPath('data.name', 'Province One');

        $this->assertDatabaseHas('provinces', $data);
    });

    test('rejects a province name longer than 50 characters', function () {
        $data = [
            'code' => 'PR-02',
            'name' => str_repeat('a', 51),
        ];

        $response = $this->postJson('/api/provinces', $data);

        $response
            ->assertUnprocessable()
            ->assertInvalid(['name']);

        $this->assertDatabaseMissing('provinces', ['code' => 'PR-02']);
    });

    test('updates a province when its code is unchanged', function () {
        $province = Province::create([
            'code' => 'PR-03',
            'name' => 'Original Province',
        ]);

        $response = $this->patchJson("/api/provinces/{$province->id}", [
            'code' => 'PR-03',
            'name' => 'Updated Province',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.code', 'PR-03')
            ->assertJsonPath('data.name', 'Updated Province');

        $this->assertDatabaseHas('provinces', [
            'id' => $province->id,
            'code' => 'PR-03',
            'name' => 'Updated Province',
        ]);
    });

    test('returns 404 when a province ID does not exist', function () {
        $response = $this->getJson('/api/provinces/999999');

        $response->assertNotFound();
    });

    test('soft deletes a province and returns 204', function () {
        $province = Province::create([
            'code' => 'PR-04',
            'name' => 'Province To Delete',
        ]);

        $response = $this->deleteJson("/api/provinces/{$province->id}");

        $response->assertNoContent();

        $this->assertSoftDeleted($province);
    });
});

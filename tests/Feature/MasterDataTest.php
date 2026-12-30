<?php

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Unit;
use App\Models\User;
use App\Models\Vendor;

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('redirects guests away from master data pages', function () {
    $this->get(route('master.vendors.index'))->assertRedirect(route('login'));
    $this->get(route('master.units.index'))->assertRedirect(route('login'));
    $this->get(route('master.departments.index'))->assertRedirect(route('login'));
});

it('creates a department and records activity', function () {
    $this->actingAs($this->user)
        ->post(route('master.departments.store'), ['name' => 'Finance'])
        ->assertRedirect(route('master.departments.index'))
        ->assertSessionHas('status');

    $department = Department::firstWhere('name', 'Finance');

    expect($department)->not->toBeNull()
        ->and($department->is_active)->toBeTrue();

    $this->assertDatabaseHas('activity_logs', [
        'user_id' => $this->user->id,
        'entity_type' => 'department',
        'entity_id' => $department->id,
        'action' => 'created',
    ]);
});

it('rejects duplicate department names after normalization', function () {
    Department::create(['name' => 'Accounting Department']);

    $this->actingAs($this->user)
        ->from(route('master.departments.create'))
        ->post(route('master.departments.store'), ['name' => '  accounting   DEPARTMENT '])
        ->assertRedirect(route('master.departments.create'))
        ->assertSessionHasErrors('name');

    expect(Department::count())->toBe(1);
});

it('allows a department to keep its own name when edited', function () {
    $department = Department::create(['name' => 'Operations Department']);

    $this->actingAs($this->user)
        ->put(route('master.departments.update', $department), [
            'name' => 'operations department',
            'is_active' => '1',
        ])
        ->assertRedirect(route('master.departments.index'))
        ->assertSessionHasNoErrors();

    expect($department->fresh()->name)->toBe('operations department');
});

it('creates a unit and rejects normalized duplicates', function () {
    $this->actingAs($this->user)
        ->post(route('master.units.store'), ['unit_name' => 'Paket'])
        ->assertRedirect(route('master.units.index'));

    $this->actingAs($this->user)
        ->from(route('master.units.create'))
        ->post(route('master.units.store'), ['unit_name' => 'PAKET '])
        ->assertSessionHasErrors('unit_name');

    expect(Unit::count())->toBe(1);
});

it('deactivates master data instead of deleting it', function () {
    $unit = Unit::create(['unit_name' => 'Orang']);

    $this->actingAs($this->user)
        ->put(route('master.units.update', $unit), [
            'unit_name' => 'Orang',
            'is_active' => '0',
        ])
        ->assertRedirect(route('master.units.index'));

    expect($unit->fresh()->is_active)->toBeFalse()
        ->and(Unit::count())->toBe(1);

    $this->assertDatabaseHas('activity_logs', [
        'entity_type' => 'unit',
        'entity_id' => $unit->id,
        'action' => 'deactivated',
    ]);
});

it('creates a vendor with optional fields', function () {
    $this->actingAs($this->user)
        ->post(route('master.vendors.store'), [
            'company_name' => 'Vendor Demo C',
            'company_address' => 'Alamat Demo C',
            'npwp' => 'DEMO-TAX-ID',
            'phone' => '000-0000001',
            'email' => 'contact@example.test',
        ])
        ->assertRedirect(route('master.vendors.index'));

    $vendor = Vendor::firstWhere('company_name', 'Vendor Demo C');

    expect($vendor)->not->toBeNull()
        ->and($vendor->is_active)->toBeTrue()
        ->and($vendor->npwp)->toBe('DEMO-TAX-ID');
});

it('requires vendor company name and address', function () {
    $this->actingAs($this->user)
        ->from(route('master.vendors.create'))
        ->post(route('master.vendors.store'), [
            'company_name' => '',
            'company_address' => '',
        ])
        ->assertSessionHasErrors(['company_name', 'company_address']);

    expect(Vendor::count())->toBe(0);
});

it('warns on a duplicate vendor name and saves only after confirmation', function () {
    Vendor::create([
        'company_name' => 'Vendor Demo D',
        'company_address' => 'Alamat Demo D',
    ]);

    $payload = [
        'company_name' => 'vendor  demo d',
        'company_address' => 'Alamat Demo D',
    ];

    $this->actingAs($this->user)
        ->from(route('master.vendors.create'))
        ->post(route('master.vendors.store'), $payload)
        ->assertRedirect(route('master.vendors.create'))
        ->assertSessionHas('duplicate_warning');

    expect(Vendor::count())->toBe(1);

    $this->actingAs($this->user)
        ->post(route('master.vendors.store'), [...$payload, 'confirm_duplicate' => '1'])
        ->assertRedirect(route('master.vendors.index'));

    expect(Vendor::count())->toBe(2);
});

it('does not warn when an edited vendor keeps its own name', function () {
    $vendor = Vendor::create([
        'company_name' => 'Vendor Demo E',
        'company_address' => 'Alamat Demo E',
    ]);

    $this->actingAs($this->user)
        ->put(route('master.vendors.update', $vendor), [
            'company_name' => 'Vendor Demo E',
            'company_address' => 'Alamat Demo E',
            'is_active' => '1',
        ])
        ->assertRedirect(route('master.vendors.index'))
        ->assertSessionHasNoErrors()
        ->assertSessionMissing('duplicate_warning');

    expect($vendor->fresh()->company_name)->toBe('Vendor Demo E');
});

it('filters vendor list by search and status', function () {
    Vendor::create(['company_name' => 'Vendor Demo F', 'company_address' => 'A', 'is_active' => true]);
    Vendor::create(['company_name' => 'Vendor Demo G', 'company_address' => 'B', 'is_active' => false]);

    $this->actingAs($this->user)
        ->get(route('master.vendors.index', ['status' => 'inactive']))
        ->assertOk()
        ->assertSee('Vendor Demo G')
        ->assertDontSee('Vendor Demo F');

    $this->actingAs($this->user)
        ->get(route('master.vendors.index', ['q' => 'Demo F']))
        ->assertOk()
        ->assertSee('Vendor Demo F')
        ->assertDontSee('Vendor Demo G');
});

it('writes an activity entry for vendor creation with actor and snapshot', function () {
    $this->actingAs($this->user)
        ->post(route('master.vendors.store'), [
            'company_name' => 'Vendor Demo H',
            'company_address' => 'Alamat Demo',
        ]);

    $log = ActivityLog::where('entity_type', 'vendor')->firstOrFail();

    expect($log->user_id)->toBe($this->user->id)
        ->and($log->action)->toBe('created')
        ->and($log->after_values['company_name'])->toBe('Vendor Demo H')
        ->and($log->created_at)->not->toBeNull();
});

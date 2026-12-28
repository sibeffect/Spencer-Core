<?php

use Sibeffect\SpencerCore\Facades\CompanySettings as CompanySettingsFacade;
use Sibeffect\SpencerCore\Settings\Models\CompanySetting;
use Sibeffect\SpencerCore\Settings\Services\CompanySettings;

beforeEach(function () {
    (include __DIR__.'/../../database/migrations/create_company_settings_table.php.stub')->up();
    (include __DIR__.'/../../database/migrations/add_legal_name_and_address_complement_to_company_settings_table.php.stub')->up();

    $this->settings = app(CompanySettings::class);
});

it('is registered as a singleton', function () {
    expect(app(CompanySettings::class))->toBe($this->settings);
});

it('retrieves company information', function () {
    CompanySetting::query()->create(['name' => 'Sibeffect', 'city' => 'Baie-Mahault']);

    expect($this->settings->get('name'))->toBe('Sibeffect')
        ->and($this->settings->get('city'))->toBe('Baie-Mahault')
        ->and($this->settings->all())
        ->toHaveKeys((new CompanySetting)->getFillable())
        ->toMatchArray(['name' => 'Sibeffect', 'city' => 'Baie-Mahault', 'email' => null])
        ->not->toHaveKeys(['id', 'created_at', 'updated_at']);
});

it('sets a single value without changing the others', function () {
    $this->settings->update(['name' => 'Sibeffect', 'city' => 'Baie-Mahault']);
    $this->settings->set('city', 'Pointe-à-Pitre');

    expect($this->settings->get('city'))->toBe('Pointe-à-Pitre')
        ->and($this->settings->get('name'))->toBe('Sibeffect');
});

it('updates several values', function () {
    $this->settings->update(['name' => 'Sibeffect', 'city' => 'Baie-Mahault']);

    $this->assertDatabaseHas('company_settings', ['name' => 'Sibeffect', 'city' => 'Baie-Mahault']);
});

it('stores the legal name and the address complement', function () {
    $this->settings->update(['legal_name' => 'Sibeffect SAS', 'address_complement' => 'Bâtiment B']);

    $this->assertDatabaseHas('company_settings', ['legal_name' => 'Sibeffect SAS', 'address_complement' => 'Bâtiment B']);
});

it('returns the default for null and unknown values', function () {
    $this->settings->set('name', 'Sibeffect');

    expect($this->settings->get('name', 'Default'))->toBe('Sibeffect')
        ->and($this->settings->get('city', 'Default'))->toBe('Default')
        ->and($this->settings->get('unknown', 'Default'))->toBe('Default')
        ->and($this->settings->get('unknown'))->toBeNull();
});

it('exposes the name, email and logo path', function () {
    $this->settings->update([
        'name' => 'Sibeffect',
        'email' => 'contact@example.com',
        'logo' => 'company/logo.png',
    ]);

    expect($this->settings->getName())->toBe('Sibeffect')
        ->and($this->settings->getEmail())->toBe('contact@example.com')
        ->and($this->settings->getLogo())->toBe('company/logo.png');
});

it('can be read without an existing configuration and does not create one', function () {
    expect($this->settings->getName())->toBeNull()
        ->and($this->settings->getEmail())->toBeNull()
        ->and($this->settings->getLogo())->toBeNull()
        ->and($this->settings->get('city', 'Default'))->toBe('Default')
        ->and(array_filter($this->settings->all()))->toBe([]);

    $this->assertDatabaseCount('company_settings', 0);
});

it('only ever uses one row', function () {
    $this->settings->set('name', 'First');
    $this->settings->set('name', 'Second');
    (new CompanySettings)->update(['email' => 'contact@example.com']);

    $this->assertDatabaseCount('company_settings', 1);
    expect($this->settings->getName())->toBe('Second');
});

it('reuses an existing row whatever its id', function () {
    CompanySetting::query()->forceCreate(['id' => 5, 'name' => 'Existing']);

    $this->settings->set('city', 'Baie-Mahault');

    $this->assertDatabaseCount('company_settings', 1);
    $this->assertDatabaseHas('company_settings', ['id' => 5, 'name' => 'Existing', 'city' => 'Baie-Mahault']);
});

it('rejects unknown keys without saving anything', function () {
    expect(fn () => $this->settings->update(['name' => 'Sibeffect', 'unknown' => 'value']))
        ->toThrow(InvalidArgumentException::class, 'unknown');

    $this->assertDatabaseCount('company_settings', 0);
});

it('works through the facade', function () {
    CompanySettingsFacade::update(['name' => 'Sibeffect', 'email' => 'contact@example.com', 'city' => 'Baie-Mahault']);

    expect(CompanySettingsFacade::getFacadeRoot())->toBe($this->settings)
        ->and(CompanySettingsFacade::getName())->toBe('Sibeffect')
        ->and(CompanySettingsFacade::getEmail())->toBe('contact@example.com')
        ->and(CompanySettingsFacade::get('city'))->toBe('Baie-Mahault');
});

<?php

namespace Sibeffect\SpencerCore\Settings\Services;

use InvalidArgumentException;
use Sibeffect\SpencerCore\Settings\Models\CompanySetting;

class CompanySettings
{
    /**
     * Every new configuration uses this primary key, so the database itself
     * rejects a second row if two requests initialize it at the same time.
     */
    private const int SETTINGS_ID = 1;

    /**
     * Returns the default when the value is null, unknown or not configured yet.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $this->update([$key => $value]);
    }

    /**
     * Always contains every key; values are null when nothing is configured.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        $settings = $this->find() ?? new CompanySetting;

        return $settings->only($settings->getFillable());
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws InvalidArgumentException when a key is not a company setting
     */
    public function update(array $data): void
    {
        if ($data === []) {
            return;
        }

        $unknownKeys = array_diff(array_keys($data), (new CompanySetting)->getFillable());

        if ($unknownKeys !== []) {
            throw new InvalidArgumentException('Unknown company settings: '.implode(', ', $unknownKeys).'.');
        }

        $this->findOrCreate()->fill($data)->save();
    }

    public function getName(): ?string
    {
        return $this->get('name');
    }

    public function getEmail(): ?string
    {
        return $this->get('email');
    }

    /**
     * Path of the logo relative to a filesystem disk, usable with Storage::url().
     */
    public function getLogo(): ?string
    {
        return $this->get('logo');
    }

    private function find(): ?CompanySetting
    {
        return CompanySetting::query()->oldest('id')->first();
    }

    private function findOrCreate(): CompanySetting
    {
        return $this->find() ?? CompanySetting::unguarded(
            fn (): CompanySetting => CompanySetting::query()->createOrFirst(['id' => self::SETTINGS_ID])
        );
    }
}

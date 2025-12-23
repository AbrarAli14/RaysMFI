<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\CityNotFoundException;

final class CityService
{
    
    private static array $cities = [
        1 => ['name' => 'AddisAbaba', 'country' => 'Ethiopia', 'population' => 4397073],
        2 => ['name' => 'Cairo', 'country' => 'Egypt', 'population' => 10230350],
    ];

    private static int $nextId = 3;

   
    public function all(): array
    {
        return array_map(
            static fn (int $id, array $city): array => [
                'id' => $id,
                'name' => $city['name'],
                'country' => $city['country'],
                'population' => $city['population'],
            ],
            array_keys(self::$cities),
            self::$cities
        );
    }

   
    public function create(array $payload): array
    {
        $id = self::$nextId++;
        self::$cities[$id] = $payload;

        return $this->withId($id);
    }

    public function find(int $cityId): array
    {
        if (! isset(self::$cities[$cityId])) {
            throw new CityNotFoundException($cityId);
        }

        return $this->withId($cityId);
    }

   
    public function update(int $cityId, array $payload): array
    {
        if (! isset(self::$cities[$cityId])) {
            throw new CityNotFoundException($cityId);
        }

        self::$cities[$cityId] = $payload;

        return $this->withId($cityId);
    }

    public function delete(int $cityId): void
    {
        if (! isset(self::$cities[$cityId])) {
            throw new CityNotFoundException($cityId);
        }

        unset(self::$cities[$cityId]);
    }

    private function withId(int $cityId): array
    {
        $city = self::$cities[$cityId];

        return [
            'id' => $cityId,
            'name' => $city['name'],
            'country' => $city['country'],
            'population' => $city['population'],
        ];
    }
}

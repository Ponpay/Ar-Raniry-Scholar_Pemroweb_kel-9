<?php

namespace Database\Factories;

use App\Models\Beasiswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class BeasiswaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama'          => 'Beasiswa ' . $this->faker->unique()->words(2, true),
            'penyelenggara' => $this->faker->company(),
            'deskripsi'     => 'Deskripsi beasiswa untuk keperluan pengujian.',
            'jenis'         => $this->faker->randomElement([Beasiswa::INTERNAL, Beasiswa::EKSTERNAL]),
            'semester_min'  => null,
            'semester_max'  => null,
            'ipk_min'       => null,
            'prodi'         => null, // null = semua prodi
            'kuota'         => 10,
            'tenggat'       => now()->addDays(30)->toDateString(),
            'sumber_url'    => null,
            'status'        => Beasiswa::TERBIT,
        ];
    }

    public function draf(): static
    {
        return $this->state(fn () => ['status' => Beasiswa::DRAFT]);
    }

    public function untukProdi(string ...$prodi): static
    {
        return $this->state(fn () => ['prodi' => implode(',', $prodi)]);
    }

    public function syarat(?int $semMin, ?int $semMax, ?float $ipkMin): static
    {
        return $this->state(fn () => [
            'semester_min' => $semMin,
            'semester_max' => $semMax,
            'ipk_min'      => $ipkMin,
        ]);
    }
}

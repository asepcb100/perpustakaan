<?php

namespace Database\Factories;

use App\Enums\MemberKind;
use App\Models\Member;
use App\Models\MemberType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'member_type_id' => MemberType::factory(),
            'member_no' => 'AG-' . fake()->unique()->numerify('######'),
            'name' => fake()->name(),
            'kind' => MemberKind::Siswa,
            'nis_nip' => fake()->unique()->numerify('##########'),
            'class_name' => fake()->randomElement(['VII-A', 'VII-B', 'VIII-A', 'IX-A']),
            'gender' => fake()->randomElement(['L', 'P']),
            'phone' => fake()->optional()->phoneNumber(),
            'email' => fake()->optional()->safeEmail(),
            'address' => fake()->optional()->address(),
            'rfid_uid' => strtoupper(Str::random(10)),
            'barcode' => 'MBR-' . fake()->unique()->numerify('######'),
            'qr_token' => Str::random(32),
            'membership_expires_at' => now()->addYear(),
            'is_active' => true,
            'is_group' => false,
            'contact_person' => null,
            'photo_path' => null,
            'notes' => null,
        ];
    }
}

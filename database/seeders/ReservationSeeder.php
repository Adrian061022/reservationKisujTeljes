<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reservation;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Reservation::create([
            "name" => "John Doe",
            "email" => "asdasdasd",
            "reservation_Time" => "2023-12-01 19:00:00",
            "guests" => 4,
            "note" => "Window seat, please."
        ]);
        Reservation::factory()->count(10)->create();
    }
}

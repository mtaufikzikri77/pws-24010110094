<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kabKupang = City::where('code', '53.01')->firstOrFail();
        District::create(['city_id' => $kabKupang->id, 'code' => '53.01.04', 'name' => 'Semau']);
        District::create(['city_id' => $kabKupang->id, 'code' => '53.01.05', 'name' => 'Kupang Barat']);

        $tts = City::where('code', '53.02')->firstOrFail();
        District::create(['city_id' => $tts->id, 'code' => '53.02.01', 'name' => 'Kota Soe']);
        District::create(['city_id' => $tts->id, 'code' => '53.02.02', 'name' => 'Mollo Selatan']);

        $mabar = City::where('code', '53.15')->firstOrFail();
        District::create(['city_id' => $mabar->id, 'code' => '53.15.03', 'name' => 'Sano Nggoang']);
        District::create(['city_id' => $mabar->id, 'code' => '53.15.05', 'name' => 'Komodo']);

        $kotaKupang = City::where('code', '53.71')->firstOrFail();
        District::create(['city_id' => $kotaKupang->id, 'code' => '53.71.01', 'name' => 'Alak']);
        District::create(['city_id' => $kotaKupang->id, 'code' => '53.71.02', 'name' => 'Maulafa']);
    }
}

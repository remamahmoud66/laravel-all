<?php

namespace Database\Seeders;

use App\Models\Catigore;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CatigoreSeeder extends Seeder
{
    public function run(): void
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480">'
            . '<rect width="100%" height="100%" fill="#eeeeee"/>'
            . '<text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" '
            . 'font-size="28" fill="#555">Sample image</text></svg>';

        Storage::disk('public')->put('catigores/default.svg', $svg);

        Catigore::factory()->count(5)->create();
    }
}
<?php

namespace Database\Seeders;

use App\Models\Biodata;
use Illuminate\Database\Seeder;

class BiodataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Biodata::create([
            'first_name' => 'Renz Giancarlo',
            'middle_name' => 'Florendo',
            'last_name' => 'Florendo',
            'program' => 'BSIT Student',
            'phone' => '09604522415',
            'email' => 'gianflorendooooo@gmail.com',
            'address' => 'Labit Proper Urdaneta City',
            'date_of_birth' => '2003-11-09',
            'gender' => 'Male',
            'nationality' => 'Filipino',
            'about' => 'Passionate BSIT student with skills in Flutter, Java, and HTML. Dedicated to learning and implementing modern web and mobile technologies.',
        ]);
    }
}

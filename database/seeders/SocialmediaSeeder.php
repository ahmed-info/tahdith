<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SocialMedia;
use Illuminate\Support\Facades\DB;
class SocialmediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //add social media seeding logic here
        \DB::table('socialmedia')->insert([
            [
                'facebook' => 'https://www.facebook.com/yourpage',
            ],
            [
                'instagram' => 'https://www.instagram.com/yourprofile',
            ],
            [
                'phone' => '07123456789',
            ]
        ]);
    }
}

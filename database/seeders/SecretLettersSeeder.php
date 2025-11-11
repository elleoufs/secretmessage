<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SecretLetter;
use Carbon\Carbon;

class SecretLettersSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data
        SecretLetter::truncate();

        SecretLetter::create([
            'title' => 'Our First Meeting',
            'message' => "Anjay,

Apakah perasaan anda, rate my technique (10 outta 10 kan) 💕",
            'date' => Carbon::create(2025, 9, 11),
            'image' => 'first_meeting.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        SecretLetter::create([
            'title' => 'Second Letter - For Your Eyes Only',
            'message' = "haiyoooo nungguin apa kamuuuuu? 

move on jummm

To the next oneeeeee,
The third 🌸";,
            'date' => Carbon::create(2025, 10, 15),
            'password' => 'oyen', // Password is back!
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        SecretLetter::create([
            'title' => 'Greetings!',
            'message' => "Hallo disana,

Apakah anda sedang membaca? yang pastinya, read it in order!

Click message tengah pls, it uses password 🦋",
            'date' => Carbon::create(2025, 11, 4),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        echo "Secret letters created with password protection! 🔒\n";
    }
}
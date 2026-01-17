<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;

class NotificationSeeder extends Seeder
{
    public function run()
    {
        // Ambil user pertama (atau loop semua user)
        $user = User::first();
        if(!$user) return;

        // Buat 10 dummy notifikasi
        for($i=1; $i<=10; $i++) {
            $user->notifications()->create([
                'id' => Str::uuid(),
                'type' => 'App\Notifications\DummyNotification',
                'notifiable_type' => User::class,
                'notifiable_id' => $user->id,
                'data' => [
                    'message' => "This is dummy notification #$i",
                    'url' => '#'
                ],
                'read_at' => null,
            ]);
        }
    }
}

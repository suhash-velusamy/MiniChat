<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Message;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create two basic users for testing
        $user1 = User::create([
            'name' => 'User 1',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        $user2 = User::create([
            'name' => 'User 2',
            'email' => 'test2@example.com',
            'password' => Hash::make('password'),
        ]);
        
        // 2. Add some more test users just for the list view
        User::create([
            'name' => 'Alice Johnson',
            'email' => 'alice@example.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Bob Smith',
            'email' => 'bob@example.com',
            'password' => Hash::make('password'),
        ]);

        // 3. Create some dummy message history between User 1 and User 2
        Message::create([
            'sender_id' => $user1->id,
            'receiver_id' => $user2->id,
            'message' => 'Hey, are you there?',
            'created_at' => now()->subMinutes(10)
        ]);
        
        Message::create([
            'sender_id' => $user2->id,
            'receiver_id' => $user1->id,
            'message' => 'Yes, how can I help you?',
            'created_at' => now()->subMinutes(8)
        ]);
        
        Message::create([
            'sender_id' => $user1->id,
            'receiver_id' => $user2->id,
            'message' => 'Just testing the new WhatsApp clone we built!',
            'created_at' => now()->subMinutes(2)
        ]);
    }
}

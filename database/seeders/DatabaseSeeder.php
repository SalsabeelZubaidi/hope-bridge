<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create an Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        
        // Create a Donor
        User::factory()->create([
            'name' => 'John Donor',
            'email' => 'donor@example.com',
            'password' => bcrypt('password'),
            'role' => 'donor',
        ]);
        
        // Create a Requester
        $requester = User::factory()->create([
            'name' => 'Jane Requester',
            'email' => 'requester@example.com',
            'password' => bcrypt('password'),
            'role' => 'requester',
        ]);

        $requester2 = User::factory()->create([
            'name' => 'Fatima A.',
            'email' => 'fatima@example.com',
            'password' => bcrypt('password'),
            'role' => 'requester',
        ]);

        $case1 = \App\Models\HelpRequest::create([
            'user_id' => $requester->id,
            'title' => 'Family of 5 needs winter clothes & emergency food aid',
            'description' => 'Single mother with 4 children facing harsh winter without adequate clothing or food.',
            'category' => 'clothes',
            'urgency' => 'high',
            'status' => 'approved',
            'location' => 'Amman',
            'family_size' => 5,
            'monetary_goal' => 1200,
            'monetary_collected' => 840,
        ]);

        $case2 = \App\Models\HelpRequest::create([
            'user_id' => $requester2->id,
            'title' => 'Elderly couple needs medical aid',
            'description' => 'Retired couple with no income struggling to afford medications and daily necessities.',
            'category' => 'money',
            'urgency' => 'medium',
            'status' => 'approved',
            'location' => 'Zarqa',
            'family_size' => 2,
            'monetary_goal' => 600,
            'monetary_collected' => 270,
        ]);

        \App\Models\HelpRequest::create([
            'user_id' => $requester->id,
            'title' => 'Widow with 3 kids needs school supplies',
            'description' => 'Recently widowed mother needs clothing and school items for her children.',
            'category' => 'clothes',
            'urgency' => 'high',
            'status' => 'approved',
            'location' => 'Irbid',
            'family_size' => 4,
            'monetary_goal' => 0,
            'monetary_collected' => 0,
        ]);

        \App\Models\HelpRequest::create([
            'user_id' => $requester2->id,
            'title' => 'Large family of 8 displaced from home',
            'description' => 'Family lost housing and needs both financial aid and clothing for children.',
            'category' => 'money',
            'urgency' => 'medium',
            'status' => 'approved',
            'location' => 'Aqaba',
            'family_size' => 8,
            'monetary_goal' => 2000,
            'monetary_collected' => 380,
        ]);
        
        \App\Models\HelpRequest::create([
            'user_id' => $requester->id,
            'title' => 'Single father raising 3 children alone',
            'description' => 'Father working two jobs still unable to cover rent and school expenses.',
            'category' => 'money',
            'urgency' => 'high',
            'status' => 'approved',
            'location' => 'Amman',
            'family_size' => 4,
            'monetary_goal' => 900,
            'monetary_collected' => 520,
        ]);

        \App\Models\HelpRequest::create([
            'user_id' => $requester2->id,
            'title' => 'Young couple with newborn needs clothing',
            'description' => 'New parents unable to afford baby and family clothing for the upcoming season.',
            'category' => 'clothes',
            'urgency' => 'low',
            'status' => 'approved',
            'location' => 'Salt',
            'family_size' => 3,
            'monetary_goal' => 0,
            'monetary_collected' => 0,
        ]);

        // Find the donor
        $donorUser = User::where('email', 'donor@example.com')->first();
        
        // Add a money donation
        \App\Models\Donation::create([
            'donor_id' => $donorUser->id,
            'help_request_id' => $case2->id,
            'type' => 'money',
            'amount' => 150,
            'status' => 'completed'
        ]);

        // Add an in-kind donation
        $inkind = \App\Models\Donation::create([
            'donor_id' => $donorUser->id,
            'help_request_id' => $case1->id,
            'type' => 'in-kind',
            'amount' => null,
            'status' => 'pending'
        ]);
        
        \App\Models\InKindDonation::create([
            'donation_id' => $inkind->id,
            'description' => '3 Children\'s winter coats, 2 blankets',
            'condition' => 'Good'
        ]);
    }
}

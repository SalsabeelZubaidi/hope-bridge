<?php
use App\Models\User;
use App\Models\Feedback;

$u1 = User::firstOrCreate(['email' => 'ahmad@test.com'], ['name' => 'Ahmad K.', 'password' => bcrypt('password'), 'role' => 'donor', 'phone' => '111']);
$u2 = User::firstOrCreate(['email' => 'sara@test.com'], ['name' => 'Sara M.', 'password' => bcrypt('password'), 'role' => 'requester', 'phone' => '222']);
$u3 = User::firstOrCreate(['email' => 'omar@test.com'], ['name' => 'Omar T.', 'password' => bcrypt('password'), 'role' => 'admin', 'phone' => '333']);

Feedback::truncate();

$u1->feedbacks()->create([
    'message' => 'I donated knowing every penny would reach a real family. The tracking dashboard gave me full confidence in how my contribution was used.',
    'role_description' => 'Monthly Donor'
]);

$u2->feedbacks()->create([
    'message' => 'Before HopeBridge my children had no winter coats. Within two weeks of my case being approved, we received everything we needed.',
    'role_description' => 'Beneficiary, Family of 4'
]);

$u3->feedbacks()->create([
    'message' => 'As a field agent I visit every family myself. The system makes my verification process easy and the platform ensures nothing falls through the cracks.',
    'role_description' => 'Field Agent'
]);
echo "Feedbacks seeded smoothly.";

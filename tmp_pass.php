<?php
use App\Models\User;
use Illuminate\Support\Facades\Hash;
User::whereIn('email', ['ahmad@test.com', 'sara@test.com', 'omar@test.com'])->update(['password' => Hash::make('password')]);
echo "Passwords fixed.";

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('help_request_id')->constrained('help_requests')->onDelete('cascade');
            $table->string('type'); // money, in-kind
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('status')->default('pending'); // pending, scheduled, collected, delivered, completed
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('donations');
    }
};

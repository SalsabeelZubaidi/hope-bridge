<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->constrained()->onDelete('cascade');
            $table->date('pickup_date')->nullable();
            $table->string('status')->default('pending'); // pending, scheduled, collected, delivered
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('deliveries');
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('in_kind_donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->constrained()->onDelete('cascade');
            $table->text('description');
            $table->string('image')->nullable();
            $table->string('condition')->nullable(); // new, like new, good
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('in_kind_donations');
    }
};

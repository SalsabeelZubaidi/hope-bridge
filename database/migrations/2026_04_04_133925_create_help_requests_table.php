<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('help_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('category');
            $table->string('urgency'); // low, medium, high
            $table->string('status')->default('pending'); // pending, approved, rejected, completed
            $table->string('location')->nullable();
            $table->integer('family_size')->nullable();
            $table->decimal('monetary_goal', 10, 2)->nullable();
            $table->decimal('monetary_collected', 10, 2)->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('help_requests');
    }
};

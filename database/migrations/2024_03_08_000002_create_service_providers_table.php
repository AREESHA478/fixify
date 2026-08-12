<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_providers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->string('phone', 20);
            $table->string('cnic', 20)->unique();
            $table->text('bio')->nullable();
            $table->string('city', 100);
            $table->string('area', 100);
            $table->enum('status', ['pending', 'approved', 'suspended'])->default('pending');
            $table->decimal('avg_rating', 3, 2)->default(0.00);
            $table->timestamps();

            $table->index(['city', 'area']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_providers');
    }
};

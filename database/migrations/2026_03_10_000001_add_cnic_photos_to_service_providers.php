<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_providers', function (Blueprint $table) {
            $table->string('cnic_front')->nullable()->after('cnic');
            $table->string('cnic_back')->nullable()->after('cnic_front');
            $table->string('experience', 50)->nullable()->change(); // Already exists but let's be safe
            $table->string('price_range', 100)->nullable()->change(); // Already exists
        });
    }

    public function down(): void
    {
        Schema::table('service_providers', function (Blueprint $table) {
            $table->dropColumn(['cnic_front', 'cnic_back']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'category')) {
                $table->enum('category', ['top_up', 'booking_payment', 'payment_received', 'withdrawal'])->nullable()->after('type');
            }
            if (!Schema::hasColumn('transactions', 'reference_id')) {
                $table->string('reference_id', 100)->nullable()->after('status');
            }
            if (!Schema::hasColumn('transactions', 'screenshot')) {
                $table->string('screenshot')->nullable()->after('reference_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'category')) {
                $table->dropColumn('category');
            }
        });
    }
};

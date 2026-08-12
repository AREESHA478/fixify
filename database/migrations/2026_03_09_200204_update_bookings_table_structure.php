<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Rename customer_id to user_id if it exists
            if (Schema::hasColumn('bookings', 'customer_id')) {
                $table->renameColumn('customer_id', 'user_id');
            }
            
            // Rename booking_at to booking_date
            if (Schema::hasColumn('bookings', 'booking_at')) {
                $table->renameColumn('booking_at', 'booking_date');
            }

            // Add provider_id if it doesn't exist
            if (!Schema::hasColumn('bookings', 'provider_id')) {
                $table->foreignId('provider_id')->after('service_id')->constrained('users')->onDelete('cascade');
            }

            // Rename notes to message or add message
            if (Schema::hasColumn('bookings', 'notes')) {
                $table->renameColumn('notes', 'message');
            } elseif (!Schema::hasColumn('bookings', 'message')) {
                $table->text('message')->nullable()->after('status');
            }

            // Remove address and total_price if they are not needed by user request
            // (Keeping them for now as they might be useful, but the user didn't mention them)
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->renameColumn('user_id', 'customer_id');
            $table->renameColumn('booking_date', 'booking_at');
            $table->dropForeign(['provider_id']);
            $table->dropColumn('provider_id');
            $table->renameColumn('message', 'notes');
        });
    }
};

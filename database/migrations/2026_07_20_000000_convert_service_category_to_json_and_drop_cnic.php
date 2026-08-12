<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Convert service_category to JSON so providers can have multiple categories
        // First add a temporary column
        Schema::table('service_providers', function (Blueprint $table) {
            $table->json('service_categories')->nullable()->after('service_category');
        });

        // Migrate existing single values to JSON arrays
        DB::statement("UPDATE service_providers SET service_categories = JSON_ARRAY(service_category) WHERE service_category IS NOT NULL");
        DB::statement("UPDATE service_providers SET service_categories = JSON_ARRAY() WHERE service_category IS NULL");

        // Drop the old column
        Schema::table('service_providers', function (Blueprint $table) {
            $table->dropColumn('service_category');
        });

        // Rename new column to service_category for backward compatibility
        Schema::table('service_providers', function (Blueprint $table) {
            $table->renameColumn('service_categories', 'service_category');
        });

        // Also drop CNIC columns (no longer required)
        Schema::table('service_providers', function (Blueprint $table) {
            $table->dropColumn(['cnic', 'cnic_front', 'cnic_back']);
        });
    }

    public function down(): void
    {
        Schema::table('service_providers', function (Blueprint $table) {
            $table->string('cnic', 20)->unique()->nullable();
            $table->string('cnic_front')->nullable();
            $table->string('cnic_back')->nullable();
            $table->string('service_category_old')->nullable();
        });

        // Best-effort: extract first element back to a string column
        DB::statement("UPDATE service_providers SET service_category_old = JSON_UNQUOTE(JSON_EXTRACT(service_category, '$[0]'))");

        Schema::table('service_providers', function (Blueprint $table) {
            $table->dropColumn('service_category');
        });

        Schema::table('service_providers', function (Blueprint $table) {
            $table->renameColumn('service_category_old', 'service_category');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_product', function (Blueprint $table) {
            $table->boolean('is_primary')->default(false)->after('sort_order');
        });

        // Ensure only one primary collection per product at the DB level
        DB::statement('CREATE UNIQUE INDEX collection_product_primary_unique ON collection_product (product_id) WHERE is_primary = true');
    }

    public function down(): void
    {
        Schema::table('collection_product', function (Blueprint $table) {
            $table->dropColumn('is_primary');
        });
    }
};

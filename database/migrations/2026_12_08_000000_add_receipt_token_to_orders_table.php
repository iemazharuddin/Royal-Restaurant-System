<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('orders', 'receipt_token')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->string('receipt_token', 64)->nullable()->unique()->after('order_number');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('orders', 'receipt_token')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['receipt_token']);
            $table->dropColumn('receipt_token');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index('unique_code');
            $table->index('no_serial_controller');
            $table->index('no_serial_motor');
        });

        Schema::table('product_customers', function (Blueprint $table) {
            $table->index('unique_code');
            $table->index('no_serial_controller');
            $table->index('no_serial_motor');
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['unique_code']);
            $table->dropIndex(['no_serial_controller']);
            $table->dropIndex(['no_serial_motor']);
        });

        Schema::table('product_customers', function (Blueprint $table) {
            $table->dropIndex(['unique_code']);
            $table->dropIndex(['no_serial_controller']);
            $table->dropIndex(['no_serial_motor']);
            $table->dropIndex(['email']);
        });
    }
};

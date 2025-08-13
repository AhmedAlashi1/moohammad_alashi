<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('glasses_prescriptions', function (Blueprint $table) {
            $table->decimal('frame_purchase_price', 10, 2)->nullable();
            $table->decimal('total_purchase_cost', 10, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('glasses_prescriptions', function (Blueprint $table) {
            //
        });
    }
};

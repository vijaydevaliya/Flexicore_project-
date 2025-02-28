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
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('refund_status', ['Pending', 'Processed', 'Failed'])->default('Pending');
            $table->decimal('refund_amount', 8, 2)->nullable();
            $table->timestamp('refund_processed_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('refund_status');
        $table->dropColumn('refund_amount');
        $table->dropColumn('refund_processed_at');
        });
    }
};

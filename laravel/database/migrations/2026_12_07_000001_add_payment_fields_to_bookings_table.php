<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('payment_status', 30)->default('pending')->after('status');
            $table->string('payment_proof')->nullable()->after('payment_status');
            $table->string('payment_method', 30)->default('bank_transfer')->after('payment_proof');
            $table->timestamp('paid_at')->nullable()->after('payment_method');
            $table->foreignId('confirmed_by')->nullable()->after('paid_at')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('confirmed_at')->nullable()->after('confirmed_by');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('confirmed_by');
            $table->dropColumn(['payment_status', 'payment_proof', 'payment_method', 'paid_at', 'confirmed_at']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reserve_id')
                ->constrained('reserves')
                ->cascadeOnDelete();

            $table->string('invoice_number')->unique();

            $table->enum('method', ['qris', 'transfer', 'cash'])->default('qris');

            $table->decimal('amount', 12, 2)->default(0);

            $table->enum('status', [
                'waiting',
                'uploaded',
                'approved',
                'rejected',
                'expired'
            ])->default('waiting');

            $table->string('proof_image')->nullable();

            $table->text('admin_note')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamp('expired_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
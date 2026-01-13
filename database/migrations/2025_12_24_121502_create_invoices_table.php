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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('serie_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('entity_id')->nullable()->constrained()->onDelete('set null');
            $table->string('type');
            $table->integer('number');
            $table->string('serie')->nullable();
            $table->date('date');
            $table->string('currency');
            $table->decimal('subtotal', 15, 4);
            $table->decimal('discount', 15, 4)->default(0);
            $table->decimal('base', 15, 4);
            $table->decimal('taxes', 15, 4)->default(0);
            $table->decimal('total', 15, 4);
            $table->decimal('exchange_rate', 15, 4)->nullable();
            $table->string('status');
            $table->text('notes')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->foreignId('canceled_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('cancellation_reason')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

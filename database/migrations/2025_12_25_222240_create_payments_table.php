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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type');
            $table->integer('number');
            $table->string('serie')->nullable();
            $table->string('status');
            $table->string('original_currency');
            $table->decimal('original_amount', 15, 4);
            $table->string('currency');
            $table->decimal('amount', 15, 4);
            $table->decimal('balance', 15, 4)->default(0);
            $table->string('method');
            $table->foreignId('bank_account_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('reference')->nullable();
            $table->date('date');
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
        Schema::dropIfExists('payments');
    }
};

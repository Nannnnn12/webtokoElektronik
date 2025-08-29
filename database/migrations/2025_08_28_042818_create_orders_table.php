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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama');
            $table->string('email');
            $table->string('nomor_telepon');
            $table->text('alamat');
            $table->text('notes');
            $table->decimal('total', 12, 2);
            $table->string('payment_method')->nullable(); // transfer, cod, e-wallet
            $table->string('status')->default('pending');
            $table->softDeletes(); // pending, paid, shipped, completed, cancelled
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

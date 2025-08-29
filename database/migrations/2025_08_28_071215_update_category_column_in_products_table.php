<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // hapus kolom lama
            if (Schema::hasColumn('products', 'category')) {
                $table->dropColumn('category');
            }

            // tambahkan kolom baru
            $table->foreignId('category_id')
                ->after('id')
                ->constrained('categories')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // rollback: hapus foreign key
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');

            // tambahkan kembali kolom lama
            $table->string('category')->nullable();
        });
    }
};

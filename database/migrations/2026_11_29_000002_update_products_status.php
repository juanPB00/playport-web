<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // status lama 'published' menjadi 'rilis'; status baru: rilis | segera
        DB::table('products')->where('status', 'published')->update(['status' => 'rilis']);

        Schema::table('products', function (Blueprint $table) {
            $table->text('description')->nullable()->change();
            $table->string('status', 10)->default('rilis')->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('status')->default('published')->change();
        });
    }
};

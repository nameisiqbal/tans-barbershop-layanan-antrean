<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->string('oleh', 100)->default('sistem')->after('sumber');
            $table->string('sub_pelaku', 100)->nullable()->after('oleh');
            $table->string('klien', 100)->default('tidak-diketahui')->after('sub_pelaku');
        });
    }

    public function down(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->dropColumn(['oleh', 'sub_pelaku', 'klien']);
        });
    }
};

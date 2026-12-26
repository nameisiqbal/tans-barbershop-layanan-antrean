<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            if (! Schema::hasColumn('reservasi', 'status')) {
                $table->string('status', 20)->default('DITAHAN')->after('sumber');
            }
            if (! Schema::hasColumn('reservasi', 'no_struk')) {
                $table->string('no_struk', 30)->nullable()->unique()->after('status');
            }
            if (! Schema::hasColumn('reservasi', 'metode_pembayaran')) {
                $table->string('metode_pembayaran', 20)->nullable()->after('no_struk');
            }
            if (! Schema::hasColumn('reservasi', 'dibayar_pada')) {
                $table->timestamp('dibayar_pada')->nullable()->after('metode_pembayaran');
            }
            if (! Schema::hasColumn('reservasi', 'diselesaikan_oleh')) {
                $table->string('diselesaikan_oleh', 100)->nullable()->after('dibayar_pada');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('reservasi', 'status') ? 'status' : null,
                Schema::hasColumn('reservasi', 'no_struk') ? 'no_struk' : null,
                Schema::hasColumn('reservasi', 'metode_pembayaran') ? 'metode_pembayaran' : null,
                Schema::hasColumn('reservasi', 'dibayar_pada') ? 'dibayar_pada' : null,
                Schema::hasColumn('reservasi', 'diselesaikan_oleh') ? 'diselesaikan_oleh' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};

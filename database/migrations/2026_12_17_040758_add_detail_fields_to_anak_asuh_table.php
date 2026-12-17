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
        Schema::table('anak_asuh', function (Blueprint $table) {
            if (! Schema::hasColumn('anak_asuh', 'alamat')) {
                $table->text('alamat')->nullable()->after('tanggal_lahir');
            }
            if (! Schema::hasColumn('anak_asuh', 'nama_ayah')) {
                $table->string('nama_ayah', 255)->nullable()->after('alamat');
            }
            if (! Schema::hasColumn('anak_asuh', 'nama_ibu')) {
                $table->string('nama_ibu', 255)->nullable()->after('nama_ayah');
            }
            if (! Schema::hasColumn('anak_asuh', 'status_anak')) {
                $table->string('status_anak', 20)->nullable()->after('nama_ibu')->index('anak_asuh_status_anak_index');
            }
            if (! Schema::hasColumn('anak_asuh', 'tahun_keluar')) {
                $table->unsignedSmallInteger('tahun_keluar')->nullable()->after('tanggal_masuk');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('anak_asuh', function (Blueprint $table) {
            if (Schema::hasColumn('anak_asuh', 'status_anak')) {
                $table->dropIndex('anak_asuh_status_anak_index');
            }

            $columns = array_values(array_filter([
                Schema::hasColumn('anak_asuh', 'alamat') ? 'alamat' : null,
                Schema::hasColumn('anak_asuh', 'nama_ayah') ? 'nama_ayah' : null,
                Schema::hasColumn('anak_asuh', 'nama_ibu') ? 'nama_ibu' : null,
                Schema::hasColumn('anak_asuh', 'status_anak') ? 'status_anak' : null,
                Schema::hasColumn('anak_asuh', 'tahun_keluar') ? 'tahun_keluar' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};

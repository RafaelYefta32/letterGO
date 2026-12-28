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
        if (! Schema::hasTable('role_user')) {
            Schema::create('role_user', function (Blueprint $table) {
                $table->unsignedBigInteger('id')->primary();
                $table->string('nama', 45);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('jurusan')) {
            Schema::create('jurusan', function (Blueprint $table) {
                $table->string('kode', 10)->primary();
                $table->string('nama', 100)->unique();
            });
        }

        if (! Schema::hasTable('user')) {
            Schema::create('user', function (Blueprint $table) {
                $table->string('nik', 20)->primary();
                $table->string('nama', 100);
                $table->string('email', 100)->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('alamat', 255)->nullable();
                $table->string('periode', 20)->nullable();
                $table->string('status', 20)->default('Aktif');
                $table->string('image', 255)->default('defaultpp.jpg');
                $table->unsignedBigInteger('id_role');
                $table->string('id_jurusan', 10)->nullable();
                $table->rememberToken();
                $table->timestamps();

                $table->foreign('id_role')->references('id')->on('role_user');
                $table->foreign('id_jurusan')->references('kode')->on('jurusan');
            });
        }

        if (! Schema::hasTable('mata_kuliah')) {
            Schema::create('mata_kuliah', function (Blueprint $table) {
                $table->string('kode', 20)->primary();
                $table->string('nama', 100)->unique();
                $table->integer('sks');
                $table->string('id_jurusan', 10);

                $table->foreign('id_jurusan')->references('kode')->on('jurusan');
            });
        }

        if (! Schema::hasTable('pengajuan_surat')) {
            Schema::create('pengajuan_surat', function (Blueprint $table) {
                $table->id();
                $table->string('nrp', 20);
                $table->string('mo_nik', 20)->nullable();
                $table->string('kaprodi_nik', 20)->nullable();
                $table->string('jenis_surat', 50);
                $table->string('status', 30);
                $table->timestamp('tanggal_pengajuan')->nullable();
                $table->timestamp('tanggal_persetujuan')->nullable();
                $table->string('file_surat', 255)->nullable();
                $table->timestamp('tanggal_upload')->nullable();

                $table->foreign('nrp')->references('nik')->on('user');
                $table->foreign('mo_nik')->references('nik')->on('user');
                $table->foreign('kaprodi_nik')->references('nik')->on('user');
            });
        }

        if (! Schema::hasTable('surat_mahasiswa_aktif')) {
            Schema::create('surat_mahasiswa_aktif', function (Blueprint $table) {
                $table->id();
                $table->string('nama_lengkap', 100);
                $table->string('nrp', 20);
                $table->string('periode', 20);
                $table->string('alamat', 255);
                $table->string('keperluan_pengajuan', 255);
                $table->unsignedBigInteger('id_pengajuan');

                $table->foreign('id_pengajuan')
                    ->references('id')
                    ->on('pengajuan_surat')
                    ->onDelete('cascade');
            });
        }

        if (! Schema::hasTable('surat_keterangan_lulus')) {
            Schema::create('surat_keterangan_lulus', function (Blueprint $table) {
                $table->id();
                $table->string('nama_lengkap', 100);
                $table->string('nrp', 20);
                $table->date('tanggal_lulus');
                $table->unsignedBigInteger('id_pengajuan');

                $table->foreign('id_pengajuan')
                    ->references('id')
                    ->on('pengajuan_surat')
                    ->onDelete('cascade');
            });
        }

        if (! Schema::hasTable('surat_tugas_mk')) {
            Schema::create('surat_tugas_mk', function (Blueprint $table) {
                $table->id();
                $table->string('tujuan_instansi', 255);
                $table->string('periode', 20);
                $table->text('data_mahasiswa');
                $table->string('tujuan', 255);
                $table->string('topik', 255);
                $table->unsignedBigInteger('id_pengajuan');
                $table->string('kode_mk', 20);

                $table->foreign('id_pengajuan')
                    ->references('id')
                    ->on('pengajuan_surat')
                    ->onDelete('cascade');
                $table->foreign('kode_mk')
                    ->references('kode')
                    ->on('mata_kuliah');
            });
        }

        if (! Schema::hasTable('laporan_hasil_studi')) {
            Schema::create('laporan_hasil_studi', function (Blueprint $table) {
                $table->id();
                $table->string('nama_lengkap', 100);
                $table->string('nrp', 20);
                $table->string('keperluan_pembuatan', 255);
                $table->unsignedBigInteger('id_pengajuan');

                $table->foreign('id_pengajuan')
                    ->references('id')
                    ->on('pengajuan_surat')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_hasil_studi');
        Schema::dropIfExists('surat_tugas_mk');
        Schema::dropIfExists('surat_keterangan_lulus');
        Schema::dropIfExists('surat_mahasiswa_aktif');
        Schema::dropIfExists('pengajuan_surat');
        Schema::dropIfExists('mata_kuliah');
        Schema::dropIfExists('user');
        Schema::dropIfExists('jurusan');
        Schema::dropIfExists('role_user');
    }
};

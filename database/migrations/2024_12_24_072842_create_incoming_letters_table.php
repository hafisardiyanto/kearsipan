<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   // database/migrations/xxxx_xx_xx_create_incoming_letters_table.php

    public function up()
    {
        Schema::create('incoming_letters', function (Blueprint $table) {
            $table->id();
            $table->string('no_surat')->unique();
            $table->string('judul_surat');
            $table->date('tanggal_surat');
            $table->string('pengirim');
            $table->text('maksud_surat');
            $table->string('berkas')->nullable(); // Lampiran file
            $table->integer('approval_status')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incoming_letters');
    }
};

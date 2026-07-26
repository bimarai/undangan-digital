<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // Untuk URL unik, contoh: /romeo-juliet
            
            // Data Mempelai
            $table->string('title_event')->default('Pernikahan');
            $table->string('groom_name'); // Nama Pria
            $table->string('groom_info')->nullable(); // Putra dari Bapak X & Ibu Y
            $table->string('bride_name'); // Nama Wanita
            $table->string('bride_info')->nullable(); // Putri dari Bapak A & Ibu B
            
            // Detail Akad / Pemberkatan
            $table->dateTime('akad_date');
            $table->string('akad_location');
            
            // Detail Resepsi
            $table->dateTime('reception_date');
            $table->string('reception_location');
            $table->text('gmaps_link')->nullable(); // Link Google Maps
            
            // Media & Fitur Tambahan
            $table->string('audio_background')->nullable(); // Path file lagu
            $table->string('bank_name')->nullable(); // Contoh: BCA
            $table->string('bank_account_number')->nullable(); // Nomor Rekening
            $table->string('bank_account_holder')->nullable(); // Atas Nama
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
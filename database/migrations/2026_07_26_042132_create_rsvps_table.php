<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel invitations
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            
            $table->string('name'); // Nama Tamu
            $table->enum('status', ['hadir', 'tidak_hadir', 'ragu']); // Status Kehadiran
            $table->integer('amount_of_guests')->default(1); // Berapa orang yang hadir
            $table->text('message')->nullable(); // Doa / Ucapan
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};
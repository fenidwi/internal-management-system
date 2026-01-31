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
        Schema::create('meeting_requests', function (Blueprint $table) {
            $table->id();
            
            // Data input dari form Landing Page
            $table->string('requester_name');
            $table->string('email');
            $table->string('whatsapp_number');
            $table->text('project_brief'); // "jenis kebutuhan untuk apa"
            
            // Data yang diisi oleh Admin/Sistem nanti
            $table->dateTime('meeting_schedule')->nullable(); // Diisi admin setelah kontak user
            $table->enum('status', ['pending', 'scheduled', 'converted', 'rejected'])->default('pending');
            
            // Fitur Tracking: Jika deal, ID user baru akan disimpan di sini
            // Supaya admin tahu user ID sekian asalnya dari request ID sekian.
            $table->foreignId('converted_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
                
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_requests');
    }
};

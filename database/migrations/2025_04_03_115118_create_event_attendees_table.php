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
        Schema::create('event_attendees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_item_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['registered', 'confirmed', 'checked_in', 'no_show', 'cancelled'])->default('registered');
            $table->timestamp('check_in_time')->nullable();
            $table->text('notes')->nullable();
            $table->string('check_in_code')->nullable()->unique();
            $table->string('qr_code_path')->nullable();
            $table->string('ticket_pdf_path')->nullable();
            $table->timestamps();

            // Prevent duplicate attendees
            // $table->unique(['event_id', 'user_id', 'ticket_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_attendees');
    }
};

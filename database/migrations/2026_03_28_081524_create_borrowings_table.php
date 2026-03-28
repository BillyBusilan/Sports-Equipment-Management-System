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
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->foreignId('reservation_id')->nullable()->constrained();
            $table->string('reference_code')->unique();
            $table->enum('type', ['walk_in', 'reservation'])->default('walk_in');
            $table->enum('status', [
                'pending',
                'approved',
                'active',
                'returned',
                'overdue',
                'cancelled',
            ])->default('pending');
            $table->dateTime('borrowed_at')->nullable();
            $table->dateTime('due_at');
            $table->dateTime('returned_at')->nullable();
            $table->text('purpose')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};

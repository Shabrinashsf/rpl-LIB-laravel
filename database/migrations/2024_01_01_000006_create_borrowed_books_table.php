<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowed_books', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->uuid('book_id');
            $table->string('status')->default('pending');
            $table->uuid('confirmed_by')->nullable();
            $table->timestampTz('start_date');
            $table->timestampTz('due_date')->nullable();
            $table->timestampTz('returned_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestampTz('created_at')->nullable();
            $table->timestampTz('updated_at')->nullable();
            $table->timestampTz('deleted_at')->nullable();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('book_id')->references('id')->on('books')->cascadeOnDelete();
            $table->foreign('confirmed_by')->references('id')->on('users')->nullOnDelete();

            $table->index(['user_id', 'book_id', 'status']);
        });

        DB::statement("ALTER TABLE borrowed_books ADD CONSTRAINT borrowed_books_status_check CHECK (status IN ('pending', 'borrowed', 'returned', 'overdue'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowed_books');
    }
};
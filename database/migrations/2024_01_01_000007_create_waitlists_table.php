<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waitlists', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('book_id');
            $table->uuid('user_id');
            $table->timestampTz('joined_at');
            $table->string('status')->default('waiting');
            $table->timestampTz('expired_at')->nullable();
            $table->timestampTz('created_at')->nullable();
            $table->timestampTz('updated_at')->nullable();
            $table->timestampTz('deleted_at')->nullable();

            $table->foreign('book_id')->references('id')->on('books')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();

            $table->index(['book_id', 'status']);
            $table->index(['user_id', 'book_id', 'status']);
        });

        DB::statement("ALTER TABLE waitlists ADD CONSTRAINT waitlists_status_check CHECK (status IN ('waiting', 'notified', 'expired', 'completed', 'cancelled'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('waitlists');
    }
};
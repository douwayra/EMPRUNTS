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
        Schema::table('loans', function (Blueprint $table) {
            $table->index('book_id');
            $table->index('borrower_name');
            $table->index('loan_date');
            $table->index('due_date');
            $table->index('return_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropIndex(['book_id']);
            $table->dropIndex(['borrower_name']);
            $table->dropIndex(['loan_date']);
            $table->dropIndex(['due_date']);
            $table->dropIndex(['return_date']);
            $table->dropIndex(['status']);
        });
    }
};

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
        Schema::table('tikets', function (Blueprint $table) {
            // Hapus kolom tipe string lama
            $table->dropColumn('tipe');

            // Tambah kolom ticket_type_id dengan foreign key
            $table->foreignId('ticket_type_id')
                  ->after('event_id')
                  ->constrained('ticket_types')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tikets', function (Blueprint $table) {
            // Hapus foreign key dan kolom ticket_type_id
            $table->dropForeign(['ticket_type_id']);
            $table->dropColumn('ticket_type_id');

            // Kembalikan kolom tipe string
            $table->string('tipe')->after('event_id');
        });
    }
};

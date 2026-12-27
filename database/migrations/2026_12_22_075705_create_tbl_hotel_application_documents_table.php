<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_hotel_application_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('application_id')
                ->constrained('tbl_hotel_applications')
                ->restrictOnDelete();

            $table->string('document_type', 50);
            $table->string('original_filename', 255);
            $table->string('document_path', 500);
            $table->timestamp('uploaded_at')->useCurrent();

            $table->timestamp('archived')->nullable();

            $table->timestamps();

            $table->index('application_id');
            $table->index('document_type');

            $table->comment('Menyimpan dokumen persyaratan pengajuan pendaftaran hotel.');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_hotel_application_documents');
    }
};

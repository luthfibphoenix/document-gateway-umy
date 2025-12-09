<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('documents', function (Blueprint $t) {
        $t->id();
        $t->foreignId('document_type_id')->constrained();
        $t->string('nim');
        $t->string('name');
        $t->string('prodi');
        $t->string('fakultas');
        $t->json('payload');
        $t->string('attachment')->nullable();
        $t->enum('status', [
            'submitted',
            'prodi_approved',
            'fakultas_approved',
            'approved',
            'rejected'
        ])->default('submitted');
        $t->text('reject_reason')->nullable();
        $t->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};

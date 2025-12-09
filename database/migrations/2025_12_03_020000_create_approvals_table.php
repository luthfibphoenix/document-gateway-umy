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
    Schema::create('approvals', function (Blueprint $t) {
        $t->id();
        $t->foreignId('document_id')->constrained();
        $t->string('role'); // prodi | fakultas
        $t->string('approved_by')->nullable();
        $t->enum('status', ['approved','rejected']);
        $t->text('note')->nullable();
        $t->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approvals');
    }
};

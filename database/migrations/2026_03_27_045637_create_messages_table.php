<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_employe_from'); // Expéditeur
            $table->unsignedBigInteger('id_employe_to');   // Destinataire
            $table->text('contenu');
            $table->boolean('lu')->default(false);
            $table->timestamps();

            $table->foreign('id_employe_from')->references('id_employe')
                  ->on('employes')->onDelete('cascade');
            $table->foreign('id_employe_to')->references('id_employe')
                  ->on('employes')->onDelete('cascade');
            $table->index('id_employe_to');
            $table->index('lu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};

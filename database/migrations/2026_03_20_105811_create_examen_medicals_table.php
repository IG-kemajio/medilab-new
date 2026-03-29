<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examens_medicaux', function (Blueprint $table) {
            $table->id('id_examen');
            $table->string('nom_examen');
            $table->text('resultat');
            $table->date('date_examen');
            $table->foreignId('id_patient')->constrained('patients', 'id_patient')->onDelete('cascade');
            $table->foreignId('id_medecin')->constrained('employes', 'id_employe')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examens_medicaux');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->foreignId('id_medicament')->nullable()->constrained('medicaments', 'id_medicament');
            $table->text('posologie')->nullable()->after('id_medicament');
            $table->string('duree')->nullable()->after('posologie');
            $table->string('frequence')->nullable()->after('duree');
        });
    }

    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropForeignIdFor('Medicament');
            $table->dropColumn(['id_medicament', 'posologie', 'duree', 'frequence']);
        });
    }
};

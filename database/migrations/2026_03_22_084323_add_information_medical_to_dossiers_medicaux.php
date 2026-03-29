<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dossiers_medicaux', function (Blueprint $table) {
            $table->text('information_medical')->nullable()->after('date_creation');
        });
    }

    public function down(): void
    {
        Schema::table('dossiers_medicaux', function (Blueprint $table) {
            $table->dropColumn('information_medical');
        });
    }
};

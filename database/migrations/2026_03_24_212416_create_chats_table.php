<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_employe');
            $table->text('message');
            $table->text('response');
            $table->string('type')->default('user');
            $table->timestamps();

            // Clé étrangère
            $table->foreign('id_employe')
                  ->references('id_employe')
                  ->on('employes')
                  ->onDelete('cascade');

            // Index
            $table->index('id_employe');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};

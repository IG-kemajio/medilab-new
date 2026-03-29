<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_employe');
            $table->unsignedBigInteger('id_rendezvous')->nullable();
            $table->string('type'); // 'rdv_created', 'rdv_reminder', 'rdv_cancelled'
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->foreign('id_employe')->references('id_employe')->on('employes')->onDelete('cascade');
            $table->foreign('id_rendezvous')->references('id_rendezvous')->on('rendezvous')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'enseignant', 'etudiant'])->default('etudiant');
            $table->boolean('enabled')->default(1);
            $table->boolean('locked')->default(0);
            $table->integer('failed_attempts')->default(0);
            $table->unsignedBigInteger('etudiant_id')->nullable();
            $table->unsignedBigInteger('enseignant_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'enabled', 'locked', 'failed_attempts', 'etudiant_id', 'enseignant_id']);
        });
    }
};
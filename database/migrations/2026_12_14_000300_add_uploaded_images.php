<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Photos téléversées depuis l'admin : stockées en base (redimensionnées en WebP), car le disque de Vercel n'est pas persistant.
return new class extends Migration
{
    public function up(): void
    {
        foreach (['products', 'projects'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->longText('image_data')->nullable();
                $table->string('image_mime', 30)->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['products', 'projects'] as $name) {
            Schema::table($name, fn (Blueprint $t) => $t->dropColumn(['image_data', 'image_mime']));
        }
    }
};

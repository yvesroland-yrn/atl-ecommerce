<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Comptes grossistes : type de compte validé par l'admin, prix de gros et quantité minimum par produit.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('account_type', 20)->default('particulier')->index(); // particulier | grossiste
            $table->string('company', 150)->nullable();
            $table->string('wholesale_status', 20)->nullable()->index();      // en_attente | valide | refuse
        });
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('wholesale_price')->nullable();
            $table->unsignedSmallInteger('wholesale_min_qty')->default(1);
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('is_wholesale')->default(false)->index();
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn('is_wholesale'));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['wholesale_price', 'wholesale_min_qty']));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['account_type', 'company', 'wholesale_status']));
    }
};

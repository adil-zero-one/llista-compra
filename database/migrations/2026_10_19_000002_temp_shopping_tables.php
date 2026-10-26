<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| TEMPORARY — delete before merging with your teammate's branch.
| Creates the bare minimum the dashboard needs. The hasTable() guards stop it
| from crashing if a table already exists.
*/
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('shopping_lists')) {
            Schema::create('shopping_lists', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('shopping_list_user')) {
            Schema::create('shopping_list_user', function (Blueprint $table) {
                $table->id();
                $table->foreignId('shopping_list_id')->constrained('shopping_lists')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['shopping_list_id', 'user_id']); // can't share twice with the same person
            });
        }

        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->foreignId('shopping_list_id')->constrained('shopping_lists')->cascadeOnDelete();
                $table->string('name');
                $table->boolean('completed')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('shopping_list_user');
        Schema::dropIfExists('shopping_lists');
    }
};

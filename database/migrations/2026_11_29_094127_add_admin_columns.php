<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('is_admin')->default(false);
        });

        Schema::table('items', function (Blueprint $t) {
            $t->string('section')->default('collection');
            $t->string('title')->default('');
            $t->string('subtitle')->nullable();
            $t->string('image')->default('');
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
        });

        Schema::table('contents', function (Blueprint $t) {
            $t->string('key')->default('')->unique();
            $t->text('value')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
        Schema::table('items', fn (Blueprint $t) => $t->dropColumn(['section', 'title', 'subtitle', 'image', 'sort_order', 'is_active']));
        Schema::table('contents', function (Blueprint $t) {
            $t->dropUnique(['key']);
            $t->dropColumn(['key', 'value']);
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $t) {
            $t->id();
            $t->string('type', 10)->default('view');   // view | click
            $t->string('label', 20)->nullable();       // call, whatsapp, instagram...
            $t->date('visited_on')->index();
            $t->string('visitor', 64);                 // anonymous daily hash
            $t->string('device', 10)->default('desktop');
            $t->string('source', 100)->nullable();     // Direct, instagram.com, google.com...
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
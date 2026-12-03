<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0593_party', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name');
            $table->string('folio_no');
            $table->unsignedInteger('nights')->default(0);
            $table->unsignedInteger('quantity_count')->default(0);
            $table->string('source_name');
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0593_party');
    }
};

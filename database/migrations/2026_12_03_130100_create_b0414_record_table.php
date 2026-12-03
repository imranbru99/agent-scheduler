<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0414_record', function (Blueprint $table) {
            $table->id();
            $table->string('property_code');
            $table->string('address_line');
            $table->string('agent_name');
            $table->date('due_on')->nullable();
            $table->string('handler_name');
            $table->dateTime('window_end')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0414_record');
    }
};

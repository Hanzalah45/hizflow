<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** An enquiry whose message names an emergency (a burst pipe, a lockout): it gets the emergency deadline and the on-duty person. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->boolean('emergency')->default(false)->index();
            $table->string('emergency_reason', 80)->nullable();   // the words in the message that made it one, as written in the rule
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex(['emergency']);
            $table->dropColumn(['emergency', 'emergency_reason']);
        });
    }
};

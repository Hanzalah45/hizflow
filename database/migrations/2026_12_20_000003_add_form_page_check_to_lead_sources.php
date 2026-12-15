<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Lead-capture monitor: the page where the website form lives, and the result of the last check that the form is still on it. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lead_sources', function (Blueprint $table) {
            $table->string('form_page_url', 300)->nullable();
            $table->timestamp('page_checked_at')->nullable();
            $table->boolean('page_check_ok')->nullable();
            $table->string('page_check_error', 200)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lead_sources', function (Blueprint $table) {
            $table->dropColumn(['form_page_url', 'page_checked_at', 'page_check_ok', 'page_check_error']);
        });
    }
};

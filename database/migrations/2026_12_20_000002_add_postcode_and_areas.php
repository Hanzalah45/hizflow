<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Area rules: the enquiry's postcode (from the form, or found in the message) and the postcode areas each owner covers. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('postcode', 12)->nullable()->index();   // upper case, no spaces, e.g. M145RT or 10115
        });
        Schema::table('owners', function (Blueprint $table) {
            $table->string('areas', 300)->nullable();   // comma list of postcode areas or districts, e.g. "M, SK4, WA14"
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex(['postcode']);
            $table->dropColumn('postcode');
        });
        Schema::table('owners', function (Blueprint $table) {
            $table->dropColumn('areas');
        });
    }
};

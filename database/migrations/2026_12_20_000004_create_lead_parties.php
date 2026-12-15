<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * People on one job besides the person who enquired: for a letting agent, the tenant who reported the leak, the landlord who
 * approves the cost and the contractor who fixes it. The lead also gets the address of the property the job is at, and the role
 * of the person who enquired (tenant, landlord, ...).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lead_parties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->nullable()->index()->constrained('workspaces')->cascadeOnDelete();
            $table->string('uuid', 36)->unique();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->string('role', 20);                 // tenant, landlord, contractor, other
            $table->string('name', 120);
            $table->string('email', 190)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('note', 200)->nullable();
            $table->string('added_by', 100)->nullable();
            $table->timestamps();
        });
        Schema::table('leads', function (Blueprint $table) {
            $table->string('property_address', 200)->nullable();
            $table->string('enquirer_role', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_parties');
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['property_address', 'enquirer_role']);
        });
    }
};

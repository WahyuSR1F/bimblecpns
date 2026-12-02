<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('user_profiles', 'nik')) {
            return;
        }

        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropUnique(['nik']);
            $table->dropColumn('nik');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('user_profiles', 'nik')) {
            return;
        }

        Schema::table('user_profiles', function (Blueprint $table) {
            $table->string('nik', 20)->nullable()->unique()->after('user_id');
        });
    }
};

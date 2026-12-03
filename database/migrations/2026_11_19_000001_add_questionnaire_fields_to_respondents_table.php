<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('respondents', function (Blueprint $table) {
            $table->string('program_study', 120)->nullable()->after('identifier');
            $table->string('semester', 30)->nullable()->after('program_study');
            $table->string('current_provider', 80)->nullable()->after('semester');
            $table->string('source', 30)->default('web')->after('current_provider');
        });
    }

    public function down(): void
    {
        Schema::table('respondents', function (Blueprint $table) {
            $table->dropColumn([
                'program_study',
                'semester',
                'current_provider',
                'source',
            ]);
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('covid_tests', function (Blueprint $table) {
            $table->string('status')->default('Pending')->after('cnic_image');
        });
    }

    public function down(): void
    {
        Schema::table('covid_tests', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};

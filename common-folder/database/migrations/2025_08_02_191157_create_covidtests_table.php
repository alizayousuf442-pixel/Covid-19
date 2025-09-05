<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('covid_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Link to users
            $table->string('fname');
            $table->string('cnic');
            $table->string('phone');
            $table->string('email');
            $table->text('address');
            $table->date('test_date');
            $table->json('symptoms')->nullable();
            $table->string('hospital');
            $table->string('cnic_image');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('covid_tests');
    }
};

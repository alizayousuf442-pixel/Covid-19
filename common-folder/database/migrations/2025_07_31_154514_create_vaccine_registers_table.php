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
        Schema::create('vaccine_registers', function (Blueprint $table) {
            $table->id();

            // Foreign key to users table
            $table->unsignedBigInteger('user_id'); 
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Registration fields
            $table->string('fname');              
            $table->string('lname');              
            $table->string('cnic_image');         
            $table->string('cnic')->unique();     
            $table->integer('age');               
            $table->string('location');           
            $table->string('vaccine_name');            
            $table->date('date'); 
             $table->renameColumn('vaccine_name', 'vaccine');                
            $table->timestamps();                 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vaccine_registers');
    }
};

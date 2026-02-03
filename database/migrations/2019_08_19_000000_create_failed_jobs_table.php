<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('previous_tests', function (Blueprint $table) {
            $table->id();
            $table->date('test_date');             
            
            $table->string('cc_color');           
            $table->string('cc_hex')->nullable(); 
            $table->string('c_color');           
            $table->string('c_hex')->nullable();
            $table->string('u_color');            
            $table->string('u_hex')->nullable();  
            
            $table->string('result_status');      
            $table->string('result_title');       
            $table->text('result_description');  
            $table->json('recommendations')->nullable();
            
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('previous_tests');
    }
};
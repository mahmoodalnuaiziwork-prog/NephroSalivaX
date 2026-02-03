<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('previous_tests')) {
            Schema::table('previous_tests', function (Blueprint $table) {
                if (!Schema::hasColumn('previous_tests', 'user_id')) {
                    $table->foreignId('user_id')->after('id')->nullable()->constrained()->onDelete('cascade');
                }
                
                $table->text('test_color')->nullable()->change();
                $table->text('result')->nullable()->change();
            });
        } else {
            Schema::create('previous_tests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->date('test_date');
                $table->text('test_color')->nullable();
                $table->text('result')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::table('previous_tests', function (Blueprint $table) {
            if (Schema::hasColumn('previous_tests', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            
            $table->string('test_color')->change();
            $table->string('result')->change();
        });
    }
};
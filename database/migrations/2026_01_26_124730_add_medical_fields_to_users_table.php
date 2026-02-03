<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->after('email');
            }
            if (!Schema::hasColumn('users', 'national_id')) {
                $table->string('national_id')->after('phone');
            }
            if (!Schema::hasColumn('users', 'diseases')) {
                $table->json('diseases')->nullable();
            }
            if (!Schema::hasColumn('users', 'other_diseases')) {
                $table->text('other_diseases')->nullable();
            }
            if (!Schema::hasColumn('users', 'previous_test')) {
                $table->string('previous_test')->default('no');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'national_id',
                'diseases',
                'other_diseases',
                'previous_test'
            ]);
        });
    }
};

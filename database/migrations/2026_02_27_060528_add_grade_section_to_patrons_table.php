<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('patrons', function (Blueprint $table) {
            $table->string('grade')->nullable();
            $table->string('section')->nullable();
        });
    }

    public function down()
    {
        Schema::table('patrons', function (Blueprint $table) {
            $table->dropColumn(['grade', 'section']);
        });
    }
};
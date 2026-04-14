<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
Schema::table('books', function (Blueprint $table) {
    $table->string('edition')->nullable();
    $table->string('publication_name')->nullable();
    $table->string('publisher_place')->nullable();
    $table->string('subject')->nullable();
    $table->text('content')->nullable();
    $table->string('call_number')->nullable();

    // Only add category if it doesn’t exist
    if (!Schema::hasColumn('books', 'category')) {
        $table->enum('category', [
            'Books', 'Reference', 'Fiction', 'THESIS', 
            'Filipiniana', 'Reserved', 'Reading Books Kit', 'Childrens Book'
        ])->nullable();
    }
});

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('books', function (Blueprint $table) {
            //
        });
    }
};

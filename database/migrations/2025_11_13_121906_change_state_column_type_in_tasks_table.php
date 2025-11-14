<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('state')->change(); // Change de INT à VARCHAR
        });
    }

    public function down()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->integer('state')->change(); // Revertir à INT si nécessaire
        });
    }
};

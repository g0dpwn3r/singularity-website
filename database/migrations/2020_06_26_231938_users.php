<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class Users extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('users', function(Blueprint $table)  {
        $table->id();
        $table->string('email');
        $table->string('password');
        $table->boolean('active');
        $table->rememberToken();
        $table->timestamps();
      });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
      */
    public function down()
    {
      Schema::dropIfExists('users');
    }
}

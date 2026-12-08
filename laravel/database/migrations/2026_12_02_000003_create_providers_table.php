<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('providers',function(Blueprint $t){$t->id();$t->string('name');$t->string('email')->nullable()->unique();$t->string('phone',30)->nullable();$t->string('address')->nullable();$t->text('description')->nullable();$t->timestamps();});}public function down():void{Schema::dropIfExists('providers');}};

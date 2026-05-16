<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up():void{Schema::create('patients',function(Blueprint $t){$t->id();$t->string('patient_code')->unique();$t->string('name');$t->string('gender')->nullable();$t->date('dob')->nullable();$t->string('phone');$t->string('email')->nullable();$t->text('address')->nullable();$t->string('blood_group')->nullable();$t->softDeletes();$t->timestamps();});}public function down():void{Schema::dropIfExists('patients');}};

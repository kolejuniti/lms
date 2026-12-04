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
        if (!Schema::hasTable('tbltraining_survey')) {
            Schema::create('tbltraining_survey', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tbluser_training_id')->unique();
                $table->string('q1', 100);
                $table->string('q2', 100);
                $table->string('q3', 100)->nullable();
                $table->string('q4', 100);
                $table->string('q5', 100);
                $table->string('q6', 100);
                $table->string('q7', 255);
                $table->string('q8', 255);
                $table->string('q9', 100);
                $table->string('q10', 100);
                $table->string('q11', 100);
                $table->string('q12', 100);
                $table->string('q13', 100);
                $table->string('q14', 100);
                $table->string('q15', 100);
                $table->string('q16', 100);
                $table->string('q17', 100);
                $table->text('q18');
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbltraining_survey');
    }
};

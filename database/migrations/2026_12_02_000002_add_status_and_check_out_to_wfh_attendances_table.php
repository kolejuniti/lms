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
        Schema::table('wfh_attendances', function (Blueprint $table) {
            $table->string('status', 30)->default('On Time')->after('check_in_at');
            $table->dateTime('check_out_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wfh_attendances', function (Blueprint $table) {
            $table->dropColumn(['status', 'check_out_at']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
        $connection = Schema::getConnection();
        $driver = $connection->getDriverName();

        $icLength = 255;
        $icCharset = null;
        $icCollation = null;
        $canAddForeignKey = false;

        if ($driver === 'mysql' && Schema::hasTable('users')) {
            $database = $connection->getDatabaseName();

            $columnMeta = DB::table('information_schema.COLUMNS')
                ->where('TABLE_SCHEMA', $database)
                ->where('TABLE_NAME', 'users')
                ->where('COLUMN_NAME', 'ic')
                ->first();

            $tableMeta = DB::table('information_schema.TABLES')
                ->where('TABLE_SCHEMA', $database)
                ->where('TABLE_NAME', 'users')
                ->first();

            $hasIndex = DB::table('information_schema.STATISTICS')
                ->where('TABLE_SCHEMA', $database)
                ->where('TABLE_NAME', 'users')
                ->where('COLUMN_NAME', 'ic')
                ->where('SEQ_IN_INDEX', 1)
                ->exists();

            $isStringColumn = $columnMeta
                && in_array(strtolower((string) $columnMeta->DATA_TYPE), ['varchar', 'char'], true);

            if ($isStringColumn) {
                if (!empty($columnMeta->CHARACTER_MAXIMUM_LENGTH)) {
                    $icLength = (int) $columnMeta->CHARACTER_MAXIMUM_LENGTH;
                }
                if (!empty($columnMeta->CHARACTER_SET_NAME)) {
                    $icCharset = $columnMeta->CHARACTER_SET_NAME;
                }
                if (!empty($columnMeta->COLLATION_NAME)) {
                    $icCollation = $columnMeta->COLLATION_NAME;
                }
            }

            $isInnoDb = $tableMeta && strtoupper((string) $tableMeta->ENGINE) === 'INNODB';
            $canAddForeignKey = $isInnoDb && $hasIndex && $isStringColumn;
        } elseif ($driver !== 'mysql' && Schema::hasTable('users')) {
            $canAddForeignKey = true;
        }

        Schema::create('wfh_attendances', function (Blueprint $table) use ($icLength, $icCharset, $icCollation) {
            $table->id();

            $userIcColumn = $table->string('user_ic', $icLength);
            if ($icCharset) {
                $userIcColumn->charset($icCharset);
            }
            if ($icCollation) {
                $userIcColumn->collation($icCollation);
            }

            $table->date('attendance_date');
            $table->dateTime('check_in_at');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->unique(['user_ic', 'attendance_date'], 'wfh_attendances_user_ic_date_unique');
            $table->index('user_ic', 'idx_wfh_attendances_user_ic');
            $table->index('attendance_date', 'idx_wfh_attendances_attendance_date');
            $table->index(['user_ic', 'check_in_at'], 'idx_wfh_attendances_user_ic_check_in_at');
        });

        if ($canAddForeignKey) {
            try {
                Schema::table('wfh_attendances', function (Blueprint $table) {
                    $table->foreign('user_ic', 'fk_wfh_attendances_user_ic')
                        ->references('ic')
                        ->on('users')
                        ->onUpdate('cascade')
                        ->onDelete('cascade');
                });
            } catch (\Throwable $e) {
                Log::warning('Skipping foreign key fk_wfh_attendances_user_ic: ' . $e->getMessage());
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('wfh_attendances');
    }
};

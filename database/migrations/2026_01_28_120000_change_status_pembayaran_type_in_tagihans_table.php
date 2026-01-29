<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Note: This uses a raw DB statement which works on MySQL/MariaDB.
     * If you use another database engine or need `change()` support, install `doctrine/dbal`.
     *
     * @return void
     */
    public function up()
    {
        // Convert boolean column to tinyint so we can store 0,1,2
        // Adjust SQL if your DB engine differs
        DB::statement("ALTER TABLE `tagihans` MODIFY `status_pembayaran` TINYINT(1) NOT NULL DEFAULT 0");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert to boolean-like tinyint(1) default 0
        DB::statement("ALTER TABLE `tagihans` MODIFY `status_pembayaran` TINYINT(1) NOT NULL DEFAULT 0");
    }
};

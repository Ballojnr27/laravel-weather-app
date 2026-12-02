<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The original table stored user_id as a string. Convert it to an
     * unsigned big integer and link it to the users table.
     */
    public function up()
    {
        DB::statement('ALTER TABLE `search_history` MODIFY `user_id` BIGINT UNSIGNED NOT NULL');

        Schema::table('search_history', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('search_history', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        DB::statement('ALTER TABLE `search_history` MODIFY `user_id` VARCHAR(255) NOT NULL');
    }
};

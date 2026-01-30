<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ModifyUsersTableForRoleId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop old role column first
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        // Add role_id column as NOT NULL with constraint
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->after('email')->constrained()->onDelete('cascade');
        });

        // Note: Existing users will need to be assigned roles through seeders
        // or the default role will be set via database default if configured
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Drop role_id column
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });

        // Add back role enum column
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['master', 'admin'])->default('admin')->after('email');
        });
    }
}

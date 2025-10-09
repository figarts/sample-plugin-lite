<?php

use Figarts\Skeleton\Database\Migrations\Migration;
use Figarts\Skeleton\Database\Migrations\Schema;

/**
 * Create Users Table Migration
 */
class CreateUsersTable extends Migration
{
    /**
     * Run the migrations
     */
    public function up()
    {
        $this->createTable('users', function (Schema $schema) {
            $schema->id()
                   ->string('name')
                   ->string('email')->unique()
                   ->string('password')
                   ->string('remember_token')->nullable()
                   ->timestamps();
        });
    }

    /**
     * Reverse the migrations
     */
    public function down()
    {
        $this->dropTable('users');
    }
}

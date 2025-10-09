<?php

use Figarts\Skeleton\Database\Migrations\Migration;
use Figarts\Skeleton\Database\Migrations\Schema;

/**
 * Create Posts Table Migration
 */
class CreatePostsTable extends Migration
{
    /**
     * Run the migrations
     */
    public function up()
    {
        $this->createTable('posts', function (Schema $schema) {
            $schema->id()
                   ->string('title')
                   ->text('content')
                   ->integer('user_id')
                   ->string('status')->default('draft')
                   ->timestamp('published_at')->nullable()
                   ->timestamps();

            $schema->foreign('user_id')->references('id')->on('users');
            $schema->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations
     */
    public function down()
    {
        $this->dropTable('posts');
    }
}

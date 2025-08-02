<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%comments}}`.
 */
class m250730_093454_create_comments_table extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
{
    $this->createTable('comments', [
        'id' => $this->primaryKey(),
        'post_id' => $this->integer()->notNull(),
        'comment_text' => $this->text()->notNull(),
        'user_name' => $this->string()->notNull(),
        'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
    ]);
    $this->addForeignKey(
        'fk-comment-post_id',
        'comments',
        'post_id',
        'posts',
        'id',
        'CASCADE'
    );
}

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%comments}}');
    }
}

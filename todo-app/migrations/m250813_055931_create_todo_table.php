<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%todo}}`.
 */
class m250813_055931_create_todo_table extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
{
    $this->createTable('todo', [
        'id' => $this->primaryKey(),
        'title' => $this->string()->notNull(),
        'completed' => $this->boolean()->defaultValue(false),
        'created_at' => $this->integer(),
    ]);
}

public function safeDown()
{
    $this->dropTable('todo');
}

}

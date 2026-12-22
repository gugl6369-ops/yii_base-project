<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%lud}}`.
 */
class m261221_162010_create_lud_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%lud}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'tel' => $this->string()->notNull(),
            'email' => $this->string()->notNull(),
            'type' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk_lud_user_id',
            'lud',
            'user_id',
            'user',
            'id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%lud}}');
    }
}

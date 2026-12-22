<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%meet}}`.
 */
class m261221_162011_create_meet_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%meet}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'date' => $this->date()->notNull(),
            'lud_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk_meet_user_id',
            'meet',
            'user_id',
            'user',
            'id'
        );
        $this->addForeignKey(
            'fk_meet_lud_id',
            'meet',
            'lud_id',
            'lud',
            'id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%meet}}');
    }
}

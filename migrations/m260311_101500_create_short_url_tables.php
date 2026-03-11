<?php

use yii\db\Migration;

class m260311_101500_create_short_url_tables extends Migration
{
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%short_url}}', [
            'id' => $this->primaryKey(),
            'original_url' => $this->text()->notNull(),
            'short_code' => $this->string(16)->notNull()->unique(),
            'click_count' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createTable('{{%short_url_click}}', [
            'id' => $this->primaryKey(),
            'short_url_id' => $this->integer()->notNull(),
            'ip_address' => $this->string(45)->notNull(),
            'user_agent' => $this->string(255)->null(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-short_url_click-short_url_id', '{{%short_url_click}}', 'short_url_id');
        $this->addForeignKey(
            'fk-short_url_click-short_url_id',
            '{{%short_url_click}}',
            'short_url_id',
            '{{%short_url}}',
            'id',
            'CASCADE',
            'RESTRICT'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-short_url_click-short_url_id', '{{%short_url_click}}');
        $this->dropIndex('idx-short_url_click-short_url_id', '{{%short_url_click}}');
        $this->dropTable('{{%short_url_click}}');
        $this->dropTable('{{%short_url}}');
    }
}

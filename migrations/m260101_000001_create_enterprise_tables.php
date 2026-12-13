
<?php

use yii\db\Migration;

class m260101_000001_create_enterprise_tables extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'email' => $this->string(255)->notNull()->unique(),
            'password' => $this->string(255)->notNull(),
            'role' => $this->string(20)->notNull()->defaultValue('employee'),
        ]);

        $this->createTable('{{%categories}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(150)->notNull()->unique(),
        ]);

        $this->createTable('{{%rules}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->text()->notNull(),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-rules-category_id',
            '{{%rules}}',
            'category_id',
            '{{%categories}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->batchInsert('{{%categories}}', ['name'], [
            ['Безопасность'],
            ['IT'],
            ['HR'],
            ['Внутренние процессы'],
        ]);

        $this->insert('{{%users}}', [
            'name' => 'Администратор',
            'email' => 'admin@example.com',
            'password' => Yii::$app->security->generatePasswordHash('admin12345'),
            'role' => 'admin',
        ]);

        $this->insert('{{%rules}}', [
            'category_id' => 1,
            'title' => 'Правила пожарной безопасности',
            'description' => "Необходимо соблюдать правила пожарной безопасности на территории предприятия.\n\nНе загромождайте проходы и выходы. При обнаружении возгорания сообщите ответственному сотруднику и действуйте согласно инструкции.",
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $this->insert('{{%rules}}', [
            'category_id' => 2,
            'title' => 'Использование рабочего компьютера',
            'description' => "Рабочий компьютер предназначен для выполнения служебных задач.\n\nНе устанавливайте программы из неизвестных источников. При возникновении технических проблем обратитесь в IT-отдел.",
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $this->insert('{{%rules}}', [
            'category_id' => 3,
            'title' => 'Правила внутреннего распорядка',
            'description' => "Сотрудники должны соблюдать установленный график работы и своевременно сообщать руководителю об отсутствии или изменении рабочего времени.",
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-rules-category_id', '{{%rules}}');
        $this->dropTable('{{%rules}}');
        $this->dropTable('{{%categories}}');
        $this->dropTable('{{%users}}');
    }
}

<?php

use yii\db\Migration;

class m261103_000001_add_chamado_config_fields extends Migration
{

    protected $tableName = '{{%configuracao}}';

    public function safeUp()
    {
        $tableSchema = $this->db->getTableSchema($this->tableName);

        if ($tableSchema !== null) {
            if (!isset($tableSchema->columns['chamado_url_base'])) {
                $this->addColumn($this->tableName, 'chamado_url_base', $this->string(255)->null()->defaultValue('https://dynamika.com.br/api'));
            }

            if (!isset($tableSchema->columns['chamado_login'])) {
                $this->addColumn($this->tableName, 'chamado_login', $this->string(100)->null());
            }

            if (!isset($tableSchema->columns['chamado_senha'])) {
                $this->addColumn($this->tableName, 'chamado_senha', $this->string(255)->null());
            }
        }
    }

    public function safeDown()
    {
        $tableSchema = $this->db->getTableSchema($this->tableName);

        if ($tableSchema !== null) {
            if (isset($tableSchema->columns['chamado_url_base'])) {
                $this->dropColumn($this->tableName, 'chamado_url_base');
            }
            if (isset($tableSchema->columns['chamado_login'])) {
                $this->dropColumn($this->tableName, 'chamado_login');
            }
            if (isset($tableSchema->columns['chamado_senha'])) {
                $this->dropColumn($this->tableName, 'chamado_senha');
            }
        }
    }
}
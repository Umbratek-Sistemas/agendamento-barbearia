<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServicos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nome'             => ['type' => 'VARCHAR', 'constraint' => 120],
            'descricao'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'preco'            => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'duracao_minutos'  => ['type' => 'INT', 'constraint' => 5, 'default' => 30],
            'ordem'            => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'ativo'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('servicos');
    }

    public function down()
    {
        $this->forge->dropTable('servicos');
    }
}

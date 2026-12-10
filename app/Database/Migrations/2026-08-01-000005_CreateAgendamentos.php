<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAgendamentos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'servico_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'cliente_nome'    => ['type' => 'VARCHAR', 'constraint' => 150],
            'cliente_telefone'=> ['type' => 'VARCHAR', 'constraint' => 30],
            'cliente_email'   => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'data'            => ['type' => 'DATE'],
            'hora_inicio'     => ['type' => 'TIME'],
            'hora_fim'        => ['type' => 'TIME'],
            'preco'           => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'status'          => ['type' => 'ENUM', 'constraint' => ['pendente', 'confirmado', 'cancelado', 'concluido'], 'default' => 'pendente'],
            'observacoes'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'codigo'          => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['data', 'hora_inicio']);
        $this->forge->addForeignKey('servico_id', 'servicos', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('agendamentos');
    }

    public function down()
    {
        $this->forge->dropTable('agendamentos');
    }
}

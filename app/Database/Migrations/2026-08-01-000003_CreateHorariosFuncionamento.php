<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHorariosFuncionamento extends Migration
{
    public function up()
    {
        // dia_semana: 0=Domingo, 1=Segunda ... 6=Sabado
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'dia_semana'  => ['type' => 'TINYINT', 'constraint' => 1],
            'hora_inicio' => ['type' => 'TIME'],
            'hora_fim'    => ['type' => 'TIME'],
            'intervalo_inicio' => ['type' => 'TIME', 'null' => true],
            'intervalo_fim'    => ['type' => 'TIME', 'null' => true],
            'ativo'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('dia_semana');
        $this->forge->createTable('horarios_funcionamento');
    }

    public function down()
    {
        $this->forge->dropTable('horarios_funcionamento');
    }
}

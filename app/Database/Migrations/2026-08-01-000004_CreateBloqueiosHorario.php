<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBloqueiosHorario extends Migration
{
    public function up()
    {
        // Bloqueios pontuais: feriado (dia inteiro) ou intervalo especifico de um dia
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'data'        => ['type' => 'DATE'],
            'hora_inicio' => ['type' => 'TIME', 'null' => true],
            'hora_fim'    => ['type' => 'TIME', 'null' => true],
            'dia_inteiro' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'motivo'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('data');
        $this->forge->createTable('bloqueios_horario');
    }

    public function down()
    {
        $this->forge->dropTable('bloqueios_horario');
    }
}

<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Remove SOMENTE os dados criados por DadosExemploSeeder
 * (agendamentos com codigo "EX...." e bloqueios "[Exemplo]...").
 * Servicos, horarios e usuarios nao sao tocados.
 */
class LimparExemplosSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('agendamentos')->like('codigo', 'EX', 'after')->delete();
        $this->db->table('bloqueios_horario')->like('motivo', '[Exemplo]', 'after')->delete();
        echo "Dados de exemplo removidos.\n";
    }
}

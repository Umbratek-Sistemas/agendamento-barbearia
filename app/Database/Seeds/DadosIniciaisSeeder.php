<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DadosIniciaisSeeder extends Seeder
{
    public function run()
    {
        // ---------- Usuario admin padrao ----------
        $existeAdmin = $this->db->table('usuarios')->where('email', 'admin@barbearia.com')->get()->getRow();
        if (! $existeAdmin) {
            $this->db->table('usuarios')->insert([
                'nome'       => 'Administrador',
                'email'      => 'admin@barbearia.com',
                'senha'      => password_hash('admin123', PASSWORD_DEFAULT),
                'ativo'      => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // ---------- Servicos de exemplo ----------
        $servicos = [
            ['nome' => 'Corte de Cabelo',       'preco' => 35.00, 'duracao_minutos' => 40, 'ordem' => 1],
            ['nome' => 'Barba',                 'preco' => 15.00, 'duracao_minutos' => 20, 'ordem' => 2],
            ['nome' => 'Sobrancelha',            'preco' => 5.00,  'duracao_minutos' => 10, 'ordem' => 3],
            ['nome' => 'Pezinho',                'preco' => 10.00, 'duracao_minutos' => 15, 'ordem' => 4],
            ['nome' => 'Pigmentação',            'preco' => 15.00, 'duracao_minutos' => 20, 'ordem' => 5],
            ['nome' => 'Alisamento',             'preco' => 35.00, 'duracao_minutos' => 45, 'ordem' => 6],
            ['nome' => 'Luzes com Corte',        'preco' => 100.00,'duracao_minutos' => 90, 'ordem' => 7],
            ['nome' => 'Platinado com Corte',    'preco' => 130.00,'duracao_minutos' => 120,'ordem' => 8],
        ];

        foreach ($servicos as $s) {
            $existe = $this->db->table('servicos')->where('nome', $s['nome'])->get()->getRow();
            if (! $existe) {
                $this->db->table('servicos')->insert([
                    'nome'            => $s['nome'],
                    'descricao'       => null,
                    'preco'           => $s['preco'],
                    'duracao_minutos' => $s['duracao_minutos'],
                    'ordem'           => $s['ordem'],
                    'ativo'           => 1,
                    'created_at'      => date('Y-m-d H:i:s'),
                    'updated_at'      => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // ---------- Horarios de funcionamento padrao ----------
        // 0=Domingo 1=Segunda 2=Terca 3=Quarta 4=Quinta 5=Sexta 6=Sabado
        // Padrao: Terca a Sabado 09:00-19:00 com intervalo de almoco 12:00-13:00. Domingo e Segunda fechado.
        $horarios = [
            0 => null, // domingo fechado
            1 => null, // segunda fechado
            2 => ['09:00:00', '19:00:00', '12:00:00', '13:00:00'],
            3 => ['09:00:00', '19:00:00', '12:00:00', '13:00:00'],
            4 => ['09:00:00', '19:00:00', '12:00:00', '13:00:00'],
            5 => ['09:00:00', '19:00:00', '12:00:00', '13:00:00'],
            6 => ['09:00:00', '17:00:00', null, null],
        ];

        foreach ($horarios as $dia => $config) {
            $existe = $this->db->table('horarios_funcionamento')->where('dia_semana', $dia)->get()->getRow();
            if ($existe) {
                continue;
            }
            if ($config === null) {
                $this->db->table('horarios_funcionamento')->insert([
                    'dia_semana'       => $dia,
                    'hora_inicio'      => '09:00:00',
                    'hora_fim'         => '18:00:00',
                    'intervalo_inicio' => null,
                    'intervalo_fim'    => null,
                    'ativo'            => 0,
                    'created_at'       => date('Y-m-d H:i:s'),
                    'updated_at'       => date('Y-m-d H:i:s'),
                ]);
            } else {
                $this->db->table('horarios_funcionamento')->insert([
                    'dia_semana'       => $dia,
                    'hora_inicio'      => $config[0],
                    'hora_fim'         => $config[1],
                    'intervalo_inicio' => $config[2],
                    'intervalo_fim'    => $config[3],
                    'ativo'            => 1,
                    'created_at'       => date('Y-m-d H:i:s'),
                    'updated_at'       => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}

<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Dados de EXEMPLO para demonstracao/testes.
 *
 * Gera agendamentos (passados, de hoje e futuros) e alguns bloqueios,
 * sempre relativos a data de hoje, respeitando o horario de funcionamento,
 * o intervalo de almoco e sem sobreposicao de horarios.
 *
 * Rode:   php spark db:seed DadosExemploSeeder
 * Pode ser executado varias vezes: apaga os exemplos anteriores antes de recriar.
 * Para remover so os exemplos: php spark db:seed LimparExemplosSeeder
 */
class DadosExemploSeeder extends Seeder
{
    protected array $nomes = [
        'Carlos Eduardo Silva', 'João Pedro Santos', 'Lucas Almeida', 'Rafael Oliveira',
        'Gustavo Lima', 'Matheus Ferreira', 'Felipe Costa', 'Bruno Rodrigues',
        'André Souza', 'Thiago Martins', 'Diego Barbosa', 'Rodrigo Pereira',
        'Leandro Gomes', 'Marcelo Ribeiro', 'Vinícius Carvalho', 'Fábio Araújo',
        'Henrique Nunes', 'Ricardo Teixeira', 'Daniel Moreira', 'Gabriel Cardoso',
        'Paulo Henrique Dias', 'Renato Castro', 'Eduardo Rocha', 'Samuel Mendes',
    ];

    protected array $observacoes = [
        null, null, null, null, null,
        'Prefere máquina nº 2', 'Corte social', 'Degradê baixo', 'Cliente novo',
        'Pode atrasar 5 minutos', 'Barba na régua',
    ];

    public function run()
    {
        mt_srand(2026); // resultado reproduzivel

        $this->limpar();

        $servicos = $this->db->table('servicos')->where('ativo', 1)->get()->getResultArray();
        if (empty($servicos)) {
            echo "Nenhum servico ativo. Rode antes: php spark db:seed DadosIniciaisSeeder\n";
            return;
        }

        // Peso maior para corte e barba (mais realista)
        $sorteio = [];
        foreach ($servicos as $s) {
            $peso = match ($s['nome']) {
                'Corte de Cabelo' => 8,
                'Barba'           => 5,
                'Sobrancelha', 'Pezinho' => 3,
                'Pigmentação'     => 2,
                default           => 1,
            };
            for ($i = 0; $i < $peso; $i++) {
                $sorteio[] = $s;
            }
        }

        $horarios = [];
        foreach ($this->db->table('horarios_funcionamento')->get()->getResultArray() as $h) {
            $horarios[(int) $h['dia_semana']] = $h;
        }

        $hoje   = new \DateTimeImmutable('today');
        $agora  = new \DateTimeImmutable('now');
        $total  = 0;
        $seq    = 1;

        for ($d = -14; $d <= 10; $d++) {
            $dia  = $hoje->modify(($d >= 0 ? '+' : '') . $d . ' day');
            $data = $dia->format('Y-m-d');
            $cfg  = $horarios[(int) $dia->format('w')] ?? null;

            if (! $cfg || (int) $cfg['ativo'] !== 1) {
                continue;
            }

            // Dia que sera bloqueado como feriado de exemplo: sem agendamentos
            if ($d === 12) {
                continue;
            }

            $inicioExp = strtotime($data . ' ' . $cfg['hora_inicio']);
            $fimExp    = strtotime($data . ' ' . $cfg['hora_fim']);
            $intIni    = $cfg['intervalo_inicio'] ? strtotime($data . ' ' . $cfg['intervalo_inicio']) : null;
            $intFim    = $cfg['intervalo_fim'] ? strtotime($data . ' ' . $cfg['intervalo_fim']) : null;

            $quantidade = mt_rand(3, 7);
            $cursor     = $inicioExp + (mt_rand(0, 2) * 900);

            for ($i = 0; $i < $quantidade; $i++) {
                $serv = $sorteio[array_rand($sorteio)];
                $dur  = (int) $serv['duracao_minutos'] * 60;

                // Pula o intervalo de almoco
                if ($intIni && $intFim && $cursor < $intFim && ($cursor + $dur) > $intIni) {
                    $cursor = $intFim;
                }
                if (($cursor + $dur) > $fimExp) {
                    break;
                }

                $status = $this->sortearStatus($d, $cursor + $dur, $agora->getTimestamp());
                $nome   = $this->nomes[array_rand($this->nomes)];
                $obs    = $this->observacoes[array_rand($this->observacoes)];
                $criado = date('Y-m-d H:i:s', min($agora->getTimestamp(), $cursor - mt_rand(3600, 172800)));

                $this->db->table('agendamentos')->insert([
                    'servico_id'       => $serv['id'],
                    'cliente_nome'     => $nome,
                    'cliente_telefone' => $this->telefone(),
                    'cliente_email'    => mt_rand(0, 2) === 0 ? $this->email($nome) : null,
                    'data'             => $data,
                    'hora_inicio'      => date('H:i:s', $cursor),
                    'hora_fim'         => date('H:i:s', $cursor + $dur),
                    'preco'            => $serv['preco'],
                    'status'           => $status,
                    'observacoes'      => $obs,
                    'codigo'           => 'EX' . str_pad((string) $seq++, 4, '0', STR_PAD_LEFT),
                    'created_at'       => $criado,
                    'updated_at'       => $criado,
                ]);
                $total++;

                // Folga aleatoria entre um cliente e outro (0 a 60 min)
                $cursor += $dur + (mt_rand(0, 4) * 900);
            }
        }

        // Bloqueios de exemplo
        $this->db->table('bloqueios_horario')->insertBatch([
            [
                'data'        => $hoje->modify('+12 day')->format('Y-m-d'),
                'hora_inicio' => null,
                'hora_fim'    => null,
                'dia_inteiro' => 1,
                'motivo'      => '[Exemplo] Feriado / folga da equipe',
                'created_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'data'        => $hoje->modify('+5 day')->format('Y-m-d'),
                'hora_inicio' => '15:00:00',
                'hora_fim'    => '16:00:00',
                'dia_inteiro' => 0,
                'motivo'      => '[Exemplo] Compromisso do barbeiro',
                'created_at'  => date('Y-m-d H:i:s'),
            ],
        ]);

        echo "Dados de exemplo criados: {$total} agendamentos e 2 bloqueios.\n";
    }

    protected function sortearStatus(int $offsetDias, int $fimTs, int $agoraTs): string
    {
        $r = mt_rand(1, 100);

        // Ja aconteceu
        if ($fimTs < $agoraTs) {
            return $r <= 82 ? 'concluido' : 'cancelado';
        }

        // Hoje (ainda por vir) e proximos dias
        if ($offsetDias <= 2) {
            return $r <= 65 ? 'confirmado' : ($r <= 90 ? 'pendente' : 'cancelado');
        }

        return $r <= 40 ? 'confirmado' : ($r <= 92 ? 'pendente' : 'cancelado');
    }

    protected function telefone(): string
    {
        return sprintf('(13) 9%04d-%04d', mt_rand(8000, 9999), mt_rand(0, 9999));
    }

    protected function email(string $nome): string
    {
        $base = strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', $nome));
        $base = preg_replace('/[^a-z]+/', '.', trim($base));
        return trim($base, '.') . '@exemplo.com';
    }

    protected function limpar(): void
    {
        $this->db->table('agendamentos')->like('codigo', 'EX', 'after')->delete();
        $this->db->table('bloqueios_horario')->like('motivo', '[Exemplo]', 'after')->delete();
    }
}

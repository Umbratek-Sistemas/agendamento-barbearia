<?php

namespace App\Models;

use CodeIgniter\Model;

class AgendamentoModel extends Model
{
    protected $table         = 'agendamentos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'servico_id', 'cliente_nome', 'cliente_telefone', 'cliente_email',
        'data', 'hora_inicio', 'hora_fim', 'preco', 'status', 'observacoes', 'codigo',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'servico_id'       => 'required|integer',
        'cliente_nome'     => 'required|min_length[2]|max_length[150]',
        'cliente_telefone' => 'required|min_length[8]|max_length[30]',
        'cliente_email'    => 'permit_empty|valid_email',
        'data'             => 'required|valid_date[Y-m-d]',
        'hora_inicio'      => 'required',
        'hora_fim'         => 'required',
    ];

    protected $validationMessages = [
        'cliente_nome'     => ['required' => 'Informe seu nome completo.'],
        'cliente_telefone' => ['required' => 'Informe um telefone/whatsapp para contato.'],
        'cliente_email'    => ['valid_email' => 'Informe um e-mail válido.'],
    ];

    public function doDia(string $data, ?string $statusExcluir = 'cancelado'): array
    {
        $builder = $this->where('data', $data);
        if ($statusExcluir) {
            $builder->where('status !=', $statusExcluir);
        }
        return $builder->orderBy('hora_inicio', 'ASC')->findAll();
    }

    public function comServico(int $id)
    {
        return $this->select('agendamentos.*, servicos.nome as servico_nome, servicos.duracao_minutos')
            ->join('servicos', 'servicos.id = agendamentos.servico_id')
            ->where('agendamentos.id', $id)
            ->first();
    }

    public function listaComServico(?string $data = null, ?string $status = null): array
    {
        $builder = $this->select('agendamentos.*, servicos.nome as servico_nome')
            ->join('servicos', 'servicos.id = agendamentos.servico_id');

        if ($data) {
            $builder->where('agendamentos.data', $data);
        }
        if ($status) {
            $builder->where('agendamentos.status', $status);
        }

        return $builder->orderBy('agendamentos.data', 'DESC')
            ->orderBy('agendamentos.hora_inicio', 'ASC')
            ->findAll();
    }

    public function gerarCodigo(): string
    {
        do {
            $codigo = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
            $existe = $this->where('codigo', $codigo)->first();
        } while ($existe);

        return $codigo;
    }

    public function horarioConflita(string $data, string $horaInicio, string $horaFim, ?int $ignorarId = null): bool
    {
        $builder = $this->where('data', $data)
            ->where('status !=', 'cancelado')
            ->groupStart()
                ->where('hora_inicio <', $horaFim)
                ->where('hora_fim >', $horaInicio)
            ->groupEnd();

        if ($ignorarId) {
            $builder->where('id !=', $ignorarId);
        }

        return $builder->countAllResults() > 0;
    }
}

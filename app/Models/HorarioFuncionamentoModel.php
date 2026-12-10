<?php

namespace App\Models;

use CodeIgniter\Model;

class HorarioFuncionamentoModel extends Model
{
    protected $table         = 'horarios_funcionamento';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['dia_semana', 'hora_inicio', 'hora_fim', 'intervalo_inicio', 'intervalo_fim', 'ativo'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function todosPorDia(): array
    {
        $linhas = $this->orderBy('dia_semana', 'ASC')->findAll();
        $porDia = [];
        foreach ($linhas as $l) {
            $porDia[(int) $l['dia_semana']] = $l;
        }
        return $porDia;
    }

    public function doDia(int $diaSemana)
    {
        return $this->where('dia_semana', $diaSemana)->first();
    }
}

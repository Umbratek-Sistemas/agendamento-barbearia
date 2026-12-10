<?php

namespace App\Models;

use CodeIgniter\Model;

class BloqueioHorarioModel extends Model
{
    protected $table         = 'bloqueios_horario';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['data', 'hora_inicio', 'hora_fim', 'dia_inteiro', 'motivo'];
    protected $useTimestamps = false;

    public function doDia(string $data): array
    {
        return $this->where('data', $data)->findAll();
    }

    public function futuros(): array
    {
        return $this->where('data >=', date('Y-m-d'))->orderBy('data', 'ASC')->findAll();
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class ServicoModel extends Model
{
    protected $table            = 'servicos';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['nome', 'descricao', 'preco', 'duracao_minutos', 'ordem', 'ativo'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $validationRules = [
        'nome'            => 'required|min_length[2]|max_length[120]',
        'preco'           => 'required|decimal',
        'duracao_minutos' => 'required|integer|greater_than[0]',
    ];

    protected $validationMessages = [
        'nome' => [
            'required' => 'Informe o nome do serviço.',
        ],
        'preco' => [
            'required' => 'Informe o preço do serviço.',
            'decimal'  => 'O preço deve ser um valor numérico (ex: 35.00).',
        ],
        'duracao_minutos' => [
            'required'     => 'Informe a duração do serviço em minutos.',
            'greater_than' => 'A duração deve ser maior que zero.',
        ],
    ];

    public function ativos()
    {
        return $this->where('ativo', 1)->orderBy('ordem', 'ASC')->orderBy('nome', 'ASC')->findAll();
    }
}

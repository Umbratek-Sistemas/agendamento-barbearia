<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AgendamentoModel;
use App\Models\ServicoModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $agendamentoModel = new AgendamentoModel();
        $servicoModel     = new ServicoModel();

        $hoje = date('Y-m-d');

        $agendamentosHoje = $agendamentoModel->listaComServico($hoje);

        $pendentes = $agendamentoModel->where('status', 'pendente')->countAllResults();

        $inicioMes = date('Y-m-01');
        $fimMes    = date('Y-m-t');
        $faturamentoMes = $agendamentoModel
            ->where('status', 'concluido')
            ->where('data >=', $inicioMes)
            ->where('data <=', $fimMes)
            ->selectSum('preco')
            ->get()
            ->getRow('preco') ?? 0;

        $data = [
            'agendamentosHoje' => $agendamentosHoje,
            'totalHoje'        => count($agendamentosHoje),
            'pendentes'        => $pendentes,
            'faturamentoMes'   => $faturamentoMes,
            'totalServicos'    => count($servicoModel->ativos()),
        ];

        return view('admin/dashboard', $data);
    }
}

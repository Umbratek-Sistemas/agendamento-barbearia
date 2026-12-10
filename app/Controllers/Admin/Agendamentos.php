<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AgendamentoModel;

class Agendamentos extends BaseController
{
    protected AgendamentoModel $model;

    public function __construct()
    {
        $this->model = new AgendamentoModel();
    }

    public function index()
    {
        $data   = $this->request->getGet('data');
        $status = $this->request->getGet('status');

        return view('admin/agendamentos/index', [
            'agendamentos'  => $this->model->listaComServico($data ?: null, $status ?: null),
            'filtroData'    => $data,
            'filtroStatus'  => $status,
        ]);
    }

    public function visualizar($id)
    {
        $agendamento = $this->model->comServico($id);
        if (! $agendamento) {
            return redirect()->to(site_url('admin/agendamentos'));
        }
        return view('admin/agendamentos/visualizar', ['agendamento' => $agendamento]);
    }

    public function confirmar($id)
    {
        $this->model->update($id, ['status' => 'confirmado']);
        session()->setFlashdata('sucesso', 'Agendamento confirmado.');
        return redirect()->back();
    }

    public function cancelar($id)
    {
        $this->model->update($id, ['status' => 'cancelado']);
        session()->setFlashdata('sucesso', 'Agendamento cancelado.');
        return redirect()->back();
    }

    public function concluir($id)
    {
        $this->model->update($id, ['status' => 'concluido']);
        session()->setFlashdata('sucesso', 'Agendamento marcado como concluído.');
        return redirect()->back();
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BloqueioHorarioModel;
use App\Models\HorarioFuncionamentoModel;

class Horarios extends BaseController
{
    protected HorarioFuncionamentoModel $horarioModel;
    protected BloqueioHorarioModel $bloqueioModel;

    public function __construct()
    {
        $this->horarioModel  = new HorarioFuncionamentoModel();
        $this->bloqueioModel = new BloqueioHorarioModel();
    }

    public function index()
    {
        return view('admin/horarios/index', [
            'horarios'  => $this->horarioModel->todosPorDia(),
            'bloqueios' => $this->bloqueioModel->futuros(),
        ]);
    }

    public function salvar()
    {
        $dias = $this->request->getPost('dias'); // array indexado por dia_semana

        if (is_array($dias)) {
            foreach ($dias as $diaSemana => $config) {
                $diaSemana = (int) $diaSemana;
                $ativo = isset($config['ativo']) ? 1 : 0;

                $dados = [
                    'dia_semana'       => $diaSemana,
                    'hora_inicio'      => $config['hora_inicio'] . ':00',
                    'hora_fim'         => $config['hora_fim'] . ':00',
                    'intervalo_inicio' => ! empty($config['intervalo_inicio']) ? $config['intervalo_inicio'] . ':00' : null,
                    'intervalo_fim'    => ! empty($config['intervalo_fim']) ? $config['intervalo_fim'] . ':00' : null,
                    'ativo'            => $ativo,
                ];

                $existente = $this->horarioModel->doDia($diaSemana);
                if ($existente) {
                    $this->horarioModel->update($existente['id'], $dados);
                } else {
                    $this->horarioModel->insert($dados);
                }
            }
        }

        session()->setFlashdata('sucesso', 'Horários de funcionamento atualizados!');
        return redirect()->to(site_url('admin/horarios'));
    }

    public function bloquear()
    {
        $data = $this->request->getPost('data');
        $diaInteiro = $this->request->getPost('dia_inteiro') ? 1 : 0;
        $horaInicio = $this->request->getPost('hora_inicio');
        $horaFim    = $this->request->getPost('hora_fim');
        $motivo     = trim((string) $this->request->getPost('motivo'));

        $this->bloqueioModel->insert([
            'data'        => $data,
            'hora_inicio' => $diaInteiro ? null : ($horaInicio ? $horaInicio . ':00' : null),
            'hora_fim'    => $diaInteiro ? null : ($horaFim ? $horaFim . ':00' : null),
            'dia_inteiro' => $diaInteiro,
            'motivo'      => $motivo ?: null,
        ]);

        session()->setFlashdata('sucesso', 'Bloqueio adicionado!');
        return redirect()->to(site_url('admin/horarios'));
    }

    public function removerBloqueio($id)
    {
        $this->bloqueioModel->delete($id);
        session()->setFlashdata('sucesso', 'Bloqueio removido.');
        return redirect()->to(site_url('admin/horarios'));
    }
}

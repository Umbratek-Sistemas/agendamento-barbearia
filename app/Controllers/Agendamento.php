<?php

namespace App\Controllers;

use App\Libraries\AgendaService;
use App\Models\AgendamentoModel;
use App\Models\ServicoModel;

class Agendamento extends BaseController
{
    protected ServicoModel $servicoModel;
    protected AgendamentoModel $agendamentoModel;
    protected AgendaService $agendaService;

    public function __construct()
    {
        $this->servicoModel     = new ServicoModel();
        $this->agendamentoModel = new AgendamentoModel();
        $this->agendaService    = new AgendaService();
    }

    /**
     * Pagina publica principal: wizard de agendamento (SPA simples com JS puro).
     */
    public function index()
    {
        $data = [
            'servicos'   => $this->servicoModel->ativos(),
            'nomeLoja'   => env('barbearia.nome', 'Barbearia'),
            'whatsapp'   => env('barbearia.whatsapp', ''),
        ];

        return view('publico/agendar', $data);
    }

    /**
     * AJAX: retorna horarios disponiveis para um servico + data.
     */
    public function horariosDisponiveis()
    {
        $servicoId = (int) $this->request->getGet('servico_id');
        $data      = $this->request->getGet('data');

        if (! $servicoId || ! $data) {
            return $this->response->setJSON(['sucesso' => false, 'mensagem' => 'Parâmetros inválidos.']);
        }

        $servico = $this->servicoModel->find($servicoId);
        if (! $servico || (int) $servico['ativo'] !== 1) {
            return $this->response->setJSON(['sucesso' => false, 'mensagem' => 'Serviço não encontrado.']);
        }

        $horarios = $this->agendaService->horariosDisponiveis($data, (int) $servico['duracao_minutos']);

        return $this->response->setJSON([
            'sucesso'  => true,
            'aberto'   => $this->agendaService->diaEstaAberto($data),
            'horarios' => $horarios,
        ]);
    }

    /**
     * Confirma o agendamento (grava no banco) apos o cliente preencher seus dados.
     */
    public function confirmar()
    {
        $servicoId  = (int) $this->request->getPost('servico_id');
        $data       = $this->request->getPost('data');
        $horaInicio = $this->request->getPost('hora');
        $nome       = trim((string) $this->request->getPost('nome'));
        $telefone   = trim((string) $this->request->getPost('telefone'));
        $email      = trim((string) $this->request->getPost('email'));
        $obs        = trim((string) $this->request->getPost('observacoes'));

        $servico = $this->servicoModel->find($servicoId);
        if (! $servico || (int) $servico['ativo'] !== 1) {
            return $this->response->setJSON(['sucesso' => false, 'mensagem' => 'Serviço inválido.']);
        }

        $horaFim = date('H:i:s', strtotime($horaInicio) + ((int) $servico['duracao_minutos'] * 60));

        // Revalida disponibilidade no momento da confirmacao (evita corrida entre 2 clientes)
        if ($this->agendamentoModel->horarioConflita($data, $horaInicio . ':00', $horaFim)) {
            return $this->response->setJSON(['sucesso' => false, 'mensagem' => 'Esse horário acabou de ser reservado. Escolha outro horário.']);
        }

        $horariosDoDia = $this->agendaService->horariosDisponiveis($data, (int) $servico['duracao_minutos']);
        if (! in_array($horaInicio, $horariosDoDia, true)) {
            return $this->response->setJSON(['sucesso' => false, 'mensagem' => 'Horário indisponível. Escolha outro horário.']);
        }

        $payload = [
            'servico_id'       => $servicoId,
            'cliente_nome'     => $nome,
            'cliente_telefone' => $telefone,
            'cliente_email'    => $email ?: null,
            'data'             => $data,
            'hora_inicio'      => $horaInicio . ':00',
            'hora_fim'         => $horaFim,
            'preco'            => $servico['preco'],
            'status'           => 'pendente',
            'observacoes'      => $obs ?: null,
            'codigo'           => $this->agendamentoModel->gerarCodigo(),
        ];

        if (! $this->agendamentoModel->save($payload)) {
            return $this->response->setJSON([
                'sucesso'  => false,
                'mensagem' => 'Verifique os dados informados.',
                'erros'    => $this->agendamentoModel->errors(),
            ]);
        }

        $id = $this->agendamentoModel->getInsertID();
        $agendamento = $this->agendamentoModel->comServico($id);

        // Envio de e-mail de confirmacao (nao bloqueia o fluxo se falhar)
        if (! empty($agendamento['cliente_email'])) {
            $this->enviarEmailConfirmacao($agendamento);
        }

        return $this->response->setJSON([
            'sucesso' => true,
            'codigo'  => $agendamento['codigo'],
            'id'      => $id,
        ]);
    }

    /**
     * Pagina de sucesso, exibida apos confirmar (busca por codigo).
     */
    public function sucesso(string $codigo)
    {
        $agendamento = $this->agendamentoModel
            ->select('agendamentos.*, servicos.nome as servico_nome')
            ->join('servicos', 'servicos.id = agendamentos.servico_id')
            ->where('codigo', $codigo)
            ->first();

        if (! $agendamento) {
            return redirect()->to(site_url('/'));
        }

        return view('publico/sucesso', [
            'agendamento' => $agendamento,
            'whatsapp'    => env('barbearia.whatsapp', ''),
            'nomeLoja'    => env('barbearia.nome', 'Barbearia'),
        ]);
    }

    protected function enviarEmailConfirmacao(array $agendamento): void
    {
        try {
            $email = \Config\Services::email();
            $email->setTo($agendamento['cliente_email']);
            $email->setFrom('nao-responda@' . parse_url(site_url(), PHP_URL_HOST), env('barbearia.nome', 'Barbearia'));
            $email->setSubject('Agendamento confirmado - ' . env('barbearia.nome', 'Barbearia'));

            $mensagem = view('emails/confirmacao', ['agendamento' => $agendamento, 'nomeLoja' => env('barbearia.nome', 'Barbearia')]);
            $email->setMessage($mensagem);
            $email->send();
        } catch (\Throwable $e) {
            log_message('error', 'Falha ao enviar e-mail de confirmação: ' . $e->getMessage());
        }
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServicoModel;

class Servicos extends BaseController
{
    protected ServicoModel $model;

    public function __construct()
    {
        $this->model = new ServicoModel();
    }

    public function index()
    {
        return view('admin/servicos/index', [
            'servicos' => $this->model->orderBy('ordem', 'ASC')->orderBy('nome', 'ASC')->findAll(),
        ]);
    }

    public function novo()
    {
        return view('admin/servicos/form', ['servico' => null]);
    }

    public function criar()
    {
        $dados = $this->dadosFormulario();

        if (! $this->model->save($dados)) {
            return redirect()->to(site_url('admin/servicos/novo'))->withInput()->with('erros', $this->model->errors());
        }

        session()->setFlashdata('sucesso', 'Serviço cadastrado com sucesso!');
        return redirect()->to(site_url('admin/servicos'));
    }

    public function editar($id)
    {
        $servico = $this->model->find($id);
        if (! $servico) {
            return redirect()->to(site_url('admin/servicos'));
        }
        return view('admin/servicos/form', ['servico' => $servico]);
    }

    public function atualizar($id)
    {
        $servico = $this->model->find($id);
        if (! $servico) {
            return redirect()->to(site_url('admin/servicos'));
        }

        $dados = $this->dadosFormulario();

        if (! $this->model->update($id, $dados)) {
            return redirect()->to(site_url('admin/servicos/editar/' . $id))->withInput()->with('erros', $this->model->errors());
        }

        session()->setFlashdata('sucesso', 'Serviço atualizado com sucesso!');
        return redirect()->to(site_url('admin/servicos'));
    }

    public function excluir($id)
    {
        $this->model->delete($id);
        session()->setFlashdata('sucesso', 'Serviço removido.');
        return redirect()->to(site_url('admin/servicos'));
    }

    public function alternarStatus($id)
    {
        $servico = $this->model->find($id);
        if ($servico) {
            $this->model->update($id, ['ativo' => $servico['ativo'] ? 0 : 1]);
        }
        return redirect()->to(site_url('admin/servicos'));
    }

    protected function dadosFormulario(): array
    {
        $preco = (string) $this->request->getPost('preco');
        $preco = str_replace(',', '.', $preco);

        return [
            'nome'            => trim((string) $this->request->getPost('nome')),
            'descricao'       => trim((string) $this->request->getPost('descricao')) ?: null,
            'preco'           => $preco,
            'duracao_minutos' => (int) $this->request->getPost('duracao_minutos'),
            'ordem'           => (int) $this->request->getPost('ordem'),
            'ativo'           => $this->request->getPost('ativo') ? 1 : 0,
        ];
    }
}

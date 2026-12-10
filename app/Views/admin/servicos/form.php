<?php
$tituloPagina = $servico ? 'Editar Serviço' : 'Novo Serviço';
$acao = $servico ? site_url('admin/servicos/atualizar/' . $servico['id']) : site_url('admin/servicos/criar');
?>
<?= view('admin/_layout_topo', ['tituloPagina' => $tituloPagina]) ?>

<h4 class="mb-3"><?= $tituloPagina ?></h4>

<?php if (session()->getFlashdata('erros')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('erros') as $erro): ?>
                <li><?= esc($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card card-metrica">
    <div class="card-body">
        <?= form_open($acao) ?>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Nome do serviço *</label>
                    <input type="text" name="nome" class="form-control" required
                           value="<?= old('nome', $servico['nome'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ordem de exibição</label>
                    <input type="number" name="ordem" class="form-control" value="<?= old('ordem', $servico['ordem'] ?? 0) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Preço (R$) *</label>
                    <input type="text" name="preco" class="form-control" required
                           value="<?= old('preco', isset($servico['preco']) ? number_format($servico['preco'], 2, '.', '') : '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Duração (minutos) *</label>
                    <input type="number" name="duracao_minutos" class="form-control" required min="5" step="5"
                           value="<?= old('duracao_minutos', $servico['duracao_minutos'] ?? 30) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label d-block">Status</label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="ativo" id="ativo"
                            <?= (old('ativo', $servico['ativo'] ?? 1)) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="ativo">Ativo (visível para clientes)</label>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Descrição (opcional)</label>
                    <textarea name="descricao" class="form-control" rows="2"><?= old('descricao', $servico['descricao'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-dark">Salvar</button>
                <a href="<?= site_url('admin/servicos') ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        <?= form_close() ?>
    </div>
</div>

<?= view('admin/_layout_rodape') ?>

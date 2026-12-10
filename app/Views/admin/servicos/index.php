<?php $tituloPagina = 'Serviços'; ?>
<?= view('admin/_layout_topo', ['tituloPagina' => $tituloPagina]) ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Serviços</h4>
    <a href="<?= site_url('admin/servicos/novo') ?>" class="btn btn-dark"><i class="fa-solid fa-plus me-1"></i> Novo serviço</a>
</div>

<div class="card card-metrica">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Ordem</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Duração</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($servicos as $s): ?>
                    <tr>
                        <td><?= $s['ordem'] ?></td>
                        <td><?= esc($s['nome']) ?></td>
                        <td>R$ <?= number_format($s['preco'], 2, ',', '.') ?></td>
                        <td><?= $s['duracao_minutos'] ?> min</td>
                        <td>
                            <?php if ($s['ativo']): ?>
                                <span class="badge bg-success">Ativo</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inativo</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="<?= site_url('admin/servicos/editar/' . $s['id']) ?>" class="btn btn-sm btn-outline-dark"><i class="fa-solid fa-pen"></i></a>

                            <?= form_open('admin/servicos/status/' . $s['id'], ['class' => 'd-inline']) ?>
                                <button class="btn btn-sm btn-outline-secondary" title="Ativar/Desativar"><i class="fa-solid fa-toggle-on"></i></button>
                            <?= form_close() ?>

                            <?= form_open('admin/servicos/excluir/' . $s['id'], ['class' => 'd-inline', 'onsubmit' => "return confirm('Excluir este serviço?');"]) ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            <?= form_close() ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($servicos)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-3">Nenhum serviço cadastrado.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('admin/_layout_rodape') ?>

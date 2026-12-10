<?php $tituloPagina = 'Agendamentos'; ?>
<?= view('admin/_layout_topo', ['tituloPagina' => $tituloPagina]) ?>

<h4 class="mb-3">Agendamentos</h4>

<div class="card card-metrica mb-3">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Data</label>
                <input type="date" name="data" class="form-control" value="<?= esc($filtroData) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">Todos</option>
                    <?php foreach (['pendente', 'confirmado', 'cancelado', 'concluido'] as $st): ?>
                        <option value="<?= $st ?>" <?= $filtroStatus === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-dark" type="submit">Filtrar</button>
                <a href="<?= site_url('admin/agendamentos') ?>" class="btn btn-outline-secondary">Limpar</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-metrica">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Data</th><th>Horário</th><th>Cliente</th><th>Serviço</th><th>Valor</th><th>Status</th><th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($agendamentos as $a): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($a['data'])) ?></td>
                        <td><?= substr($a['hora_inicio'], 0, 5) ?></td>
                        <td><?= esc($a['cliente_nome']) ?><br><small class="text-muted"><?= esc($a['cliente_telefone']) ?></small></td>
                        <td><?= esc($a['servico_nome']) ?></td>
                        <td>R$ <?= number_format($a['preco'], 2, ',', '.') ?></td>
                        <td><span class="badge badge-status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
                        <td class="text-end">
                            <a href="<?= site_url('admin/agendamentos/ver/' . $a['id']) ?>" class="btn btn-sm btn-outline-dark">Ver</a>

                            <?php if ($a['status'] === 'pendente'): ?>
                                <?= form_open('admin/agendamentos/confirmar/' . $a['id'], ['class' => 'd-inline']) ?>
                                    <button class="btn btn-sm btn-outline-success" title="Confirmar"><i class="fa-solid fa-check"></i></button>
                                <?= form_close() ?>
                            <?php endif; ?>

                            <?php if (in_array($a['status'], ['pendente', 'confirmado'], true)): ?>
                                <?= form_open('admin/agendamentos/cancelar/' . $a['id'], ['class' => 'd-inline', 'onsubmit' => "return confirm('Cancelar este agendamento?');"]) ?>
                                    <button class="btn btn-sm btn-outline-danger" title="Cancelar"><i class="fa-solid fa-xmark"></i></button>
                                <?= form_close() ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($agendamentos)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-3">Nenhum agendamento encontrado.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('admin/_layout_rodape') ?>

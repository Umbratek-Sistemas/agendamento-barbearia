<?php $tituloPagina = 'Dashboard'; ?>
<?= view('admin/_layout_topo', ['tituloPagina' => $tituloPagina]) ?>

<h4 class="mb-4">Olá! Aqui está o resumo de hoje.</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card card-metrica">
            <div class="card-body">
                <div class="text-muted small">Agendamentos hoje</div>
                <div class="fs-3 fw-bold"><?= $totalHoje ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-metrica">
            <div class="card-body">
                <div class="text-muted small">Pendentes de confirmação</div>
                <div class="fs-3 fw-bold text-warning"><?= $pendentes ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-metrica">
            <div class="card-body">
                <div class="text-muted small">Faturamento do mês (concluídos)</div>
                <div class="fs-3 fw-bold text-success">R$ <?= number_format($faturamentoMes, 2, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-metrica">
            <div class="card-body">
                <div class="text-muted small">Serviços ativos</div>
                <div class="fs-3 fw-bold"><?= $totalServicos ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card card-metrica">
    <div class="card-body">
        <h6 class="mb-3">Agendamentos de hoje</h6>
        <?php if (empty($agendamentosHoje)): ?>
            <p class="text-muted mb-0">Nenhum agendamento para hoje.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Horário</th><th>Cliente</th><th>Serviço</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($agendamentosHoje as $a): ?>
                    <tr>
                        <td><?= substr($a['hora_inicio'], 0, 5) ?></td>
                        <td><?= esc($a['cliente_nome']) ?></td>
                        <td><?= esc($a['servico_nome']) ?></td>
                        <td><span class="badge badge-status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
                        <td class="text-end"><a href="<?= site_url('admin/agendamentos/ver/' . $a['id']) ?>" class="btn btn-sm btn-outline-dark">Ver</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= view('admin/_layout_rodape') ?>

<?php $tituloPagina = 'Detalhes do Agendamento'; ?>
<?= view('admin/_layout_topo', ['tituloPagina' => $tituloPagina]) ?>

<a href="<?= site_url('admin/agendamentos') ?>" class="btn btn-sm btn-outline-secondary mb-3"><i class="fa-solid fa-arrow-left me-1"></i> Voltar</a>

<div class="card card-metrica" style="max-width:560px;">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <h5 class="mb-0">Agendamento #<?= esc($agendamento['codigo']) ?></h5>
            <span class="badge badge-status-<?= $agendamento['status'] ?> fs-6"><?= ucfirst($agendamento['status']) ?></span>
        </div>

        <table class="table">
            <tr><th class="text-muted fw-normal">Cliente</th><td><?= esc($agendamento['cliente_nome']) ?></td></tr>
            <tr><th class="text-muted fw-normal">Telefone</th><td><?= esc($agendamento['cliente_telefone']) ?></td></tr>
            <tr><th class="text-muted fw-normal">E-mail</th><td><?= esc($agendamento['cliente_email'] ?: '-') ?></td></tr>
            <tr><th class="text-muted fw-normal">Serviço</th><td><?= esc($agendamento['servico_nome']) ?></td></tr>
            <tr><th class="text-muted fw-normal">Data</th><td><?= date('d/m/Y', strtotime($agendamento['data'])) ?></td></tr>
            <tr><th class="text-muted fw-normal">Horário</th><td><?= substr($agendamento['hora_inicio'], 0, 5) ?> às <?= substr($agendamento['hora_fim'], 0, 5) ?></td></tr>
            <tr><th class="text-muted fw-normal">Valor</th><td>R$ <?= number_format($agendamento['preco'], 2, ',', '.') ?></td></tr>
            <tr><th class="text-muted fw-normal">Observações</th><td><?= esc($agendamento['observacoes'] ?: '-') ?></td></tr>
        </table>

        <div class="d-flex gap-2 flex-wrap">
            <?php if ($agendamento['status'] === 'pendente'): ?>
                <?= form_open('admin/agendamentos/confirmar/' . $agendamento['id']) ?>
                    <button class="btn btn-success"><i class="fa-solid fa-check me-1"></i> Confirmar</button>
                <?= form_close() ?>
            <?php endif; ?>

            <?php if ($agendamento['status'] === 'confirmado'): ?>
                <?= form_open('admin/agendamentos/concluir/' . $agendamento['id']) ?>
                    <button class="btn btn-secondary"><i class="fa-solid fa-flag-checkered me-1"></i> Marcar como concluído</button>
                <?= form_close() ?>
            <?php endif; ?>

            <?php if (in_array($agendamento['status'], ['pendente', 'confirmado'], true)): ?>
                <?= form_open('admin/agendamentos/cancelar/' . $agendamento['id'], ['onsubmit' => "return confirm('Cancelar este agendamento?');"]) ?>
                    <button class="btn btn-outline-danger"><i class="fa-solid fa-xmark me-1"></i> Cancelar</button>
                <?= form_close() ?>
            <?php endif; ?>

            <?php if (! empty($agendamento['cliente_telefone'])): ?>
                <a class="btn btn-outline-success" target="_blank"
                   href="https://wa.me/55<?= preg_replace('/\D/', '', $agendamento['cliente_telefone']) ?>">
                    <i class="fa-brands fa-whatsapp me-1"></i> WhatsApp
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= view('admin/_layout_rodape') ?>

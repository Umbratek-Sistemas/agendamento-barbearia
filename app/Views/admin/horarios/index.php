<?php
$tituloPagina = 'Horários de Funcionamento';
$nomesDias = [0 => 'Domingo', 1 => 'Segunda-feira', 2 => 'Terça-feira', 3 => 'Quarta-feira', 4 => 'Quinta-feira', 5 => 'Sexta-feira', 6 => 'Sábado'];
?>
<?= view('admin/_layout_topo', ['tituloPagina' => $tituloPagina]) ?>

<h4 class="mb-3">Horários de Funcionamento</h4>

<div class="card card-metrica mb-4">
    <div class="card-body">
        <p class="text-muted small">Defina os horários de atendimento de cada dia da semana. Desmarque "Aberto" para fechar o dia inteiro. O intervalo (opcional) pode ser usado para o horário de almoço.</p>
        <?= form_open('admin/horarios/salvar') ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Dia</th>
                            <th>Aberto</th>
                            <th>Abre</th>
                            <th>Fecha</th>
                            <th>Intervalo início</th>
                            <th>Intervalo fim</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($nomesDias as $dia => $nome): ?>
                        <?php $h = $horarios[$dia] ?? null; ?>
                        <tr>
                            <td class="fw-semibold"><?= $nome ?></td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="dias[<?= $dia ?>][ativo]"
                                        <?= ($h && $h['ativo']) ? 'checked' : '' ?>>
                                </div>
                            </td>
                            <td><input type="time" class="form-control form-control-sm" name="dias[<?= $dia ?>][hora_inicio]" value="<?= $h ? substr($h['hora_inicio'], 0, 5) : '09:00' ?>"></td>
                            <td><input type="time" class="form-control form-control-sm" name="dias[<?= $dia ?>][hora_fim]" value="<?= $h ? substr($h['hora_fim'], 0, 5) : '18:00' ?>"></td>
                            <td><input type="time" class="form-control form-control-sm" name="dias[<?= $dia ?>][intervalo_inicio]" value="<?= ($h && $h['intervalo_inicio']) ? substr($h['intervalo_inicio'], 0, 5) : '' ?>"></td>
                            <td><input type="time" class="form-control form-control-sm" name="dias[<?= $dia ?>][intervalo_fim]" value="<?= ($h && $h['intervalo_fim']) ? substr($h['intervalo_fim'], 0, 5) : '' ?>"></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-dark">Salvar horários</button>
        <?= form_close() ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card card-metrica">
            <div class="card-body">
                <h6 class="mb-3">Bloquear data / feriado</h6>
                <?= form_open('admin/horarios/bloquear') ?>
                    <div class="mb-2">
                        <label class="form-label">Data</label>
                        <input type="date" name="data" class="form-control" required>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="dia_inteiro" id="diaInteiro" checked onclick="document.getElementById('horasBloqueio').classList.toggle('d-none', this.checked)">
                        <label class="form-check-label" for="diaInteiro">Bloquear o dia inteiro</label>
                    </div>
                    <div id="horasBloqueio" class="d-none row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Das</label>
                            <input type="time" name="hora_inicio" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Até</label>
                            <input type="time" name="hora_fim" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motivo (opcional)</label>
                        <input type="text" name="motivo" class="form-control" placeholder="Ex: Feriado, folga...">
                    </div>
                    <button type="submit" class="btn btn-dark">Adicionar bloqueio</button>
                <?= form_close() ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-metrica">
            <div class="card-body">
                <h6 class="mb-3">Próximos bloqueios</h6>
                <?php if (empty($bloqueios)): ?>
                    <p class="text-muted small mb-0">Nenhum bloqueio cadastrado.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                    <?php foreach ($bloqueios as $b): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <strong><?= date('d/m/Y', strtotime($b['data'])) ?></strong>
                                <?php if ($b['dia_inteiro']): ?>
                                    <span class="badge bg-danger ms-1">Dia inteiro</span>
                                <?php else: ?>
                                    <span class="text-muted small ms-1"><?= substr($b['hora_inicio'], 0, 5) ?> - <?= substr($b['hora_fim'], 0, 5) ?></span>
                                <?php endif; ?>
                                <?php if ($b['motivo']): ?><div class="small text-muted"><?= esc($b['motivo']) ?></div><?php endif; ?>
                            </div>
                            <?= form_open('admin/horarios/bloqueio/excluir/' . $b['id'], ['onsubmit' => "return confirm('Remover bloqueio?');"]) ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            <?= form_close() ?>
                        </li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= view('admin/_layout_rodape') ?>

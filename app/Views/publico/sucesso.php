<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agendamento confirmado - <?= esc($nomeLoja) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<style>
    body{ background:#f4f3f0; font-family:'Segoe UI', system-ui, sans-serif; }
    .card-sucesso{ max-width:520px; margin:4rem auto; border:none; border-radius:14px; box-shadow:0 10px 30px rgba(0,0,0,.12); }
    .icone-check{ font-size:3.5rem; color:#2e8b57; }
    .linha{ display:flex; justify-content:space-between; padding:.5rem 0; border-bottom:1px dashed #e5e5e5; }
    .linha:last-child{ border-bottom:none; }
</style>
</head>
<body>
<div class="card card-sucesso">
    <div class="card-body p-4 text-center">
        <i class="fa-solid fa-circle-check icone-check"></i>
        <h4 class="mt-3">Agendamento realizado!</h4>
        <p class="text-muted">Seu horário foi reservado. Aguarde a confirmação da barbearia.</p>

        <div class="text-start mt-4">
            <div class="linha"><span>Código</span><strong>#<?= esc($agendamento['codigo']) ?></strong></div>
            <div class="linha"><span>Serviço</span><strong><?= esc($agendamento['servico_nome']) ?></strong></div>
            <div class="linha"><span>Data</span><strong><?= date('d/m/Y', strtotime($agendamento['data'])) ?></strong></div>
            <div class="linha"><span>Horário</span><strong><?= substr($agendamento['hora_inicio'], 0, 5) ?></strong></div>
            <div class="linha"><span>Valor</span><strong>R$ <?= number_format($agendamento['preco'], 2, ',', '.') ?></strong></div>
            <div class="linha">
                <span>Status</span>
                <span class="badge bg-warning text-dark">Pendente de confirmação</span>
            </div>
        </div>

        <?php if (! empty($whatsapp)): ?>
        <a class="btn btn-success w-100 mt-4"
           target="_blank"
           href="https://wa.me/<?= esc($whatsapp) ?>?text=<?= rawurlencode('Olá! Acabei de agendar o serviço "' . $agendamento['servico_nome'] . '" para ' . date('d/m/Y', strtotime($agendamento['data'])) . ' às ' . substr($agendamento['hora_inicio'], 0, 5) . '. Código: ' . $agendamento['codigo']) ?>">
            <i class="fa-brands fa-whatsapp me-1"></i> Confirmar via WhatsApp
        </a>
        <?php endif; ?>

        <a href="<?= site_url() ?>" class="btn btn-outline-secondary w-100 mt-2">Voltar ao início</a>
    </div>
</div>
</body>
</html>

<div style="font-family: Arial, sans-serif; max-width:520px; margin:0 auto; color:#333;">
    <div style="background:#1a1a1a; color:#fff; padding:20px; text-align:center; border-radius:8px 8px 0 0;">
        <h2 style="margin:0;"><?= esc($nomeLoja) ?></h2>
    </div>
    <div style="border:1px solid #eee; border-top:none; padding:24px; border-radius:0 0 8px 8px;">
        <p>Olá, <strong><?= esc($agendamento['cliente_nome']) ?></strong>!</p>
        <p>Seu agendamento foi recebido com sucesso e está <strong>pendente de confirmação</strong>.</p>

        <table style="width:100%; border-collapse:collapse; margin:16px 0;">
            <tr><td style="padding:6px 0; color:#777;">Código</td><td style="padding:6px 0; text-align:right;"><strong>#<?= esc($agendamento['codigo']) ?></strong></td></tr>
            <tr><td style="padding:6px 0; color:#777;">Serviço</td><td style="padding:6px 0; text-align:right;"><strong><?= esc($agendamento['servico_nome']) ?></strong></td></tr>
            <tr><td style="padding:6px 0; color:#777;">Data</td><td style="padding:6px 0; text-align:right;"><strong><?= date('d/m/Y', strtotime($agendamento['data'])) ?></strong></td></tr>
            <tr><td style="padding:6px 0; color:#777;">Horário</td><td style="padding:6px 0; text-align:right;"><strong><?= substr($agendamento['hora_inicio'], 0, 5) ?></strong></td></tr>
            <tr><td style="padding:6px 0; color:#777;">Valor</td><td style="padding:6px 0; text-align:right;"><strong>R$ <?= number_format($agendamento['preco'], 2, ',', '.') ?></strong></td></tr>
        </table>

        <p style="font-size:13px; color:#888;">Caso precise remarcar ou cancelar, entre em contato diretamente com a barbearia.</p>
    </div>
</div>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($nomeLoja) ?> - Agende seu horário</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<style>
    :root{
        --cor-primaria:#1a1a1a;
        --cor-destaque:#c9a24b;
    }
    body{
        background:#f4f3f0;
        font-family:'Segoe UI', system-ui, sans-serif;
    }
    .topo-barbearia{
        background:linear-gradient(135deg,var(--cor-primaria) 0%,#333 100%);
        color:#fff;
        padding:2.2rem 1rem;
    }
    .topo-barbearia h1{
        font-weight:700;
        letter-spacing:.5px;
    }
    .card-wizard{
        max-width:720px;
        margin:-2.5rem auto 2rem auto;
        border:none;
        border-radius:14px;
        box-shadow:0 10px 30px rgba(0,0,0,.12);
        overflow:hidden;
    }
    .passos{
        display:flex;
        justify-content:space-between;
        padding:1.1rem 1.5rem 0 1.5rem;
    }
    .passo{
        flex:1;
        text-align:center;
        font-size:.8rem;
        color:#999;
        position:relative;
        padding-bottom:1rem;
    }
    .passo .bolinha{
        width:28px;height:28px;border-radius:50%;
        background:#e9e9e9;color:#888;
        display:flex;align-items:center;justify-content:center;
        margin:0 auto .3rem auto;font-weight:600;font-size:.85rem;
    }
    .passo.ativo .bolinha, .passo.concluido .bolinha{
        background:var(--cor-destaque);color:#fff;
    }
    .passo.ativo{ color:var(--cor-primaria); font-weight:600; }
    .servico-item{
        border:1px solid #e5e5e5;border-radius:10px;padding:.9rem 1.1rem;margin-bottom:.6rem;
        cursor:pointer;transition:.15s;display:flex;justify-content:space-between;align-items:center;
    }
    .servico-item:hover{ border-color:var(--cor-destaque); background:#fffaf0; }
    .servico-item.selecionado{ border-color:var(--cor-destaque); background:#fdf6e6; box-shadow:0 0 0 2px var(--cor-destaque) inset; }
    .servico-item .preco{ font-weight:700; color:var(--cor-primaria); }
    .servico-item .duracao{ font-size:.78rem; color:#999; }
    .horario-btn{
        border:1px solid #ddd;background:#fff;border-radius:8px;padding:.5rem .3rem;
        font-size:.9rem;cursor:pointer;transition:.15s;
    }
    .horario-btn:hover{ border-color:var(--cor-destaque); }
    .horario-btn.selecionado{ background:var(--cor-primaria); color:#fff;border-color:var(--cor-primaria); }
    .btn-primario{
        background:var(--cor-primaria);border-color:var(--cor-primaria);
    }
    .btn-primario:hover{ background:#000;border-color:#000; }
    .resumo-box{ background:#f8f7f4;border-radius:10px;padding:1rem 1.2rem; }
    .spinner-wrap{ min-height:80px; }
</style>
</head>
<body>

<div class="topo-barbearia text-center">
    <h1><i class="fa-solid fa-scissors me-2"></i><?= esc($nomeLoja) ?></h1>
    <p class="mb-0 opacity-75">Agende seu horário em poucos cliques</p>
</div>

<div class="card card-wizard">
    <div class="passos">
        <div class="passo ativo" data-passo-indicador="1"><div class="bolinha">1</div>Serviço</div>
        <div class="passo" data-passo-indicador="2"><div class="bolinha">2</div>Data/Hora</div>
        <div class="passo" data-passo-indicador="3"><div class="bolinha">3</div>Seus dados</div>
        <div class="passo" data-passo-indicador="4"><div class="bolinha">4</div>Confirmação</div>
    </div>

    <div class="card-body p-4">

        <!-- PASSO 1: SERVICO -->
        <div class="etapa" data-etapa="1">
            <h5 class="mb-3">Escolha o serviço</h5>
            <div id="lista-servicos">
                <?php foreach ($servicos as $s): ?>
                <div class="servico-item" data-id="<?= $s['id'] ?>" data-nome="<?= esc($s['nome']) ?>" data-preco="<?= $s['preco'] ?>" data-duracao="<?= $s['duracao_minutos'] ?>">
                    <div>
                        <div class="fw-semibold"><?= esc($s['nome']) ?></div>
                        <div class="duracao"><i class="fa-regular fa-clock"></i> <?= $s['duracao_minutos'] ?> min</div>
                    </div>
                    <div class="preco">R$ <?= number_format($s['preco'], 2, ',', '.') ?></div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($servicos)): ?>
                    <p class="text-muted">Nenhum serviço disponível no momento.</p>
                <?php endif; ?>
            </div>
            <div class="text-end mt-3">
                <button class="btn btn-primario text-white" id="btn-ir-passo2" disabled>Continuar <i class="fa-solid fa-arrow-right ms-1"></i></button>
            </div>
        </div>

        <!-- PASSO 2: DATA / HORA -->
        <div class="etapa d-none" data-etapa="2">
            <h5 class="mb-3">Escolha a data e o horário</h5>
            <div class="mb-3">
                <label class="form-label">Data</label>
                <input type="date" class="form-control" id="input-data">
            </div>
            <div id="area-horarios">
                <p class="text-muted small">Selecione uma data para ver os horários disponíveis.</p>
            </div>
            <div class="d-flex justify-content-between mt-3">
                <button class="btn btn-outline-secondary" id="btn-voltar-1"><i class="fa-solid fa-arrow-left me-1"></i> Voltar</button>
                <button class="btn btn-primario text-white" id="btn-ir-passo3" disabled>Continuar <i class="fa-solid fa-arrow-right ms-1"></i></button>
            </div>
        </div>

        <!-- PASSO 3: DADOS DO CLIENTE -->
        <div class="etapa d-none" data-etapa="3">
            <h5 class="mb-3">Seus dados</h5>
            <div class="resumo-box mb-3" id="resumo-passo3"></div>
            <div class="mb-3">
                <label class="form-label">Nome completo *</label>
                <input type="text" class="form-control" id="input-nome" required>
            </div>
            <div class="mb-3">
                <label class="form-label">WhatsApp / Telefone *</label>
                <input type="text" class="form-control" id="input-telefone" placeholder="(13) 99999-9999" required>
            </div>
            <div class="mb-3">
                <label class="form-label">E-mail (opcional, para receber a confirmação)</label>
                <input type="email" class="form-control" id="input-email">
            </div>
            <div class="mb-3">
                <label class="form-label">Observações (opcional)</label>
                <textarea class="form-control" id="input-observacoes" rows="2"></textarea>
            </div>
            <div id="alerta-erro" class="alert alert-danger d-none"></div>
            <div class="d-flex justify-content-between mt-3">
                <button class="btn btn-outline-secondary" id="btn-voltar-2"><i class="fa-solid fa-arrow-left me-1"></i> Voltar</button>
                <button class="btn btn-primario text-white" id="btn-confirmar">Confirmar agendamento <i class="fa-solid fa-check ms-1"></i></button>
            </div>
        </div>

        <!-- PASSO 4: LOADING / REDIRECIONA -->
        <div class="etapa d-none text-center py-5" data-etapa="4">
            <div class="spinner-wrap">
                <div class="spinner-border text-dark" role="status"></div>
                <p class="mt-3 text-muted">Confirmando seu agendamento...</p>
            </div>
        </div>

    </div>
</div>

<footer class="text-center text-muted small pb-4">
    &copy; <?= date('Y') ?> <?= esc($nomeLoja) ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const BASE_URL = <?= json_encode(rtrim(site_url("/"), "/") . "/") ?>;
    const CSRF_NAME = <?= json_encode(csrf_token()) ?>;
    const CSRF_HASH = <?= json_encode(csrf_hash()) ?>;

    let estado = {
        servicoId: null,
        servicoNome: null,
        servicoPreco: null,
        servicoDuracao: null,
        data: null,
        hora: null,
    };

    const $ = (sel) => document.querySelector(sel);
    const $$ = (sel) => document.querySelectorAll(sel);

    function irParaEtapa(n) {
        $$('.etapa').forEach(el => el.classList.add('d-none'));
        $(`.etapa[data-etapa="${n}"]`).classList.remove('d-none');

        $$('.passo').forEach(el => {
            const p = parseInt(el.dataset.passoIndicador, 10);
            el.classList.remove('ativo', 'concluido');
            if (p === n) el.classList.add('ativo');
            if (p < n) el.classList.add('concluido');
        });
    }

    // ---------- PASSO 1 ----------
    $$('.servico-item').forEach(item => {
        item.addEventListener('click', () => {
            $$('.servico-item').forEach(i => i.classList.remove('selecionado'));
            item.classList.add('selecionado');
            estado.servicoId = item.dataset.id;
            estado.servicoNome = item.dataset.nome;
            estado.servicoPreco = item.dataset.preco;
            estado.servicoDuracao = item.dataset.duracao;
            $('#btn-ir-passo2').disabled = false;
        });
    });

    $('#btn-ir-passo2').addEventListener('click', () => irParaEtapa(2));
    $('#btn-voltar-1').addEventListener('click', () => irParaEtapa(1));
    $('#btn-voltar-2').addEventListener('click', () => irParaEtapa(2));

    // ---------- PASSO 2 ----------
    const inputData = $('#input-data');
    const hoje = new Date();
    const isoHoje = hoje.toISOString().split('T')[0];
    inputData.setAttribute('min', isoHoje);

    inputData.addEventListener('change', () => {
        estado.data = inputData.value;
        estado.hora = null;
        $('#btn-ir-passo3').disabled = true;
        buscarHorarios();
    });

    async function buscarHorarios() {
        const area = $('#area-horarios');
        if (!estado.data || !estado.servicoId) return;

        area.innerHTML = '<p class="text-muted small"><i class="fa-solid fa-spinner fa-spin"></i> Carregando horários...</p>';

        try {
            const resp = await fetch(`${BASE_URL}agendar/horarios?servico_id=${estado.servicoId}&data=${estado.data}`);
            const json = await resp.json();

            if (!json.sucesso) {
                area.innerHTML = `<p class="text-danger small">${json.mensagem || 'Erro ao buscar horários.'}</p>`;
                return;
            }

            if (!json.aberto || json.horarios.length === 0) {
                area.innerHTML = '<p class="text-muted small">Não há horários disponíveis nesta data. Tente outro dia.</p>';
                return;
            }

            let html = '<label class="form-label">Horários disponíveis</label><div class="row row-cols-3 row-cols-md-4 g-2">';
            json.horarios.forEach(h => {
                html += `<div class="col"><button type="button" class="horario-btn w-100" data-hora="${h}">${h}</button></div>`;
            });
            html += '</div>';
            area.innerHTML = html;

            area.querySelectorAll('.horario-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    area.querySelectorAll('.horario-btn').forEach(b => b.classList.remove('selecionado'));
                    btn.classList.add('selecionado');
                    estado.hora = btn.dataset.hora;
                    $('#btn-ir-passo3').disabled = false;
                });
            });
        } catch (e) {
            area.innerHTML = '<p class="text-danger small">Erro de conexão. Tente novamente.</p>';
        }
    }

    $('#btn-ir-passo3').addEventListener('click', () => {
        const dataFormatada = new Date(estado.data + 'T00:00:00').toLocaleDateString('pt-BR');
        $('#resumo-passo3').innerHTML = `
            <div class="d-flex justify-content-between"><span>Serviço</span><strong>${estado.servicoNome}</strong></div>
            <div class="d-flex justify-content-between"><span>Data</span><strong>${dataFormatada}</strong></div>
            <div class="d-flex justify-content-between"><span>Horário</span><strong>${estado.hora}</strong></div>
            <div class="d-flex justify-content-between"><span>Valor</span><strong>R$ ${parseFloat(estado.servicoPreco).toFixed(2).replace('.', ',')}</strong></div>
        `;
        irParaEtapa(3);
    });

    // ---------- PASSO 3: CONFIRMAR ----------
    $('#btn-confirmar').addEventListener('click', async () => {
        const nome = $('#input-nome').value.trim();
        const telefone = $('#input-telefone').value.trim();
        const email = $('#input-email').value.trim();
        const observacoes = $('#input-observacoes').value.trim();
        const alerta = $('#alerta-erro');
        alerta.classList.add('d-none');

        if (nome.length < 2) {
            alerta.textContent = 'Informe seu nome completo.';
            alerta.classList.remove('d-none');
            return;
        }
        if (telefone.length < 8) {
            alerta.textContent = 'Informe um telefone/whatsapp válido.';
            alerta.classList.remove('d-none');
            return;
        }

        irParaEtapa(4);

        const formData = new FormData();
        formData.append('servico_id', estado.servicoId);
        formData.append('data', estado.data);
        formData.append('hora', estado.hora);
        formData.append('nome', nome);
        formData.append('telefone', telefone);
        formData.append('email', email);
        formData.append('observacoes', observacoes);
        formData.append(CSRF_NAME, CSRF_HASH);

        try {
            const resp = await fetch(`${BASE_URL}agendar/confirmar`, { method: 'POST', body: formData });
            const json = await resp.json();

            if (json.sucesso) {
                window.location.href = `${BASE_URL}agendamento/sucesso/${json.codigo}`;
            } else {
                irParaEtapa(3);
                alerta.textContent = json.mensagem || 'Não foi possível confirmar. Tente novamente.';
                alerta.classList.remove('d-none');
            }
        } catch (e) {
            irParaEtapa(3);
            alerta.textContent = 'Erro de conexão. Tente novamente.';
            alerta.classList.remove('d-none');
        }
    });
})();
</script>
</body>
</html>

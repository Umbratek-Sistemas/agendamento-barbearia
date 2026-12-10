<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($tituloPagina ?? 'Admin') ?> - Painel Administrativo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<style>
    body{ background:#f4f5f7; font-family:'Segoe UI', system-ui, sans-serif; }
    .sidebar{
        min-height:100vh; background:#1a1a1a; color:#eee; width:230px; position:fixed; top:0; left:0;
    }
    .sidebar .brand{ padding:1.2rem 1.2rem .8rem 1.2rem; font-weight:700; font-size:1.1rem; border-bottom:1px solid #333; }
    .sidebar a{
        display:block; padding:.7rem 1.2rem; color:#ccc; text-decoration:none; font-size:.92rem; border-left:3px solid transparent;
    }
    .sidebar a:hover{ background:#262626; color:#fff; }
    .sidebar a.ativo{ background:#262626; color:#c9a24b; border-left-color:#c9a24b; }
    .conteudo{ margin-left:230px; padding:1.6rem 2rem; }
    @media (max-width: 767px){
        .sidebar{ width:100%; position:relative; min-height:auto; }
        .conteudo{ margin-left:0; padding:1rem; }
    }
    .card-metrica{ border:none; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,.05); }
    .badge-status-pendente{ background:#ffc107;color:#333; }
    .badge-status-confirmado{ background:#198754; }
    .badge-status-cancelado{ background:#dc3545; }
    .badge-status-concluido{ background:#6c757d; }
</style>
</head>
<body>

<nav class="sidebar">
    <div class="brand"><i class="fa-solid fa-scissors me-2"></i>Painel Admin</div>
    <a href="<?= site_url('admin') ?>" class="<?= (uri_string() === 'admin') ? 'ativo' : '' ?>"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
    <a href="<?= site_url('admin/agendamentos') ?>" class="<?= (strpos(uri_string(), 'admin/agendamentos') === 0) ? 'ativo' : '' ?>"><i class="fa-solid fa-calendar-check me-2"></i>Agendamentos</a>
    <a href="<?= site_url('admin/servicos') ?>" class="<?= (strpos(uri_string(), 'admin/servicos') === 0) ? 'ativo' : '' ?>"><i class="fa-solid fa-list me-2"></i>Serviços</a>
    <a href="<?= site_url('admin/horarios') ?>" class="<?= (strpos(uri_string(), 'admin/horarios') === 0) ? 'ativo' : '' ?>"><i class="fa-regular fa-clock me-2"></i>Horários</a>
    <a href="<?= site_url() ?>" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Ver página pública</a>
    <a href="<?= site_url('admin/sair') ?>"><i class="fa-solid fa-right-from-bracket me-2"></i>Sair</a>
</nav>

<div class="conteudo">
    <?php if (session()->getFlashdata('sucesso')): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= esc(session()->getFlashdata('sucesso')) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('erro')): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?= esc(session()->getFlashdata('erro')) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

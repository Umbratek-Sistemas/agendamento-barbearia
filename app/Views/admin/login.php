<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Painel Administrativo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<style>
    body{ background:#1a1a1a; min-height:100vh; display:flex; align-items:center; font-family:'Segoe UI', system-ui, sans-serif; }
    .card-login{ max-width:380px; margin:0 auto; border:none; border-radius:14px; box-shadow:0 10px 40px rgba(0,0,0,.4); }
    .logo-login{ font-size:2.4rem; color:#c9a24b; }
</style>
</head>
<body>
<div class="container">
    <div class="card card-login">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <i class="fa-solid fa-scissors logo-login"></i>
                <h5 class="mt-2 mb-0">Painel Administrativo</h5>
                <small class="text-muted">Acesso restrito</small>
            </div>

            <?php if (session()->getFlashdata('erro')): ?>
                <div class="alert alert-danger py-2"><?= esc(session()->getFlashdata('erro')) ?></div>
            <?php endif; ?>

            <?= form_open('admin/login') ?>
                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" name="senha" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-dark w-100">Entrar</button>
            <?= form_close() ?>
        </div>
    </div>
</div>
</body>
</html>

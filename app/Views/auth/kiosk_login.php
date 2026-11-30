<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kiosk - Mal Pelayanan Publik Kota Tangerang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --navy:#0b2341; --navy-light:#173d68; --yellow:#f4c430; --yellow-dark:#d8aa17; --gray:#6b7280; --border:#dce3eb; }
        html { background: var(--navy-light); }
        body { margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px;
               font-family:"Segoe UI",Arial,sans-serif; color:var(--navy);
               background:linear-gradient(180deg,#5eb6f2 0%,#9bd3f7 45%,#d9efff 100%); }
        .login-card { width:100%; max-width:400px; background:#fff; border-radius:18px; overflow:hidden;
                      box-shadow:0 25px 70px rgba(7,24,45,.35); }
        .login-head { padding:26px 28px; background:var(--navy); color:#fff; border-bottom:4px solid var(--yellow); }
        .login-head small { display:block; letter-spacing:2px; text-transform:uppercase; font-size:11px; color:#cfe0f2; }
        .login-head h1 { margin:4px 0 0; font-size:20px; font-weight:800; }
        .login-body { padding:26px 28px 28px; }
        .form-label { font-size:12px; font-weight:700; }
        .form-control { border-radius:9px; border:1px solid var(--border); padding:10px 12px; }
        .form-control:focus { border-color:var(--navy-light); box-shadow:0 0 0 3px rgba(23,61,104,.1); }
        .btn-login { width:100%; border:none; border-radius:9px; padding:11px; font-weight:700;
                     background:var(--yellow); color:var(--navy); }
        .btn-login:hover { background:var(--yellow-dark); }
        .alert { font-size:13px; border-radius:9px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-head">
            <small>Login Kiosk</small>
            <h1>Mal Pelayanan Publik Kota Tangerang</h1>
        </div>

        <form class="login-body" action="<?= site_url('kiosk/login') ?>" method="post" autocomplete="off">
            <?= csrf_field() ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php elseif (session()->getFlashdata('info')): ?>
                <div class="alert alert-success py-2"><?= esc(session()->getFlashdata('info')) ?></div>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input class="form-control" type="text" id="username" name="username"
                       value="<?= esc(old('username')) ?>" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn-login">MASUK</button>
        </form>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Login | ELab FT Untidar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Source+Sans+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --untidar-blue: #002D62;
            --untidar-blue-dark: #001A3B;
            --untidar-gold: #FFC72C;
            --untidar-gold-hover: #e5b020;
            --untidar-yellow-light: #FFF8E1;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--untidar-blue) 0%, var(--untidar-blue-dark) 100%);
            display: flex;
            align-items: center;
            padding: 1.5rem 0;
        }
        ::selection { background: var(--untidar-gold); color: var(--untidar-blue-dark); }
        :focus-visible { outline: 3px solid var(--untidar-gold); outline-offset: 2px; }

        .login-card {
            background: #fff;
            border-radius: 16px;
            border-top: 5px solid var(--untidar-gold);
            box-shadow: 0 20px 50px rgba(0,0,0,.25);
            overflow: hidden;
        }
        .login-header {
            padding: 2rem 1.5rem 1.25rem;
            text-align: center;
        }
        .brand-mark {
            width: 52px;
            height: 52px;
            background: var(--untidar-gold);
            color: var(--untidar-blue-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.25rem;
            margin: 0 auto 1rem;
        }
        .login-title {
            font-weight: 800;
            color: var(--untidar-blue);
            margin-bottom: .25rem;
        }
        .login-subtitle {
            font-family: 'Source Sans Pro', sans-serif;
            color: #64748B;
            font-size: .95rem;
            letter-spacing: .5px;
        }

        .form-label {
            font-family: 'Source Sans Pro', sans-serif;
            font-weight: 600;
            font-size: .95rem;
            color: #334155;
        }
        .form-control {
            padding: .7rem 1rem;
            border-radius: 8px;
            border: 1px solid #CBD5E1;
        }
        .form-control:focus {
            border-color: var(--untidar-blue);
            box-shadow: 0 0 0 3px rgba(0,45,98,.12);
        }

        .btn-login {
            background: var(--untidar-blue);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: .75rem 1.5rem;
            font-family: 'Source Sans Pro', sans-serif;
            font-weight: 700;
            font-size: 1.05rem;
            transition: background-color .2s ease;
        }
        .btn-login:hover { background: var(--untidar-blue-dark); color: #fff; }

        .alert { border-radius: 8px; font-size: .9rem; }
        .back-link {
            color: rgba(255,255,255,.75);
            text-decoration: none;
            font-family: 'Source Sans Pro', sans-serif;
            font-size: .9rem;
        }
        .back-link:hover { color: var(--untidar-gold); }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-6 col-lg-5 col-xl-4">
                <div class="login-card">
                    <div class="login-header">
                        <div class="brand-mark">FT</div>
                        <h1 class="login-title h4 mb-0">ELab FT Untidar</h1>
                        <p class="login-subtitle mb-0">Sistem Informasi Laboratorium</p>
                    </div>

                    <div class="px-4 pb-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
                        <?php endif; ?>

                        <?= form_open('login') ?>
                            <div class="mb-3">
                                <label class="form-label" for="identifier">Email atau Username</label>
                                <input type="text" name="identifier" id="identifier" class="form-control"
                                       value="<?= esc($identifier) ?>" placeholder="nama@untidar.ac.id atau username"
                                       autocomplete="username" required autofocus>
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" name="password" id="password" class="form-control"
                                       placeholder="Masukkan password" autocomplete="current-password" required>
                            </div>
                            <button type="submit" class="btn btn-login w-100">Login</button>
                        <?= form_close() ?>
                    </div>
                </div>

                <p class="text-center mt-3 mb-0">
                    <a href="/" class="back-link">&larr; Kembali ke Beranda</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>

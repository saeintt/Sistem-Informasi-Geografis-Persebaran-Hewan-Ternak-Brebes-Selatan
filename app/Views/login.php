<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin | SIG PERSEBARAN HEWAN TERNAK BREBES</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;0,9..40,900;1,9..40,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html, body { height: 100%; }

body {
    font-family: 'DM Sans', 'Segoe UI', sans-serif;
    min-height: 100vh;
    background: #0a3d39;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

/* ===== BACKGROUND ===== */
.bg-image {
    position: fixed; inset: 0;
    background:
        linear-gradient(160deg, rgba(4,22,20,0.88) 0%, rgba(10,61,57,0.80) 50%, rgba(4,22,20,0.90) 100%),
        url('https://images.unsplash.com/photo-1500595046743-cd271d694d30?q=80&w=1920') center/cover no-repeat;
    z-index: 0;
}

/* Vignette */
.bg-image::after {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 80% 80% at 50% 50%, transparent 40%, rgba(0,0,0,0.50) 100%);
}

/* Decorative rings */
.ring {
    position: fixed; border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.04);
    pointer-events: none; z-index: 0;
    animation: ringPulse 8s ease-in-out infinite;
}
.ring-1 { width: 700px; height: 700px; top: 50%; left: 50%; transform: translate(-50%,-50%); }
.ring-2 { width: 500px; height: 500px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: 2s; }
.ring-3 { width: 300px; height: 300px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: 4s; }

@keyframes ringPulse {
    0%,100% { opacity: 0.5; }
    50%      { opacity: 0.15; }
}

/* ===== WRAPPER ===== */
.login-wrapper {
    position: relative; z-index: 1;
    width: 100%; max-width: 420px;
    padding: 20px;
    animation: fadeUp 0.6s ease both;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ===== CARD ===== */
.login-card {
    background: rgba(255,255,255,0.97);
    border-radius: 20px;
    padding: 40px 36px 32px;
    box-shadow: 0 24px 64px rgba(0,0,0,0.35);
}

/* ===== BRAND ===== */
.brand {
    text-align: center;
    margin-bottom: 28px;
}

.brand-icon {
    width: 56px; height: 56px;
    background: #0a3d39;
    border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; color: #fff;
    margin: 0 auto 14px;
    box-shadow: 0 8px 24px rgba(10,61,57,0.30);
    transition: transform 0.3s;
}
.brand-icon:hover { transform: scale(1.06); }

.brand h2 {
    font-size: 20px; font-weight: 800;
    color: #0a3d39; margin-bottom: 4px;
    letter-spacing: -0.3px;
}
.brand p {
    font-size: 12px; color: #94a3b8; font-weight: 500;
}

/* ===== ERROR ===== */
.alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
    padding: 11px 14px;
    border-radius: 10px;
    font-size: 12px; font-weight: 500;
    margin-bottom: 18px;
    display: flex; align-items: center; gap: 8px;
    animation: shake 0.4s ease;
}
@keyframes shake {
    0%,100% { transform: translateX(0); }
    25%      { transform: translateX(-6px); }
    75%      { transform: translateX(6px); }
}

/* ===== FORM ===== */
.form-group { margin-bottom: 16px; }

.form-label {
    display: block;
    font-size: 11px; font-weight: 700;
    color: #475569;
    text-transform: uppercase; letter-spacing: 0.6px;
    margin-bottom: 6px;
}

.input-wrap { position: relative; }

.input-wrap .input-icon {
    position: absolute; left: 13px; top: 50%;
    transform: translateY(-50%);
    color: #94a3b8; font-size: 13px;
    pointer-events: none;
    transition: color 0.2s;
}

.input-wrap input {
    width: 100%;
    padding: 12px 40px 12px 38px;
    border: 1.5px solid #e2e8f0;
    border-radius: 11px;
    font-size: 14px; font-family: inherit;
    background: #fff; color: #1e293b;
    transition: all 0.25s; outline: none;
}

.input-wrap input:focus {
    border-color: #0a3d39;
    box-shadow: 0 0 0 3px rgba(10,61,57,0.10);
}

.input-wrap input:focus + .input-icon,
.input-wrap:focus-within .input-icon {
    color: #0a3d39;
}

.input-wrap input::placeholder { color: #cbd5e1; }

.btn-eye {
    position: absolute; right: 12px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none;
    cursor: pointer; color: #94a3b8;
    font-size: 13px; padding: 4px;
    transition: color 0.2s; line-height: 1;
}
.btn-eye:hover { color: #0a3d39; }

/* ===== SUBMIT ===== */
.btn-login {
    width: 100%;
    padding: 13px;
    background: #0a3d39;
    color: #fff; border: none;
    border-radius: 11px;
    font-size: 14px; font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    transition: all 0.25s;
    display: flex; align-items: center;
    justify-content: center; gap: 8px;
    margin-top: 8px;
    box-shadow: 0 4px 16px rgba(10,61,57,0.30);
    position: relative; overflow: hidden;
}

.btn-login::before {
    content: '';
    position: absolute; inset: 0;
    background: rgba(255,255,255,0);
    transition: background 0.2s;
}
.btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(10,61,57,0.40); }
.btn-login:hover::before { background: rgba(255,255,255,0.06); }
.btn-login:active { transform: translateY(0); }

/* Loading state */
.btn-login.loading .btn-text { opacity: 0; }
.btn-login.loading::after {
    content: '';
    position: absolute;
    width: 18px; height: 18px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ===== DIVIDER ===== */
.divider {
    display: flex; align-items: center; gap: 12px;
    margin: 20px 0;
    color: #cbd5e1; font-size: 11px;
}
.divider::before, .divider::after {
    content: ''; flex: 1;
    height: 1px; background: #e2e8f0;
}

/* ===== BACK LINK ===== */
.back-link {
    display: flex; align-items: center;
    justify-content: center; gap: 6px;
    color: #64748b; font-size: 12px;
    text-decoration: none; font-weight: 500;
    transition: color 0.2s; padding: 4px;
    border-radius: 8px;
}
.back-link:hover { color: #0a3d39; }

/* ===== FOOTER ===== */
.login-footer {
    text-align: center;
    margin-top: 20px;
    color: rgba(255,255,255,0.35);
    font-size: 11px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 480px) {
    .login-card { padding: 28px 22px 24px; border-radius: 16px; }
    .login-wrapper { padding: 16px; }
}
</style>
</head>
<body>

<!-- Background -->
<div class="bg-image"></div>
<div class="ring ring-1"></div>
<div class="ring ring-2"></div>
<div class="ring ring-3"></div>

<!-- Login -->
<div class="login-wrapper">
    <div class="login-card">

        <!-- Brand -->
        <div class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-cow"></i>
            </div>
            <h2>SIG PERSEBARAN HEWAN TERNAK BREBES</h2>
            <p>Masuk ke panel admin untuk mengelola data</p>
        </div>

        <!-- Error -->
        <?php if (session()->getFlashdata('error')): ?>
        <div class="alert-error">
            <i class="fa-solid fa-circle-xmark"></i>
            <?= session()->getFlashdata('error') ?>
        </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="post" action="<?= base_url('login') ?>" id="loginForm">

            <div class="form-group">
                <label class="form-label">Username</label>
                <div class="input-wrap">
                    <input type="text" name="username"
                           placeholder="Masukkan username"
                           required autocomplete="username"
                           id="usernameInput">
                    <i class="fa-solid fa-user input-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <input type="password" name="password" id="pwdInput"
                           placeholder="Masukkan password"
                           required autocomplete="current-password">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <button type="button" class="btn-eye" id="eyeBtn" onclick="togglePwd()">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login" id="btnLogin">
                <span class="btn-text">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Masuk ke Dashboard
                </span>
            </button>

        </form>

        <div class="divider">atau</div>

        <a href="<?= base_url('/') ?>" class="back-link">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Website
        </a>

    </div>

    <div class="login-footer">
        © <?= date('Y') ?> Pemerintah Kabupaten Brebes &nbsp;·&nbsp; DPKH Brebes
    </div>
</div>

<script>
// Toggle password visibility
function togglePwd() {
    var inp  = document.getElementById('pwdInput');
    var icon = document.getElementById('eyeIcon');
    var show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    icon.classList.toggle('fa-eye',      !show);
    icon.classList.toggle('fa-eye-slash', show);
}

// Loading state on submit
document.getElementById('loginForm').addEventListener('submit', function() {
    var btn = document.getElementById('btnLogin');
    btn.classList.add('loading');
    btn.disabled = true;
});

// Input focus interactivity
document.querySelectorAll('.input-wrap input').forEach(function(input) {
    input.addEventListener('focus', function() {
        this.closest('.input-wrap').querySelector('.input-icon').style.color = '#0a3d39';
    });
    input.addEventListener('blur', function() {
        this.closest('.input-wrap').querySelector('.input-icon').style.color = '';
    });
});
</script>
</body>
</html>



<?php
require('config.php');

if (is_logged_in()) {
    redirect('index.php');
}

$errors = [];
$old = [
    'username' => '',
    'rememberme' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['username'] = trim((string) ($_POST['username'] ?? ''));
    $old['rememberme'] = (string) ($_POST['rememberme'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Invalid session token. Please refresh and try again.';
    }

    if ($old['username'] === '') {
        $errors['username'] = 'Username or email is required.';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required.';
    }

    if (empty($errors)) {
        try {
            $user = find_user_by_login($old['username']);
            if ($user !== null && password_verify($password, (string) $user['password_hash'])) {
                login_user($user);
                redirect('index.php');
            }

            $errors['general'] = 'Invalid credentials.';
        } catch (Throwable $exception) {
            $errors['general'] = 'Database connection issue. Check config.php and schema setup.';
        }
    }
}

$flash = flash_get();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tribal Tours | Sign In</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Manrope:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

    <main class="login-shell">
        <section class="aurora"></section>

        <div class="container h-100 py-4">
            <div class="d-flex justify-content-center align-items-center h-100">
                <div class="user_card" role="region" aria-label="Sign in panel">
                    <div class="d-flex justify-content-center">
                        <div class="brand_logo_container">
                            <img src="img/logo.png" class="brand_logo" alt="Tribal Tours logo">
                        </div>
                    </div>

                    <header class="text-center mb-4 card-head">
                        <p class="eyebrow">Welcome Back</p>
                        <h1 class="login-title">Sign in to Tribal Tours</h1>
                        <p class="login-subtitle">Access your dashboard, bookings, and travel plans.</p>
                    </header>

                    <?php if ($flash !== null): ?>
                        <div class="alert alert-warning" role="alert"><?php echo e($flash); ?></div>
                    <?php endif; ?>

                    <?php if (!empty($errors['general'])): ?>
                        <div class="alert alert-danger" role="alert"><?php echo e((string) $errors['general']); ?></div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-center form-container">
                        <form action="login.php" method="post" class="login-form" novalidate>
                            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

                            <div class="input-group mb-2">
                                <span class="input-group-text" id="username-icon"><i class="fa-solid fa-user"></i></span>
                                <input
                                    type="text"
                                    name="username"
                                    id="username"
                                    class="form-control"
                                    placeholder="Username or email"
                                    autocomplete="username"
                                    value="<?php echo e($old['username']); ?>"
                                    aria-describedby="username-icon username-error"
                                    required
                                >
                            </div>
                            <?php if (!empty($errors['username'])): ?>
                                <p class="field-error" id="username-error"><?php echo e((string) $errors['username']); ?></p>
                            <?php else: ?>
                                <p class="field-error d-none" id="username-error"></p>
                            <?php endif; ?>

                            <div class="input-group mb-2">
                                <span class="input-group-text" id="password-icon"><i class="fa-solid fa-lock"></i></span>
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control input_pass"
                                    placeholder="Password"
                                    autocomplete="current-password"
                                    aria-describedby="password-icon password-error"
                                    required
                                >
                                <button type="button" class="btn toggle-pass" id="togglePassword" aria-label="Show password">
                                    <i class="fa-solid fa-eye" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                            <?php if (!empty($errors['password'])): ?>
                                <p class="field-error" id="password-error"><?php echo e((string) $errors['password']); ?></p>
                            <?php else: ?>
                                <p class="field-error d-none" id="password-error"></p>
                            <?php endif; ?>

                            <div class="row align-items-center mt-3 mb-2 options-row">
                                <div class="col-6">
                                    <div class="form-check">
                                        <input
                                            type="checkbox"
                                            name="rememberme"
                                            class="form-check-input"
                                            id="rememberme"
                                            value="1"
                                            <?php echo $old['rememberme'] === '1' ? 'checked' : ''; ?>
                                        >
                                        <label class="form-check-label" for="rememberme">Remember me</label>
                                    </div>
                                </div>
                                <div class="col-6 text-end">
                                    <a class="helper-link" href="#">Forgot password?</a>
                                </div>
                            </div>

                            <div class="d-grid mt-3 login-container">
                                <button type="submit" name="submit_login" id="login" class="btn login_btn">Sign In</button>
                            </div>

                            <div class="text-center mt-4 links">
                                <span>Don&apos;t have an account?</span>
                                <a href="registration.php" class="ms-1">Create one</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>


<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script>
    const toggleButton = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('togglePasswordIcon');

    if (toggleButton && passwordInput && toggleIcon) {
        toggleButton.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleIcon.classList.toggle('fa-eye', !isHidden);
            toggleIcon.classList.toggle('fa-eye-slash', isHidden);
            toggleButton.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
    }
</script>
</body>
</html>
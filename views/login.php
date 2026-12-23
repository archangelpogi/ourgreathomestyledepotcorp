
<?php

require_once __DIR__ . '/../backend/login.php';

// Retrieve error messages
$error = $_SESSION['login_error'] ?? '';
$email = $_SESSION['login_email'] ?? '';

// Clear temporary messages
unset(
    $_SESSION['login_error'],
    $_SESSION['login_email']
);

// HTML escaping
$h = static function ($value): string {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
};

// Ensure CSRF token exists
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">

<title>Employee Portal Sign In | Our Great Home Style Depot Corp</title>

<link rel="icon" type="image/jpeg" href="../images/ourgreathome_logo.jpeg">
<link rel="shortcut icon" type="image/jpeg" href="../images/ourgreathome_logo.jpeg">
<link rel="apple-touch-icon" href="../images/ourgreathome_logo.jpeg">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Manrope:wght@800&display=swap" rel="stylesheet">

<style>

* {
    box-sizing: border-box;
}

body {
    font-family: 'DM Sans', system-ui, sans-serif;
    color: #343A46;
    margin: 0;
}

h1, h2 {
    font-family: Manrope, system-ui, sans-serif;
    color: #101B3B;
}

.shell {
    min-height: 100vh;
    min-height: 100dvh;
    display: grid;
    grid-template-columns: 1fr 1fr;
}

.brand {
    background: #101B3B;
    color: #fff;
    padding: 56px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    border-right: 6px solid #F5C928;
}

.brand h2 {
    color: #fff;
    font-size: 2.4rem;
    max-width: 14ch;
}

.pane {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 32px 24px;
}

.login-form {
    width: 100%;
    max-width: 380px;
}

.logo {
    width: 190px;
    height: 54px;
    overflow: hidden;
    display: flex;
    align-items: center;
    margin-bottom: 32px;
}

.logo img {
    height: 148px;
    width: auto;
}

.form-control {
    padding: 12px;
    border-radius: 4px;
}

.form-control:focus {
    border-color: #101B3B;
    box-shadow: 0 0 0 3px #F5C928;
}

.input-group .btn {
    border-color: #dee2e6;
}

.go {
    background: #101B3B;
    color: #fff;
    border-radius: 4px;
    padding: 12px;
    font-weight: 700;
    border: none;
}

.go:hover,
.go:focus-visible,
.go:disabled {
    background: #1d2c5c;
    color: #fff;
}

a {
    color: #101B3B;
}

@media(max-width:860px) {

    .shell {
        grid-template-columns: 1fr;
        grid-template-rows: auto 1fr;
    }

    .brand {
        padding: 20px 24px;
        border-right: 0;
        border-bottom: 4px solid #F5C928;
    }

    .brand h2 {
        font-size: 1.2rem;
        max-width: none;
        margin: 0;
    }

    .brand p {
        display: none;
    }

    .pane {
        align-items: flex-start;
    }

}

</style>

</head>

<body>

<main class="shell">

    <!-- BRAND -->
    <section class="brand">

        <h2>Our Great Home Style Depot Corp.</h2>

        <p class="mb-0">
            Employee Portal for authorized staff.
        </p>

    </section>


    <!-- LOGIN -->
    <section class="pane">

        <form
            method="POST"
            action="../backend/login.php"
            id="loginForm"
            class="login-form"
            autocomplete="on"
        >

            <!-- LOGO -->
            <div class="logo">

                <img
                    src="../images/ourgreathome_logo.jpeg"
                    alt="Our Great Home Style Depot Corp."
                >

            </div>


            <!-- TITLE -->
            <h1 class="h3">Sign in</h1>

            <p class="text-secondary">
                Use your company account.
            </p>


            <!-- ERROR MESSAGE -->
            <?php if (!empty($error)): ?>

                <div
                    class="alert alert-danger"
                    role="alert"
                    aria-live="polite"
                >
                    <?= $h($error) ?>
                </div>

            <?php endif; ?>


            <!-- CSRF -->
            <input
                type="hidden"
                name="csrf"
                value="<?= $h($_SESSION['csrf']) ?>"
            >


            <!-- EMAIL -->
            <label
                class="form-label fw-bold"
                for="email"
            >
                Email
            </label>

            <input
                class="form-control mb-3"
                type="email"
                id="email"
                name="email"
                value="<?= $h($email) ?>"
                placeholder="Enter your company email"
                autocomplete="username"
                required
                autofocus
            >


            <!-- PASSWORD -->
            <label
                class="form-label fw-bold"
                for="password"
            >
                Password
            </label>

            <div class="input-group">

                <input
                    class="form-control"
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

                <button
                    class="btn btn-light"
                    type="button"
                    id="show"
                    aria-pressed="false"
                >
                    Show
                </button>

            </div>


            <!-- CAPS LOCK -->
            <div
                class="form-text text-danger"
                id="caps"
                hidden
            >
                Caps Lock is on.
            </div>


            <!-- SIGN IN BUTTON -->
            <button
                class="btn go w-100 mt-4"
                type="submit"
                id="go"
            >
                Sign in
            </button>


            <!-- FOOTER -->
            <p class="small mt-3">
                Forgot your password or need an account?
                Contact your IT Admin.
            </p>

            <a class="small" href="../">
                Back to website
            </a>

        </form>

    </section>

</main>


<script>

const pw = document.getElementById('password');
const show = document.getElementById('show');
const go = document.getElementById('go');
const form = document.getElementById('loginForm');
const caps = document.getElementById('caps');

// Show / Hide password
show.addEventListener('click', () => {

    const reveal = pw.type === 'password';

    pw.type = reveal ? 'text' : 'password';

    show.textContent = reveal ? 'Hide' : 'Show';

    show.setAttribute(
        'aria-pressed',
        String(reveal)
    );

});

// Caps Lock detection
pw.addEventListener('keyup', (e) => {

    caps.hidden = !e.getModifierState('CapsLock');

});

pw.addEventListener('keydown', (e) => {

    caps.hidden = !e.getModifierState('CapsLock');

});

// Disable button while submitting
form.addEventListener('submit', () => {

    go.disabled = true;

    go.textContent = 'Signing in...';

});

// Restore button on browser history navigation
window.addEventListener('pageshow', () => {

    go.disabled = false;

    go.textContent = 'Sign in';

});

</script>

</body>
</html>

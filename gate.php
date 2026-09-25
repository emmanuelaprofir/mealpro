<?php

session_start();

if (
    isset($_SESSION['mealpro_access']) &&
    $_SESSION['mealpro_access'] === true
) {
    header('Location: /mealpro/index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = $_POST['password'] ?? '';

    /*
     * CHANGE CE MOT DE PASSE
     */
    $correctPassword = '1#eTFvHApu@p';

    if (hash_equals($correctPassword, $password)) {

        session_regenerate_id(true);

        $_SESSION['mealpro_access'] = true;

        header('Location: /mealpro/index.php');
        exit;

    } else {
        $error = 'Mot de passe incorrect.';
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <title>MealPro — Accès</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                radial-gradient(
                    circle at center,
                    #101812 0%,
                    #070b08 45%,
                    #030504 100%
                );

            color: #e8f5ec;

            font-family:
                Arial,
                Helvetica,
                sans-serif;
        }

        .gate {
            width: min(420px, calc(100% - 40px));

            padding: 35px;

            border: 1px solid rgba(0, 255, 136, 0.25);
            border-radius: 14px;

            background: rgba(5, 12, 8, 0.92);

            box-shadow:
                0 0 40px rgba(0, 255, 136, 0.08);

            text-align: center;
        }

        .logo {
            margin-bottom: 8px;

            color: #00ff88;

            font-size: 28px;
            font-weight: 700;
            letter-spacing: 0.08em;
        }

        .subtitle {
            margin-bottom: 30px;

            color: #7e9186;

            font-size: 12px;
            letter-spacing: 0.15em;
        }

        .lock {
            margin-bottom: 20px;

            color: #00ff88;

            font-size: 38px;
        }

        label {
            display: block;

            margin-bottom: 8px;

            color: #9caf9f;

            font-size: 12px;
            text-align: left;
            letter-spacing: 0.08em;
        }

        input {
            width: 100%;

            padding: 13px 14px;

            border: 1px solid rgba(0, 255, 136, 0.2);
            border-radius: 7px;

            outline: none;

            background: #080d0a;
            color: #ffffff;

            font-size: 15px;

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease;
        }

        input:focus {
            border-color: #00ff88;

            box-shadow:
                0 0 0 3px rgba(0, 255, 136, 0.08);
        }

        button {
            width: 100%;

            margin-top: 18px;
            padding: 13px;

            border: 1px solid #00ff88;
            border-radius: 7px;

            background: rgba(0, 255, 136, 0.08);
            color: #00ff88;

            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.1em;

            cursor: pointer;

            transition:
                background 0.2s ease,
                box-shadow 0.2s ease,
                transform 0.2s ease;
        }

        button:hover {
            background: rgba(0, 255, 136, 0.15);

            box-shadow:
                0 0 20px rgba(0, 255, 136, 0.12);

            transform: translateY(-1px);
        }

        .error {
            margin-bottom: 18px;
            padding: 10px;

            border: 1px solid rgba(255, 70, 70, 0.25);
            border-radius: 6px;

            background: rgba(255, 70, 70, 0.06);
            color: #ff7777;

            font-size: 13px;
        }

    </style>
</head>

<body>

    <main class="gate">

        <div class="lock">🔒</div>

        <div class="logo">
            MEALPRO
        </div>

        <div class="subtitle">
            ACCÈS PRIVÉ
        </div>

        <?php if ($error): ?>

            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <label for="password">
                MOT DE PASSE
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="••••••••••••"
                autocomplete="current-password"
                required
                autofocus
            >

            <button type="submit">
                ACCÉDER À MEALPRO
            </button>

        </form>

    </main>

</body>
</html>
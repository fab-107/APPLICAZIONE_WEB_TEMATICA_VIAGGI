<?php


session_start();
if (isset($_SESSION['utente_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errore   = htmlspecialchars($_GET['errore']   ?? '');
$successo = htmlspecialchars($_GET['successo'] ?? '');
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Tracker — Accedi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-center">

    <header class="brand">
        <span class="brand-icon">✈</span>
        <h1>Travel Tracker</h1>
        <p>Tieni traccia dei tuoi viaggi</p>
    </header>

    <?php if ($errore): ?>
        <div class="alert alert-error"><?= $errore ?></div>
    <?php endif; ?>
    <?php if ($successo): ?>
        <div class="alert alert-success"><?= $successo ?></div>
    <?php endif; ?>

    
    <div class="tab-bar">
        <button class="tab active" id="btn-login" onclick="mostraForm('login')">Accedi</button>
        <button class="tab" id="btn-registra" onclick="mostraForm('registra')">Registrati</button>
    </div>

    
    <form id="form-login" class="card" action="auth.php" method="POST" novalidate>
        <input type="hidden" name="azione" value="login">
        <div class="campo">
            <label for="login-email">Email</label>
            <input type="email" id="login-email" name="email" placeholder="tuo@email.com" autocomplete="email">
        </div>
        <div class="campo">
            <label for="login-pass">Password</label>
            <input type="password" id="login-pass" name="password" placeholder="••••••" autocomplete="current-password">
        </div>
        <button type="submit" class="btn-primary">Accedi</button>
    </form>

    
    <form id="form-registra" class="card" action="auth.php" method="POST" novalidate style="display:none">
        <input type="hidden" name="azione" value="registra">
        <div class="campo">
            <label for="reg-nome">Nome</label>
            <input type="text" id="reg-nome" name="nome" placeholder="Mario" autocomplete="name">
        </div>
        <div class="campo">
            <label for="reg-cognome">Cognome</label>
            <input type="text" id="reg-cognome" name="cognome" placeholder="Rossi" autocomplete="cognome">
        </div>
        <div class="campo">
            <label for="reg-email">Email</label>
            <input type="email" id="reg-email" name="email" placeholder="tuo@email.com" autocomplete="email">
        </div>
        <div class="campo">
            <label for="reg-pass">Password <small>(min. 6 caratteri)</small></label>
            <input type="password" id="reg-pass" name="password" placeholder="••••••" autocomplete="new-password">
        </div>
        <button type="submit" class="btn-primary">Registrati</button>
    </form>

</div>
<script src="validazione.js"></script>
</body>
</html>
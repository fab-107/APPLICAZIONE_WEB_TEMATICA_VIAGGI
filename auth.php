<?php


session_start();
require_once 'config.php';

$azione = $_POST['azione'] ?? '';


if ($azione === 'registra') {
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (!$nome || !$email || !$pass) {
        header('Location: homepage.php?errore=Tutti+i+campi+sono+obbligatori');
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: homepage.php?errore=Email+non+valida');
        exit;
    }
    if (strlen($pass) < 6) {
        header('Location: homepage.php?errore=Password+minimo+6+caratteri');
        exit;
    }

    $hash = password_hash($pass, PASSWORD_BCRYPT);

    try {
        $stmt = $pdo->prepare("INSERT INTO utenti (nome, email, password_hash) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $hash]);
        header('Location: homepage.php?successo=Registrazione+completata!+Ora+accedi.');
    } catch (PDOException $e) {
        header('Location: homepage.php?errore=Email+gia+registrata');
    }
    exit;
}


if ($azione === 'login') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (!$email || !$pass) {
        header('Location: homepage.php?errore=Inserisci+email+e+password');
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, nome, password_hash FROM utenti WHERE email = ?");
    $stmt->execute([$email]);
    $utente = $stmt->fetch();

    if ($utente && password_verify($pass, $utente['password_hash'])) {
        $_SESSION['utente_id']   = $utente['id'];
        $_SESSION['utente_nome'] = $utente['nome'];
        session_regenerate_id(true);
        header('Location: dashboard.php');
    } else {
        header('Location: homepage.php?errore=Credenziali+non+valide');
    }
    exit;
}

if ($azione === 'logout') {
    session_unset();
    session_destroy();
    header('Location: homepage.php?successo=Logout+effettuato');
    exit;
}

header('Location: homepage.php');
exit;
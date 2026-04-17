<?php


session_start();
require_once 'config.php';


if (!isset($_SESSION['utente_id'])) {
    header('Location: homepage.php?errore=Devi+effettuare+il+login');
    exit;
}

$utente_id   = (int)$_SESSION['utente_id'];
$utente_nome = htmlspecialchars($_SESSION['utente_nome']);
$errore      = '';
$successo    = '';


$stmtDest    = $pdo->query("SELECT nome, paese, continente FROM destinazioni ORDER BY continente, paese, nome");
$destinazioni = $stmtDest->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['destinazione'])) {
    $destinazione = trim($_POST['destinazione'] ?? '');
    $data_viaggio = trim($_POST['data_viaggio'] ?? '');
    $note         = trim($_POST['note'] ?? '');

    if (!$destinazione || !$data_viaggio) {
        $errore = 'Destinazione e data sono obbligatori.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO viaggi (utente_id, destinazione, data_viaggio, note) VALUES (?, ?, ?, ?)");
        $stmt->execute([$utente_id, $destinazione, $data_viaggio, $note]);
        $successo = 'Viaggio aggiunto con successo!';
    }
}


if (isset($_GET['elimina'])) {
    $id_da_eliminare = (int)$_GET['elimina'];
    $stmt = $pdo->prepare("DELETE FROM viaggi WHERE id = ? AND utente_id = ?");
    $stmt->execute([$id_da_eliminare, $utente_id]);
    header('Location: dashboard.php?successo=Viaggio+eliminato');
    exit;
}


$stmt = $pdo->prepare("SELECT * FROM viaggi WHERE utente_id = ? ORDER BY data_viaggio DESC");
$stmt->execute([$utente_id]);
$viaggi = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Tracker — Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand-small">✈ Travel Tracker</span>
    <div class="nav-right">
        <span>Ciao, <strong><?= $utente_nome ?></strong></span>
        <form action="auth.php" method="POST" style="display:inline">
            <input type="hidden" name="azione" value="logout">
            <button type="submit" class="btn-outline">Esci</button>
        </form>
    </div>
</nav>

<main class="container">

    <?php if ($errore): ?>
        <div class="alert alert-error"><?= htmlspecialchars($errore) ?></div>
    <?php endif; ?>
    <?php if ($successo || isset($_GET['successo'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($successo ?: $_GET['successo']) ?></div>
    <?php endif; ?>

    
    <section class="card">
        <div class="card-header" onclick="toggleForm()">
            <h2>➕ Aggiungi nuovo viaggio</h2>
            <span id="toggle-icona">▼</span>
        </div>
        <div id="form-viaggio-wrapper">
            <form id="form-viaggio" action="dashboard.php" method="POST" novalidate>
                <div class="form-grid">
                    <div class="campo">
                        <label for="destinazione">Destinazione *</label>
                        <input type="text" id="destinazione" name="destinazione"
                               placeholder="Cerca una destinazione..."
                               autocomplete="off"
                               list="lista-destinazioni">
                        <datalist id="lista-destinazioni">
                            <?php foreach ($destinazioni as $d): ?>
                                <option value="<?= htmlspecialchars($d['nome']) ?>">
                                    <?= htmlspecialchars($d['paese']) ?> — <?= htmlspecialchars($d['continente']) ?>
                                </option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    <div class="campo">
                        <label for="data_viaggio">Data viaggio *</label>
                        <input type="date" id="data_viaggio" name="data_viaggio">
                    </div>
                </div>
                <div class="campo">
                    <label for="note">Note</label>
                    <textarea id="note" name="note" rows="3" placeholder="Cosa ricordi di questo viaggio?"></textarea>
                </div>
                <button type="submit" class="btn-primary">Salva viaggio</button>
            </form>
        </div>
    </section>

    <!-- Lista viaggi salvati -->
    <section class="card">
        <h2>🗺 I miei viaggi (<?= count($viaggi) ?>)</h2>
        <?php if (empty($viaggi)): ?>
            <p class="muted">Nessun viaggio salvato. Aggiungine uno!</p>
        <?php else: ?>
            <div class="viaggi-lista">
                <?php foreach ($viaggi as $v): ?>
                <div class="viaggio-card">
                    <div class="viaggio-info">
                        <strong class="destinazione"><?= htmlspecialchars($v['destinazione']) ?></strong>
                        <span class="data">📅 <?= date('d/m/Y', strtotime($v['data_viaggio'])) ?></span>
                        <?php if ($v['note']): ?>
                            <p class="note"><?= htmlspecialchars($v['note']) ?></p>
                        <?php endif; ?>
                    </div>
                    <a href="dashboard.php?elimina=<?= $v['id'] ?>" class="btn-delete"
                       onclick="return confirm('Eliminare questo viaggio?')">🗑</a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

</main>

<script src="validazione.js"></script>
</body>
</html>
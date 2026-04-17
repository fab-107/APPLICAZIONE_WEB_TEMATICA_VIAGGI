<?php
/*
============================================
Autore: Fabrizio Salvatorelli
File: index.php
Descrizione: Punto di ingresso dell'applicazione.
             Reindirizza alla dashboard se loggato,
             altrimenti alla homepage.
============================================
*/

session_start();

if (isset($_SESSION['utente_id'])) {
    header('Location: dashboard.php');
} else {
    header('Location: homepage.php');
}
exit;
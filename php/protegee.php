<?php

require_once '../php/bibli_generale.php';
require_once '../php/bibli_bookshop.php';

ob_start(); //démarre la bufferisation

session_start(); // Démarre la session

affDebutEnseigneEntete('BookShop | Recherche', false);

// Vérifie si l'utilisateur est authentifié


// Connexion à la base de données
$bd = bdConnect();

// Récupère les informations de l'utilisateur authentifié
$sql = 'SELECT * FROM client WHERE cliID = ' . $_SESSION['cliID'];
$res = bdSendRequest($bd, $sql);
$user = mysqli_fetch_assoc($res);
if (!$user) {
    echo "Utilisateur non trouvé.";
    exit();
}

echo <<<HTML
        <h2>Accès restreint aux utilisateurs authentifiés</h2>
        <ul>
            <li><strong>cliID : {$user['cliID']}</strong></li>
            <li>SID : {$_SESSION['cliID']}</li>
            <li>cliID : {$user['cliID']}</li>
            <li>cliEmail : {$user['cliEmail']}</li>
            <li>cliTelephone : {$user['cliTelephone']}</li>
            <li>clipassword : {$user['cliPassword']}</li>
            <li>Prénom : {$user['cliPrenom']}</li>
            <li>Nom : {$user['cliNom']}</li>
            <li>cliDateNaissance : {$user['cliDateNaissance']}</li>
            <li>cliAdresse : {$user['cliAdresse']}</li>
            <li>cliCP : {$user['cliCP']}</li>
            <li>cliVille : {$user['cliVille']}</li>
            <li>cliPays : {$user['cliPays']}</li>
        </ul>
        HTML;

        affFin();

            
?>
<?php

require_once '../php/bibli_generale.php';
require_once '../php/bibli_bookshop.php';
ob_start(); //démarre la bufferisation

affDebutEnseigneEntete('BookShop | Recherche', false);





if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo '<h1>Réception des données soumises</h1>';

    // foreach
    echo '<h2>Affichage avec foreach :</h2>',
    '<p>';
    foreach ($_POST as $key => $value) {
        echo 'Clé = ', $key, 'Valeur = ', $value, '<br>';
    }
    echo '</p>';

   echo '<h2>Affichage avec var_dump() :</h2>',
'<pre>';
var_dump($_POST);
echo '</pre>';

    

    // print_r()
    echo '<h2>Affichage avec print_r() :</h2>',
'<pre>';
print_r($_POST);
echo '</pre>';

}

// libération des ressources
mysqli_free_result($res);
// déconnexion du serveur de bases de données
mysqli_close($bd);

affFin();

// fin du script --> envoi de la page 
ob_end_flush();





?>
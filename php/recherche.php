<?php
/** 4ème version : liste des livres, résumé et des auteurs */

require_once '../php/bibli_generale.php';
require_once '../php/bibli_bookshop.php';

ob_start(); //démarre la bufferisation


$bd = bdConnect();
affDebutEnseigneEntete('BookShop | Recherche', false, '..');

affFormulaire();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    ValiditeParametre($_POST);
}

    $sql = 'SELECT liID, liTitre, liPrix, liNbPages, liResume, liISBN13, edNom, edWeb, auNom, auPrenom
            FROM livre
            JOIN editeur ON liIDEditeur = edID
            JOIN aut_livre ON liID = al_IDLivre
            JOIN auteur ON auID = al_IDAuteur
            WHERE liID IN (
                SELECT liID
                FROM livre
                JOIN aut_livre ON liID = al_IDLivre
                JOIN auteur ON auID = al_IDAuteur
                WHERE ' . (isset($_POST['type']) && $_POST['type'] == 'auteur' ? 'auNom' : 'liTitre') . ' LIKE "%' . (isset($_POST['quoi']) ? $_POST['quoi'] : '') . '%"
            )
            ORDER BY liID, auNom DESC';



$res = bdSendRequest($bd, $sql);


$lastID = -1;
if (mysqli_num_rows($res) == 0) {
    echo '<p><strong>Aucun résultat trouvé.</strong></p>';
} else {
    while ($t = mysqli_fetch_assoc($res)) {
        if ($t['liID'] != $lastID) {
            if ($lastID != -1) {
                affLivreL(htmlProtegerSorties($livre));
            }
            $lastID = $t['liID'];
            $livre = array( 'id' => $t['liID'],
                            'titre' => $t['liTitre'],
                            'edNom' => $t['edNom'],
                            'edWeb' => trim($t['edWeb']),
                            'pages' => $t['liNbPages'],
                            'ISBN13' => $t['liISBN13'],
                            'prix' => $t['liPrix'],
                            'auteurs' => array(array('prenom' => $t['auPrenom'], 'nom' => $t['auNom'])));
        } else {
            $livre['auteurs'][] = array('prenom' => $t['auPrenom'], 'nom' => $t['auNom']);
        }       
    }
}

if ($lastID != -1) {
    affLivreL(htmlProtegerSorties($livre));
}

// libération des ressources
mysqli_free_result($res);
// déconnexion du serveur de bases de données
mysqli_close($bd);


affPiedFin();

// fin du script --> envoi de la page 
ob_end_flush();

// ----------  Fonctions locales au script ----------- //

/**
 *  Affichage d'un livre.
 *
 * @param   array   $t  tableau associatif des infos sur le livre (id, auteurs(nom, prenom), titre, prix, pages, ISBN13, edWeb, edNom, resume)
 *
 * @return void
 */
function affLivreL(array $t): void {

    echo 
        '<p class="recherche">', 
            '<a class="addToCart" href="#" title="Ajouter au panier"></a>',
            '<a class="addToWishlist" href="#" title="Ajouter à la liste de cadeaux"></a>',
            '<a href="details.php?article=', $t['id'], '"><img src="../images/livres/', $t['id'], 
            '_mini.jpg" alt="',$t['titre'], '"></a>',
            '<strong>', $t['titre'], '</strong> <br>',
            'Écrit par : ';
    $i = 0;
    foreach ($t['auteurs'] as $auteur) {
        if ($i > 0) {
            echo ', ';
        }
        ++$i;
        echo $auteur['prenom'], ' ', $auteur['nom'];
    }
            
    echo    '<br>Éditeur : <a href="http://', $t['edWeb'], '" target="_blank">',
                $t['edNom'], '</a><br>',
            'Prix : ', $t['prix'], '<br>',
            'Pages : ', $t['pages'], '<br>',
            'ISBN13 : ', $t['ISBN13'], '<br>',
        '</p>';
        
}





function affFormulaire(){
    echo '<h3>Recherche par partie du nom d\'un auteur ou du titre</h3>',
        '<form method="POST" action="recherche.php" style="text-align: center;">',
         '<label for="quoi">Rechercher </label>',
         '<input type="text" name="quoi" id="quoi">',
         '<label for="type"> dans </label>',
         '<select name="type" id="type">',
            '<option value="auteur">Auteur</option>',
            '<option value="titre">Titre</option>',
         '</select>',
         '<input type="submit" value="Rechercher" style="font-size: 1.2em; margin-left: 10px;">',
         '</form>';
}

function validiteParametre($post) {
    switch (true) {
        case !isset($post['type']) || !isset($post['quoi']):
            echo '<p style="color: red;" ><strong>Erreur Détectée :</strong><br>',
                 'Il manque le paramètre "type" ou "quoi" dans le formulaire</p>';
            affFin();
            ob_end_flush();
            exit();
        case strlen(trim($post['quoi'])) > 0 && strlen(trim($post['quoi'])) < 2:
            echo '<p style="color: red;" ><strong>Erreur Détectée :</strong><br>',
                 'La chaîne de recherche doit contenir au moins 2 caractères.</p>';
            affFin();
            ob_end_flush();
            exit();
        case empty(trim($post['quoi'])):
            echo '<p style="color: red;" ><strong>Erreur Détectée :</strong><br>',
                 'Le champ de recherche ne peut pas être vide.</p>';
            affFin();
            ob_end_flush();
            exit();
    }

}


?>
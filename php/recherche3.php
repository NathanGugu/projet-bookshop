<?php
/** 3ème version : liste des livres, résumé et des auteurs */

require_once '../php/bibli_generale.php';
require_once '../php/bibli_bookshop.php';

ob_start(); //démarre la bufferisation





$type = $_GET['type'];
$quoi = $_GET['quoi'];

$bd = bdConnect();
mysqli_real_escape_string($bd, $type);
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
                WHERE auNom = "' . $quoi . '"
            )
            ORDER BY liID, auNom DESC';


$res = bdSendRequest($bd, $sql);

affDebutEnseigneEntete('BookShop | Recherche', false);

switch (true) {
    case count($_GET) != 2:
        echo '<p style="color: red;" ><strong>Erreur Détectée :</strong><br>',
             'Il faut exactement 2 paramètres dans l\'URL</p>';
    case !isset($_GET['type']):
        echo '<p style="color: red;" ><strong>Erreur Détectée :</strong><br>',
             'Il manque le paramètre "type" dans l\'URL</p>';
    case !isset($_GET['quoi']):
        echo '<p style="color: red;" ><strong>Erreur Détectée :</strong><br>',
             'Il manque le paramètre "quoi" dans l\'URL</p>';
    case $_GET['type'] !== 'auteur':
        echo '<p style="color: red;" ><strong>Erreur Détectée :</strong><br>',
             'Le paramètre "type" doit être égal à "auteur" </p>';
        exit();
}

$lastID = -1;
while ($t = mysqli_fetch_assoc($res)) {
    if ($t['liID'] != $lastID) {
        if ($lastID != -1) {
            echo '<strong>Livre(s) écrit(s) par l\'auteur de nom ','"', $_GET['quoi'], '"','</strong><br>',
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
    }
    else {
        $livre['auteurs'][] = array('prenom' => $t['auPrenom'], 'nom' => $t['auNom']);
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
            '_mini.jpg" alt="',
            $t['titre'], '"></a>',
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


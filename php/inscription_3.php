<?php

require_once '../php/bibli_generale.php';
require_once '../php/bibli_bookshop.php';
ob_start(); //démarre la bufferisation

affDebutEnseigneEntete('BookShop | Recherche', false);

verificationFormulaire($_POST);

// libération des ressources
mysqli_free_result($res);
// déconnexion du serveur de bases de données
mysqli_close($bd);

affFin();

// fin du script --> envoi de la page 
ob_end_flush();

function verificationFormulaire($data) {
        $errors = [];
        echo '<h2>Vérification des données reçues</h2>';
        // Vérification des champs nom et prénom
        if (empty($data['nom'])) {
            $errors[] = '- Le nom ne doit pas être vide.';
            
        }
        if (empty($data['prenom'])) {
            $errors[] = '- Le prénom ne doit pas être vide.';
            
        }
        if (!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/", $data['nom'])) {
            $errors[] = '- Le nom ne doit contenir que des lettres, espaces, tirets ou apostrophes.';
            
        }
        if (!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/", $data['prenom'])) {
            $errors[] = '- Le prénom ne doit contenir que des lettres, espaces, tirets ou apostrophes.';
            
        }
    
        // Vérification de l'adresse email
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = '- L\'adresse email n\'est pas valide.';
            
        }
    
        // Vérification de la date de naissance
        $dateNaissance = str_replace('-', '', $data['naissance']);
        if (strlen($dateNaissance) !== 8 || !checkdate(substr($dateNaissance, 4, 2), substr($dateNaissance, 6, 2), substr($dateNaissance, 0, 4))) {
            $errors[] = '- La date de naissance n\'est pas valide.';
           
        } else {
            $anneeNaissance = (int)substr($dateNaissance, 0, 4);
            $moisJourNaissance = substr($dateNaissance, 4, 4);
            $age = (int)date('Y') - $anneeNaissance;
            if ($age < 15 || ($age === 15 && date('md') < $moisJourNaissance)) {
                $errors[] = '- Vous devez avoir au moins 15 ans.';
                
            }
        }
    
        // Vérification des mots de passe
        if (strlen($data['pass1']) < 4) {
            $errors[] = '- Le mot de passe doit contenir au moins 4 caractères.';
            
        }
        if ($data['pass1'] !== $data['pass2']) {
            $errors[] = '- Les mots de passe ne correspondent pas.';
            
        }
    
        // Vérification des longueurs des champs
        if (strlen($data['nom']) > 50 || strlen($data['prenom']) > 50 || strlen($data['email']) > 100 || strlen($data['telephone']) > 15) {
            $errors[] = '- Un ou plusieurs champs dépassent la longueur maximale autorisée.';
            
        }
    
        // Si des erreurs de type "étourderie" sont détectées, les afficher
        if (!empty($errors)) {
            echo '<table class="errorInscription">',
                '<thead><tr><th><strong>Les erreurs suivantes ont été relevées lors de votre inscription :</strong></th></tr></thead>';
            foreach ($errors as $error) {
                echo '<tr><td>', $error, '</td></tr>';
            }
            echo '</table>';
            
        }
    
        // Vérification de l'unicité de l'email dans la base de données
        $bd = bdConnect();
        $sql = 'SELECT cliEmail FROM client WHERE cliEmail = \'' . $data['email'] . '\'';
        $res = bdSendRequest($bd, $sql);
        if (mysqli_num_rows($res) != 0) {
            header('Location: ../index.php');
            exit;
        }
    
        $_POST['naissance'] = str_replace('-', '', $_POST['naissance']);
        $hashedPassword = password_hash($_POST['pass1'], PASSWORD_DEFAULT);
        $sql1 = "INSERT INTO client (cliEmail, cliTelephone, cliPassword, cliPrenom, cliNom, cliDateNaissance) VALUES ('{$_POST['email']}', '{$_POST['telephone']}', '{$hashedPassword}', '{$_POST['prenom']}', '{$_POST['nom']}', '{$_POST['naissance']}')";
    
                if (empty($errors)) {
                        $res1 = bdSendRequest($bd, $sql1);
                                echo '<p>Un nouvel utilisateur a été ajouté dans la table "client" de la base données.</p>';
                }

    }




?>
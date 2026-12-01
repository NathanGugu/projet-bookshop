<?php

require_once '../php/bibli_generale.php';
require_once '../php/bibli_bookshop.php';
ob_start(); //démarre la bufferisation

session_start(); // Démarre la session
$bd = bdConnect();

affDebutEnseigneEntete('BookShop | Recherche', false);

if (isset($_POST['btnInscription'])) {
        
        // Vérification anti-piratage

        if (!isset($_POST['cbCGU']) || $_POST['cbCGU'] != 1) {
            sessionExit();
        }

        affFormulaireL($errors);
        if (empty($errors)) {
            $email = mysqli_real_escape_string($bd, $_POST['email']);
            $sql = "SELECT cliID FROM client WHERE cliEmail = '$email'";
            $res = bdSendRequest($bd, $sql);
            if ($row = mysqli_fetch_assoc($res)) {
                $_SESSION['cliID'] = $row['cliID'];
            }
        }
    }

// libération des ressources
if (isset($res)) {
    mysqli_free_result($res);
}
// déconnexion du serveur de bases de données
mysqli_close($bd);

affFin();

// fin du script --> envoi de la page 
ob_end_flush();

function traitementInscription($data){
        $errors = [];
        echo '<h2>Vérification des données reçues</h2>';
        // Vérification des champs nom et prénom
        if (empty($data['nom'])) {
            $errors[] = '- Le nom ne doit pas être vide.';
            $bool = false;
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

        // Vérification du numéro de téléphone
        if (!preg_match("/^(\d{2}\.){4}\d{2}$/", $data['telephone'])) {
            $errors[] = '- Le numéro de téléphone doit respecter le format : 03.81.66.64.52.';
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
                header('Location: ./protegee.php');
            }

        return $errors;
}

    function affFormulaireL($errors = []) {
        $errors = traitementInscription($_POST);
        // Affichage des erreurs
        if (!empty($errors)) {
            echo '<table class="errorInscription">',
            '<thead><tr><th><strong>Les erreurs suivantes ont été relevées lors de votre inscription :</strong></th></tr></thead>';
            foreach ($errors as $error) {
                echo '<tr><td>', $error, '</td></tr>';
            }
            echo '</table>';
        }
        // Pré-remplissage des champs en cas d'erreur
        $nom = isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '';
        $prenom = isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : '';
        $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
        $telephone = isset($_POST['telephone']) ? htmlspecialchars($_POST['telephone']) : '';
        $naissance = isset($_POST['naissance']) ? htmlspecialchars($_POST['naissance']) : '';
        $pass1 = isset($_POST['pass1']) ? htmlspecialchars($_POST['pass1']) : '';
        $pass2 = isset($_POST['pass2']) ? htmlspecialchars($_POST['pass2']) : '';

        echo <<<HTML
        <form method="post" action="../php/inscription.php">

<section>

<h2>Informations personnelles</h2>

<p>Merci de remplir les informations suivantes (tous les champs sont obligatoires) </p>
    
    <table>
        <tr>
            <td>Votre nom :</td>
            <td><input type="text" name="nom" value="$nom" required></td>
        </tr>
        <tr>
            <td>Votre prenom :</td>
            <td><input type="text" name="prenom" value="$prenom" required></td>
        </tr>
        <tr>
            <td>Votre adresse email :</td>
            <td><input type="email" name="email" value="$email" placeholder="xxx@yyy.zz" required></td>
        </tr>
        <tr>
            <td>Votre numéro de téléphone :</td>
            <td><input type="tel" name="telephone" value="$telephone" placeholder="Format : 03.81.66.64.52" pattern="^(\d{2}\.){4}\d{2}$" required></td>
        </tr>
        <tr>
            <td>Votre date de naissance :</td>
            <td><input type="date" name="naissance" value="$naissance" required></td>
        </tr>
        <tr>
            <td>Choisissez un mot de passe :</td>
            <td><input type="password" name="pass1" value="" placeholder="4 caractères minimum" required></td>
        </tr>
        <tr>
            <td>Répétez le mot de passe :</td>
            <td><input type="password" name="pass2" value="" required></td>
        </tr>
    </table>

</section>

<section>
    <h2>Validation</h2>

    <p>
        <input type="checkbox" name="cbCGU" id="condUsage" value="1" required><label for="condUsage">J'ai bien lu et j'accepte les conditions générales d'utilisation.</label>
    </p>

    <p>
        <input type="submit" name="btnInscription" value="S'inscrire">
        <input type="reset" value="Réinitialiser">
    </p>
</section>

</form>
HTML;
    }





?>
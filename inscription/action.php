<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Agency - Start Bootstrap Theme</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="../css/styles.css" rel="stylesheet" />

    </head>
    <body id="page-top">
        <div class="container d-flex justify-content-center align-items-center vh-100">
            <div class="card p-4 shadow-lg text-center" style="max-width: 600px; width: 100%;">
                <h2 class="text-primary">Informations enregistrées</h2>
                <!-- Affichage page web
                Bonjour, <php echo htmlspecialchars($_POST['pseudo']); ?>.-->
                <p><strong>Prénom :</strong> <?php echo htmlspecialchars($_POST['prenom']); ?></p>
                <p><strong>Nom :</strong> <?php echo htmlspecialchars($_POST['nom']); ?></p>
                <p><strong>Pseudo :</strong> <?php echo htmlspecialchars($_POST['pseudo']); ?></p>
                <p><strong>Email :</strong> <?php echo htmlspecialchars($_POST['email']); ?></p>
                <p><strong>Code d'inscription :</strong> <?php echo htmlspecialchars($_POST['code']); ?></p>
                <a href="inscription.php" class="btn btn-primary w-100">Retour</a>
                <a href="../index.php" class="btn btn-secondary w-100">Acceuil</a>
            </div>
        </div>
         
        <?php //recuperation des données sur le formulaire
        if ($_POST['nom'] && $_POST['prenom'] && $_POST['pseudo'] && $_POST['email'] && $_POST['mdp']  && $_POST['mdpcf'] && $_POST['code']){
            $nom = htmlspecialchars(addslashes($_POST['nom']));
            $prenom = htmlspecialchars(addslashes($_POST['prenom']));
            $pseudo = htmlspecialchars(addslashes($_POST['pseudo']));
            $email = htmlspecialchars(addslashes($_POST['email']));
            $mdp = htmlspecialchars(addslashes($_POST['mdp']));
            $mdpcf = htmlspecialchars(addslashes($_POST['mdpcf']));
            $code = htmlspecialchars(addslashes($_POST['code']));
        } else {
            echo '<div class="alert alert-danger text-center" role="alert">Veuillez remplir tous les champs.</div>';;
            echo "<a href='inscription.php'> retour </a>";
            exit();
        }

        $mysqli = new mysqli('localhost','e22310467sql','Ythp5eq9','e22310467_db2');
        if ($mysqli->connect_errno)
        {
        // Affichage d'un message d'erreur
        echo "Error: Problème de connexion à la BDD \n";
        echo "Errno: " . $mysqli->connect_errno . "\n";
        echo "Error: " . $mysqli->connect_error . "\n";
        // Arrêt du chargement de la page
        exit();
        }
        // Instructions PHP à ajouter pour l'encodage utf8 du jeu de caractères
        if (!$mysqli->set_charset("utf8")) {
        printf("Pb de chargement du jeu de car. utf8 : %s\n", $mysqli->error);
        exit();
        }

        //les requêtes
        $creationcompte = "INSERT INTO t_compte_cpt VALUES ('" . $pseudo . "', MD5('" . $mdp. "'));";
        $creationprofil="INSERT INTO t_profil_pfl VALUES ('" . $nom . "','" . $prenom . "','" . $email . "','R','D',curdate(),'" . $pseudo . "');";
        $reccode="SELECT cfg_code_dinscription FROM t_configuration_cfg ; ";
        $doublon="SELECT cpt_pseudo FROM `t_compte_cpt` WHERE cpt_pseudo='" . $pseudo . "';";


         //Vérification du doublon de compte
        $resultdouble = $mysqli->query($doublon);

        if ($resultdouble == false){
            echo "Error: La requête a echoué \n";
            echo "Errno: " . $mysqli->errno . "\n";
            echo "Error: " . $mysqli->error . "\n";
            exit();
        }

        if (($resultdouble->fetch_assoc()) != null){
            echo'<div class="alert alert-warning text-center" role="alert">Le pseudo existe déjà .</div>';
            echo "<a href='inscription.php'> retour </a>";
            exit();
        }

        

        //Vérification des deux mot de passe

        if (strcmp($mdp ,$mdpcf )!=0) {
            echo  '<div class="alert alert-danger text-center" role="alert">Les deux mots de passe fournis ne sont pas identiques. .</div>';
            echo "<a href='inscription.php'> retour </a>";
            exit();
        }

        //Exécution du vérification du doublon de compte (retour de la requête != null)
        $resultreccode = $mysqli->query($reccode);

        if ($resultreccode == false){
            echo "Error: La requête a echoué \n";
            echo "Errno: " . $mysqli->errno . "\n";
            echo "Error: " . $mysqli->error . "\n";
            exit();
        } else {
            
            $row = $resultreccode->fetch_assoc(); // Récupère la première ligne
            $reccode = $row['cfg_code_dinscription']; // Récupère la valeur du code
        }

        //la comparaison du code saisi par l'utilisateur et le code de la base de données
        if (strcmp($reccode, $code) !== 0) {
            echo '<div class="alert alert-danger text-center" role="alert">Le code d\'inscription est incorrect.</div>';
            echo "<a href='inscription.php'> retour </a>";
            exit();
        }




        //Exécuter la requête d'insertion du compte
        $resultcreacpt = $mysqli->query($creationcompte);

        if ($resultcreacpt == false){
            echo "Error: La requête a echoué \n";
            echo "Errno: " . $mysqli->errno . "\n";
            echo "Error: " . $mysqli->error . "\n";
            exit();
        } else {
            echo '<div class="alert alert-success text-center" role="alert">Compte créé avec succès.</div>';
        }

        //Exécuter la requête d'insertion du profil + Suppression compte si erreur d'exécution
        $resultcreapfl = $mysqli->query($creationprofil);

        if ($resultcreapfl == false){
            echo "Error: La requête a echoué \n";
            echo "Errno: " . $mysqli->errno . "\n";
            echo "Error: " . $mysqli->error . "\n";
            $deletecompte = "DELETE FROM t_compte_cpt WHERE cpt_pseudo = '" . $pseudo . "';";
            $deletecreacpt = $mysqli->query($deletecompte);
            if ($deletecreacpt == false){
                echo "Error: La requête a echoué \n";
                echo "Errno: " . $mysqli->errno . "\n";
                echo "Error: " . $mysqli->error . "\n";
                exit();
            } else {
                echo 'ttt';
            }
            // Suppression compte si erreur d'exécution
            exit();
        } else {
            echo '<div class="alert alert-success text-center" role="alert">Profil créé avec succès.</div>';
        }


        echo '<div class="alert alert-info text-center" role="alert">Veuillez attendre l\'activation de votre compte par un gestionnaire.</div>';

        $mysqli->close();
        ?>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
            
    </body>
</html>

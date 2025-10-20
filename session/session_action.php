<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title> Guy Hoquet </title>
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
        <?php
                //Ouverture d'une session
            session_start();
                /*Affectation dans des variables du pseudo/mot de passe s'ils existent,
                affichage d'un message sinon*/
            if (!empty($_POST["pseudo"]) &&!empty($_POST["mdp"])){
                $id= trim($_POST["pseudo"]);
                $motdepasse=trim($_POST["mdp"]);
                // A COMPLETER...

                // Connexion à la base MariaDB
                $mysqli = new mysqli('localhost','e22310467sql','Ythp5eq9','e22310467_db2');
                if ($mysqli->connect_errno) {
                // Affichage d'un message d'erreur
                    echo "Error: Problème de connexion à la BDD \n";
                // Arrêt du chargement de la page
                    exit();
                }

                // Instruction à rajouter depuis PHP 8.1
                mysqli_report(MYSQLI_REPORT_OFF);

                $sql = "SELECT cpt_pseudo, cpt_mot_de_passe,pfl_validite,pfl_role FROM t_compte_cpt 
                        JOIN t_profil_pfl USING (cpt_pseudo)
                        WHERE cpt_pseudo = '" . $id . "' AND cpt_mot_de_passe = MD5('" . $motdepasse . "') AND pfl_validite = 'A'";

                /* 1) Requête SQL n° 1) incomplète de recherche du compte utilisateur à partir
                des pseudo / mot de passe saisis */
                
                //echo($sql);
                /* 1bis) A NOTER : on préparera plutôt une requête SQL n° 1bis) complète avec
                une jointure pour rechercher si un compte utilisateur valide ('A') existe dans
                la table des données des profils et récupérer aussi son rôle à partir des
                pseudo / mot de passe saisis */
                /* Exécution de la requête pour vérifier si le compte (=pseudo+mdp) existe !*/
                $resultat = $mysqli->query($sql);
                if ($resultat==false) {
                    // La requête a echoué
                    echo "Error: Problème d'accès à la base \n";
                    exit();
                }
                else {
                /* A NOTER : si on a complété la requête n° 1) proposée, on peut aussi
                récupérer et tester la validité du profil, en faisant, par exemple :*/
                    $ligne=$resultat->fetch_assoc();
                    if($resultat->num_rows == 1 && $ligne["pfl_validite"]=='A'){
                        //Mise à jour des données de la session
                        $_SESSION['login']=$id;
                        $_SESSION['role']=$ligne["pfl_role"];
                        header("Location:admin_accueil.php");
                    }
                    
                    /* Dans le cas de la requête n° 1) non complétée ou n° 1bis), on teste si
                    une ligne de résultat a été renvoyée, c'est à dire si le compte
                    existe bien (n° 1)) et est activé (n° 1bis)) :
                    */
                    
                    else {
                        // aucune ligne retournée
                        // => le compte n'existe pas ou n'est pas valide
                        echo '
                        <div class="container mt-5">
                            <div class="alert alert-danger text-center" role="alert">
                                <h4 class="alert-heading">Erreur de connexion</h4>
                                <p>Pseudo/mot de passe incorrect(s) ou profil inconnu !</p>
                                <hr>
                                <a href="./session.php" class="btn btn-primary">Réessayer</a>
                            </div>
                        </div>';
                    }
                //Fermeture de la communication avec la base MariaDB
            
                }
                $mysqli->close();
            }
        ?>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
                <!-- Core theme JS-->
                <script src="../js/scripts.js"></script>
                <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
                <!-- * *                               SB Forms JS                               * *-->
                <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
                <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
                <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
            
    </body>
</html>
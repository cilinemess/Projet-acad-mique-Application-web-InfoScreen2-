<?php
        /* Vérification ci-dessous à faire sur toutes les pages dont l'accès est
        autorisé à un utilisateur connecté. */
        session_start();
        if(!isset($_SESSION['login']) || !isset($_SESSION['role']) || $_SESSION['role'] !=='G')   { //A COMPLETER pour tester aussi le rôle...
          //Si la session n'est pas ouverte, redirection vers la page du formulaire
          header("Location:session.php");
          exit();
        }
        ?>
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
        /* Code PHP permettant de souhaiter la bienvenue à l’utilisateur connecté et
        d’afficher le détail de son profil. */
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
                //echo ("Connexion BDD réussie !");
            mysqli_report(MYSQLI_REPORT_OFF);

            if($_POST['pseudosel'])
            {
                $pseudo_choisi=$_POST['pseudosel'];

            }
            $sql="SELECT * FROM t_profil_pfl WHERE cpt_pseudo='".$pseudo_choisi ."';";
            echo("<br>");
            if (!$resultat=$mysqli -> query($sql))
            {
                echo "Error:Problème! \n";
                echo "Query:" .$sql. "\n";
                echo "Query:" .$mysqli->errno. "\n";
                echo "Query:" .$mysqli->error. "\n";
                exit();

            }
            else
            {
                $ligne=$resultat->fetch_assoc();
                if($ligne['pfl_validite']=='A'){
                    $sql2="UPDATE t_profil_pfl SET pfl_validite ='D' WHERE cpt_pseudo='" .$pseudo_choisi."';";
                }
                else
                    {
                        $sql2="UPDATE t_profil_pfl SET pfl_validite ='A' WHERE cpt_pseudo='" .$pseudo_choisi."';";
                    }
                if(!$resultat2=$mysqli -> query($sql2))
                {
                    echo "Error:Problème! \n";
                    echo "Query:" .$sql. "\n";
                    echo "Query:" .$mysqli->errno. "\n";
                    echo "Query:" .$mysqli->error. "\n";
                    exit();
                }
                else{
                    header("Location:affichage_compte.php");
                }
                }

            $mysqli->close();
        ?>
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
    
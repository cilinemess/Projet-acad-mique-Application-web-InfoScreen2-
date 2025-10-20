<?php
        /* Vérification ci-dessous à faire sur toutes les pages dont l'accès est
        autorisé à un utilisateur connecté. */
        session_start();
        if(!isset($_SESSION['login']) || !isset($_SESSION['role']) || $_SESSION['role'] !=='R')   { //A COMPLETER pour tester aussi le rôle...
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

            if($_POST['ctginfsel'])
            {
                $categorie_choisi=$_POST['ctginfsel'];

            }else if ($_POST['nbctgchoisi']){
                $categorie_choisi=$_POST['nbctgchoisi'];
            }
            $sql="SELECT ctg_id FROM t_categorie_ctg WHERE ctg_id= '" .$categorie_choisi."';";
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
                    $sql4="DELETE FROM t_liste_lst WHERE ctg_id='" .$categorie_choisi."';";
                    if(!$resultat4=$mysqli -> query($sql4))
                {
                    echo "Error:Problème! \n";
                    echo "Query:" .$sql. "\n";
                    echo "Query:" .$mysqli->errno. "\n";
                    echo "Query:" .$mysqli->error. "\n";
                    exit();
                }
            
                    $sql2="DELETE FROM t_information_inf WHERE ctg_id='" .$categorie_choisi."';";
                    if(!$resultat2=$mysqli -> query($sql2))
                {
                    echo "Error:Problème! \n";
                    echo "Query:" .$sql. "\n";
                    echo "Query:" .$mysqli->errno. "\n";
                    echo "Query:" .$mysqli->error. "\n";
                    exit();
                }
                    $sql3="DELETE FROM t_categorie_ctg WHERE ctg_id='" .$categorie_choisi."';";
                    if(!$resultat3=$mysqli -> query($sql3))
                {
                    echo "Error:Problème! \n";
                    echo "Query:" .$sql. "\n";
                    echo "Query:" .$mysqli->errno. "\n";
                    echo "Query:" .$mysqli->error. "\n";
                    exit();
                }
                else{
                    header("Location:affichage_categories.php");
                }
            }

            if(empty($_POST['intitule']) || empty( $_POST['statut']))
            {   echo "Veuillez remplir  les champs de saisie s'il vous plait <br>";
                echo "<a href='admin_categories.php'>Retour</a>";
                exit();
            }else{
                $intitule_saisi=htmlspecialchars(addslashes($_POST['intitule']));
                $statut_saisi=htmlspecialchars(addslashes($_POST['statut']));



                $sql4="INSERT INTO t_categorie_ctg VALUES (NULL,'" .$intitule_saisi."','" .$statut_saisi."',curdate());";
                    if(!$resultat4=$mysqli -> query($sql4))
                {
                    echo "Error:Problème! \n";
                    echo "Query:" .$sql. "\n";
                    echo "Query:" .$mysqli->errno. "\n";
                    echo "Query:" .$mysqli->error. "\n";
                    exit();
                }else{
                    header("Location:affichage_categories.php");
                    exit();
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
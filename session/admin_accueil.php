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
        /* Vérification ci-dessous à faire sur toutes les pages dont l'accès est
        autorisé à un utilisateur connecté. */
        session_start();
        if(!isset($_SESSION['login']) || !isset($_SESSION['role'])) { //A COMPLETER pour tester aussi le rôle...
          //Si la session n'est pas ouverte, redirection vers la page du formulaire
          header("Location:session.php");
          exit();
        }
        ?>
        <html>
        <head>
        <!--entête du fichier HTML-->
        </head>
        <body>
        <!--contenu du fichier HTML-->
        <h1 style="text-align: center; font-size: 2.5em; color:rgb(64, 92, 33); margin-top: 20px;">ESPACE ADMINISTRATION</h1>
        <!--Suite du contenu du fichier HTML-->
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


            if($_SESSION['role']=='G'){
              echo '
              <div class="container mt-4 gestionnaire">
                  <div class="d-flex justify-content-between mb-4">
                      <a href="affichage_compte.php" class="btn btn-light">Comptes</a>
                      <a href="deconnexion.php" class="btn btn-light">Déconnexion</a>
                  </div>
                  <div class="card mb-4">
                      <div class="card-header">
                          <h2>Espace Gestionnaire</h2>
                      </div>
                      <div class="card-body">
              ';
                $requete0= "SELECT * FROM t_profil_pfl WHERE cpt_pseudo='" . $_SESSION['login'] . "';";
                //echo($requete0);
                $resultat0 = $mysqli->query($requete0);
                if ($resultat0 == false) {
                  // La requête a échoué
                  echo "Error: Problème d'accès à la base \n";
                  exit();
                } else{
                  //echo"requete réussie";
                  $profil = $resultat0->fetch_assoc(); // récupère le profil sous forme de tableau associatif
                  echo "<p><strong>Bienvenue " . htmlspecialchars($profil['pfl_prenom']) . " " . htmlspecialchars($profil['pfl_nom']) . " dans ton espace privé</strong></p>";
                  echo "<p><strong>Email:</strong> " . htmlspecialchars($profil['pfl_email']) . "</p>";
                  echo "<p><strong>Date de création:</strong> " . htmlspecialchars($profil['pfl_date']) . "</p>";
                  echo "<p><strong>Pseudo:</strong> " . htmlspecialchars($profil['cpt_pseudo']) . "</p>";
                  
                } 
              echo '</div></div>';
              $requete1="SELECT COUNT(*) AS nbcomptes FROM t_compte_cpt ;";
              //echo($requete2);
              $resultat1 = $mysqli->query($requete1);
                if ($resultat1 == false) {
                  // La requête a échoué
                  echo "Error: Problème d'accès à la base \n";
                  exit();
                }else{
                  $ligne = $resultat1->fetch_assoc();
                  $nombrecomptes = $ligne['nbcomptes'];
                  echo "<div class='alert alert-info'><strong>Le nombre de comptes est : </strong>" . $nombrecomptes . "</div>";
                }
                $requete2="SELECT COUNT(*) AS nbprofils FROM t_profil_pfl ;";
                //echo($requete3);
                $resultat2 = $mysqli->query($requete2);
                if ($resultat2 == false) {
                  // La requête a échoué
                  echo "Error: Problème d'accès à la base \n";
                  exit();
                }else{
                  $ligne = $resultat2->fetch_assoc();
                  $nombreprofils = $ligne['nbprofils'];
                  echo "<div class='alert alert-info'><strong>Le nombre de profils est : </strong>" . $nombreprofils . "</div>";
                  //balak attetudh attqadedh le nombre de comptes et de profils à cause la requete 'ni n delete nelhara avant
                  //demander à Valérie si on doit bien vérifier ici que le nombre de comptes et de profils est bien le meme
                }


            }elseif($_SESSION['role']=='R'){
              echo '
              <div class="container mt-4 redacteur">
                  <div class="d-flex justify-content-between mb-4">
                      <a href="affichage_categories.php" class="btn btn-light">Catégories</a>
                      <a href="deconnexion.php" class="btn btn-light">Déconnexion</a>
                  </div>
                  <div class="card mb-4">
                      <div class="card-header">
                          <h2>Espace Rédacteur</h2>
                      </div>
                      <div class="card-body">
              ';
                $requete = "SELECT * FROM t_profil_pfl WHERE cpt_pseudo='" . $_SESSION['login'] . "';";
                //echo($requete);
                $resultat = $mysqli->query($requete);
                if ($resultat == false) {
                  // La requête a échoué
                  echo "Error: Problème d'accès à la base \n";
                  exit();
                } else{
                  //echo"requete réussie";
                  $profil = $resultat->fetch_assoc(); // récupère le profil sous forme de tableau associatif
                  
                  echo "<p><strong>Bienvenue " . htmlspecialchars($profil['pfl_prenom']) . " " . htmlspecialchars($profil['pfl_nom']) . " dans ton espace privé</strong></p>";
                  echo "<p><strong>Email:</strong> " . htmlspecialchars($profil['pfl_email']) . "</p>";
                  echo "<p><strong>Date de création:</strong> " . htmlspecialchars($profil['pfl_date']) . "</p>";
                  echo "<p><strong>Pseudo:</strong> " . htmlspecialchars($profil['cpt_pseudo']) . "</p>";
                }  
                echo '</div></div>';  

            }else{
                echo"<h3>Statut non valide</h3>";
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
            <?php
            $mysqli->close();
            ?>
    </body>
</html>
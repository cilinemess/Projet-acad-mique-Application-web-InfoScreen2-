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

        $requete="SELECT ctg_id,ctg_intitule,ctg_statut_autorise,inf_texte,cpt_pseudo FROM t_categorie_ctg LEFT JOIN t_information_inf USING(ctg_id);";
                            
            //echo ($requete);
            $result1 = $mysqli->query($requete);
            
            if ($result1 == false) //Erreur lors de l’exécution de la requête
            { // La requête a echoué
            echo "Error: La requête a echoué \n";
            echo "Errno: " . $mysqli->errno . "\n";
            echo "Error: " . $mysqli->error . "\n";
            exit();
            }
            else //La requête s’est bien exécutée (<=> couleur verte dans phpmyadmin)
            {   if ($result1->num_rows == 0) {
                        echo "Aucune ligne !";
                    } else {
                        echo '<div class="d-flex justify-content-end">
                        <a href="admin_accueil.php" class="btn btn-light">Retour</a>
                        </div>';
                        echo "
                    <div class='container my-4'>
                        <div class='row justify-content-center'>
                            <div class='col-md-6'>
                                <div class='card shadow'>
                                    <div class='card-header bg-primary text-white text-center'>
                                        <h5 class='mb-0'>Ajouter une Catégorie</h5>
                                    </div>
                                    <div class='card-body'>
                                        <form action='categories_action.php' method='POST'>
                                            <div class='mb-3'>
                                                <label for='intitule' class='form-label'>Intitulé</label>
                                                <input type='text' class='form-control' id='intitule' name='intitule' placeholder='Ex: Sport'>
                                            </div>
                                            <div class='mb-3'>
                                                <label for='statut' class='form-label'>Statut</label>
                                                <input type='text' class='form-control' id='statut' name='statut' placeholder='Ex: actif/inactif'>
                                            </div>
                                            <div class='text-center'>
                                                <button type='submit' class='btn btn-success' name='Ajouter'>Ajouter</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    ";

                    echo "<br />";
                    echo "<div class='container my-5'>
                    <div class='row justify-content-center'>
                        <div class='col-lg-10'>
                            <div class='card shadow'>
                                <div class='card-header bg-primary text-white text-center'>
                                    <h4 class='mb-0'>Liste des Profils</h4>
                                </div>
                                <div class='card-body'>
                                    <div class='table-responsive'>
                                        <table class='table table-bordered table-hover text-center table-striped align-middle'>
                                            <thead class='table-light'>
                                                <tr>
                                                    <th>numéro</th>
                                                    <th>Intitulé</th>
                                                    <th>statut(Rédacteur/Géstionnaire)</th>
                                                    <th>information</th>
                                                    <th>Auteur</th>
                                                    <th>Action</th>
                                                  
                                                </tr>
                                            </thead>
                                            <tbody>";
                    while ($ctginf = $result1->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $ctginf['ctg_id'] . "</td>";
                        echo "<td>" . $ctginf['ctg_intitule'] . "</td>";
                        echo "<td>" . $ctginf['ctg_statut_autorise'] . "</td>";
                        echo "<td>" . $ctginf['inf_texte'] . "</td>";
                        echo "<td>" . $ctginf['cpt_pseudo'] . "</td>";

                        echo "<td>";
                            echo "<form action='categories_action.php' method='POST'>";
                            echo "<input type='hidden' name='ctginfsel' value='".$ctginf['ctg_id']."'/>";
                            echo"<button type='submit' class='btn btn-default' name='supprimer'>supprimer </button>";
                            echo "</form>";
                        echo ("</td>");
                        echo ("</tr>");
                    }
                    echo "                      </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>";

                    echo ("<br>");
                    echo "
                    <div class='container my-4'>
                        <div class='row justify-content-center'>
                            <div class='col-md-6'>
                                <div class='card shadow'>
                                    <div class='card-header bg-danger text-white text-center'>
                                        <h5 class='mb-0'>Supprimer une Catégorie</h5>
                                    </div>
                                    <div class='card-body'>
                                        <form action='categories_action.php' method='POST'>
                                            <div class='mb-3'>
                                                <label for='nbctgchoisi' class='form-label'>Catégorie à supprimer</label>
                                                <input type='text' class='form-control' id='nbctgchoisi' name='nbctgchoisi' placeholder='ID de la catégorie'>
                                            </div>
                                            <div class='text-center'>
                                                <button type='submit' class='btn btn-danger' name='supprimer'>Supprimer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    ";


                   
            }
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
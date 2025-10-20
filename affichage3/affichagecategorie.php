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

        <div class="container mt-5">
            <div class="text-center p-3 bg-primary text-white rounded">
                <h1>affichage des categories</h1>
            </div>
        </div>
        <div class="container mt-3">
            <div class="d-flex justify-content-end">
                <a href="../index.php" class="btn btn-outline-secondary">Retour</a>
            </div>
        </div>

        <div class="container mt-4">
            <div class="card">
                <div class="card-body">
                    <p class="lead">Vous trouverez ici toutes les informations concernant nos catégories.</p>
                    
                    <?php

                    // Niveau 3 de difficulté ==> récupération du paramètre passé dans l'URL de la page Web + test

                        // Ouverture de l'accès à la BDD
                        $mysqli = new mysqli('localhost','e22310467sql','Ythp5eq9','e22310467_db2');
                        // Test de la bonne ouverture de l'accès à la BDD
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
                        // Préparation de la 1ère requête SQL pour récupérer l'identifiant et l'intitulé de toutes les catgories (8 maximum)
                        $requete1="SELECT ctg_id,ctg_intitule FROM t_categorie_ctg; ";

                        //echo ($requete1);

                        // Exécution de la 1ère requête SQL
                        $result1 = $mysqli->query($requete1);

                        // Traitement suite à l'exécution de la 1ère requête SQL
                        if( $result1 == false ) //Erreur lors de l’exécution de la requête
                        {
                            // La requête a echoué (<=> couleur rouge dans phpmyadmin)
                            echo "Error: La requête a échoué \n";
                            echo "Errno: " . $mysqli->errno . "\n";
                            echo "Error: " . $mysqli->error . "\n";
                            exit();
                        }
                        else //La requête s’est bien exécutée (<=> couleur verte dans phpmyadmin)
                        {
                        
                            // Si aucune ligne de résultat
                            if( $result1->num_rows == 0){
                                echo("Aucune catégorie \n");
                            }
                            else{
                                if(isset($_GET['indice']))
                                    {
                                        echo ("Valeur de indice : ");
                                        echo ($_GET['indice']);
                                        echo ("<br />");
                                        }
                                        else {
                                        echo ("Vous avez oublié le paramètre !");
                                        exit();
                                    }
                                $id = array();
                                $titre = array();
                                $i = 0;
                                // Boucle de remplissage
                                while( $row = $result1->fetch_assoc()  ){
                                // du tableau PHP $id pour stocker les identifiants des catégories existantes
                                $id[$i] = $row['ctg_id'];
                                // et du tableau $titre pour récupérer les intitulés des catégories
                                $titre[$i] = $row['ctg_intitule'];
                                //echo "ID: " . $id[$i] . " - Intitulé: " . $titre[$i] . "<br />";
                                $i++;

                                }
                                echo"<br>";

                                // Affichage de l'intitulé de la catégorie
                                echo "<h3>Le nom de la  catégorie : " . $titre[$_GET['indice']] . "</h3>";
                            }
                            

                        }
                        

                        // Préparation de la 2ème requête SQL pour récupérer les informations de la catégorie dont on connaît l'identifiant
                        $requete2="SELECT inf_texte FROM t_categorie_ctg JOIN t_information_inf USING (ctg_id) WHERE ctg_id ='" . $id[$_GET['indice']] . "'; ";
                        // Niveau 1 de difficulté ==> identifiant stocké dans la case $id[0] pour le fichier affichagecategorie.php
                        // Niveau 2 de difficulté ==> identifiant stocké dans la case $id[0] pour le fichier affichagecategorie.php
                        // Niveau 3 de difficulté ==> identifiant stocké dans la case $id[$_GET['indice']]
                        // A COMPLETER

                        //echo ($requete2);

                        // Exécution de la 2ème requête SQL
                        $result2 = $mysqli->query($requete2);
                        // A COMPLETER

                        // Traitement suite à l'exécution de la 1ère requête SQL
                        if( $result2 == false ) //Erreur lors de l’exécution de la requête
                        {
                        // La requête a echoué (<=> couleur rouge dans phpmyadmin)
                                echo "Error: La requête a échoué \n";
                                echo "Errno: " . $mysqli->errno . "\n";
                                echo "Error: " . $mysqli->error . "\n";
                                exit();
                        // A COMPLETER
                        }
                        else //La requête s’est bien exécutée (<=> couleur verte dans phpmyadmin)
                        {

                            // Si aucune ligne de résultat
                            if($result2->num_rows == 0 ){
                                // Affichage d'un message ==> Aucune information
                                echo"Aucune information\n";
                            }
                            else{
                                // Boucle de récupération et d'affichage des textes des informations de la catégorie
                                while ($row = $result2->fetch_assoc()) {
                                    // Affichage du texte de l'information
                                    echo "<p>" . htmlspecialchars($row['inf_texte']) . "</p>";
                                }
                            }
                        }
                        

                        // Fermeture de la connexion avec la base de données MariaDB
                        $mysqli->close();
                        //Redirection automatique vers la page de catégorie suivante
                        
                        $numero = $_GET['indice'] + 1;
                        $nbcat = $result1->num_rows;

                        if ($nbcat > $numero) {
                            header("refresh:3;url=affichagecategorie.php?indice=" . $numero);
                        } else {
                            header("refresh:3;url=affichagecategorie.php?indice=0");
                        }
                        exit();

                    ?>
                </div>
            </div>
        </div>
        <!-- suite du code HTML de la page -->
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
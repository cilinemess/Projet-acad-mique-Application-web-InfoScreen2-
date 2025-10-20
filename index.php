<!-- MESSADENE ciline / 07/03/2025 / agence immobilier /une application infoscreen qui affiche  des info sur l'agence immobilier -->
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
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body id="page-top">
            <?php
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
            ?>

        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="#page-top"><img src="assets/img/navbar-logo.svg" alt="..." /></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="fas fa-bars ms-1"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                        <li class="nav-item"><a class="nav-link" href="#services">News</a></li> 
                        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                        <li class="nav-item"><a class="nav-link" href="inscription/inscription.php">Inscription</a></li>
                        <li class="nav-item"><a class="nav-link" href="session/session.php">connexion</a></li>
                        <li class="nav-item"><a class="nav-link" href="affichage3/affichagecategorie.php?indice=0">categories</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Masthead-->
        <header class="masthead">
            <div class="container">
                <div class="masthead-subheading"></div>
                <div class="masthead-heading text-uppercase"><?php
                     
                    $requete2="SELECT cfg_theme FROM t_configuration_cfg ;";
                    
                    if($result3= $mysqli->query($requete2)){
                        while($row=$result3->fetch_assoc()){
                            printf("%s \n",$row["cfg_theme"]);
                        }
                        $result3->free();
                    }
                     
                     ?></div>
                <a class="btn btn-primary btn-xl text-uppercase" href="inscription/inscription.php">s'inscrire</a>
            </div>
            
        </header>
        <!-- Services-->
        <section class="page-section" id="services">
            <div class="container">
                <div class="text-center">
                    <h3 class="section-heading text-uppercase">Actualités</h3>
                    <h3 class="section-subheading text-muted"></h3>
                    <p> le nombre news en ligne est:
                     <?php
                     
                     $requete1="SELECT COUNT(*)AS nbnews FROM t_news_new WHERE new_etat='en ligne';";


                     
                     if($result2= $mysqli->query($requete1)){
                        while($row=$result2->fetch_assoc()){
                            printf("%s \n",$row["nbnews"]);
                        }
                        $result2->free();
                     }
                     
                     ?>
                     </p>
                    <?php
                        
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
                        $requete="SELECT * FROM t_news_new WHERE new_etat ='en ligne' ORDER BY new_date DESC LIMIT 10;";
                        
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
                                echo "<br />";
                                echo "<table class='table table-hover'>
                                <thead>
                                <tr>
                                    <th>titre</th>
                                    <th>texte</th>
                                    <th>pseudo</th>
                                    <th>date</th>
                                </tr>
                        
                                </thead>
                                    <tbody>";
                                    
                                            while ($actu = $result1->fetch_assoc())
                                            {echo "<tr> ";
                                            echo ("<td>".$actu['new_titre'] . '</td><td>' . $actu['new_texte'] . ' </td><td>');
                                            echo ($actu['cpt_pseudo'] . '</td><td>' . $actu['new_date']."</td>");
                                            echo "</tr>";
                                            }
                                        
                                echo "</tbody>
                                </table>";
                                        }
                        }
                        
                        //Ferme la connexion avec la base MariaDB
                    ?>
                </div>
                
            </div>
        </section>
        <!-- Portfolio Grid-->
        
       
        <!-- About-->
        
        <!-- Team-->
        
        <!-- Clients-->
        
        <!-- Contact-->
        <section class="page-section" id="contact">
            //<?php
                //...
                //echo ("Connexion BDD réussie !");
                //On insère une ligne dans la table gérant les comptes des utilisateurs
                //$requete5="INSERT INTO t_compte_cpt VALUES ('tuux',MD5('tuux123'));";
                //echo ($requete5);
                
                //$result5 = $mysqli->query($requete5); //Exécution de la requête
                //if ($result5 == false) //Erreur d’exécution de la requête
                //{ // La requête a echoué
                //echo "Error: La requête a echoué \n";
                //echo "Errno: " . $mysqli->errno . "\n";
                //echo "Error: " . $mysqli->error . "\n";
                //exit();
                //}
                //else //Exécution de la requête réussie
                //{
                //echo "<br />";
                //echo "Insertion réussie" . "\n";
                //echo "<br />";
                //}
                //Ferme la connexion avec la base MariaDB
                //$mysqli->close();
            ?> 
            <?php
                //...
                //echo ("Connexion BDD réussie !");
                //On insère une ligne dans la table gérant les comptes des utilisateurs
                //$requete7="INSERT INTO t_profil_pfl VALUES ('tu','ux','tuux@gmail.com','G','A',curdate(),'tuux');";
                //echo ($requete7);
                
                //$result7 = $mysqli->query($requete7); //Exécution de la requête
                //if ($result7 == false) //Erreur d’exécution de la requête
                //{ // La requête a echoué
                //echo "Error: La requête a echoué \n";
                //echo "Errno: " . $mysqli->errno . "\n";
                //echo "Error: " . $mysqli->error . "\n";
                //exit();
                //}
                //else //Exécution de la requête réussie
                //{
                //echo "<br />";
                //echo "Insertion réussie" . "\n";
                //echo "<br />";
                //}
                //Ferme la connexion avec la base MariaDB
                //$mysqli->close();
            ?> 
            <div class="container">
                <div class="text-center">
                    <h3 class="section-heading text-uppercase">Plus d'information</h3>
                    <h3 class="section-subheading text-muted"></h3>
                </div>
                <!-- * * * * * * * * * * * * * * *-->
                <!-- * * SB Forms Contact Form * *-->
                <!-- * * * * * * * * * * * * * * *-->
                <!-- This form is pre-integrated with SB Forms.-->
                <!-- To make this form functional, sign up at-->
                <!-- https://startbootstrap.com/solution/contact-forms-->
                <!-- to get an API token!-->
                
                <div class="container">
                    <div class="row justify-content-center">
                        <!-- Première ligne -->
                        <div class="col-md-6 d-flex justify-content-center mb-3">
                            <img src="assets/img/image9.png" alt="image6" width="400" height="200">
                        </div>
                        <div class="col-md-6 d-flex justify-content-center mb-3">
                            <img src="assets/img/image7.jpg" alt="image7" width="400" height="200">
                        </div>

                        <!-- Deuxième ligne -->
                        <div class="col-md-6 d-flex justify-content-center">
                            <img src="assets/img/image6.jpeg" alt="image9" width="400" height="200">
                        </div>
                        <div class="col-md-6 d-flex justify-content-center">
                            <img src="assets/img/image10.jpeg" alt="image10" width="400" height="200">
                        </div>
                    </div>
                </div>


                    
            </div>
        </section>
        <!-- Footer-->
        <footer class="footer py-4">
                
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4 text-lg-start">
                        <?php
                        
                        $requete3="SELECT date_de_creation ,nom_devloppeur FROM t_configuration_cfg ;";
                        if($result4= $mysqli->query($requete3)){
                            while($row=$result4->fetch_assoc()){
                                printf("%s (%s) \n",$row["date_de_creation" ],$row["nom_devloppeur"]);
                            }
                        }
                            $result4->free();
                        
                        ?>
                    </div>
                    <div class="col-lg-4 my-3 my-lg-0">
                        <a class="btn btn-dark btn-social mx-2" href="tel:+0298804235" aria-label="Téléphone"><i class="fas fa-phone"></i></a>
                        <a class="btn btn-dark btn-social mx-2" href="https://brest.guy-hoquet.com/" aria-label="Site Web"><i class="fas fa-globe"></i></a>
                        <a class="btn btn-dark btn-social mx-2" href="https://www.facebook.com/GuyHoquetImmobilier/?locale=fr_FR" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a class="link-dark text-decoration-none me-3" href="https://maps.google.fr/maps?hl=fr&gl=fr&um=1&ie=UTF-8&fb=1&sa=X&ftid=0x4816b959a6382861:0x584de0de726c053b">localisation</a>
                        <a class="link-dark text-decoration-none" href="https://www.google.fr/search?sca_esv=25dd1b6fd40bfe61&sxsrf=AHTn8zqy6-SqbIijFOor5mzh2WLqTUN6aA:1742794322210&si=APYL9bs7Hg2KMLB-4tSoTdxuOx8BdRvHbByC_AuVpNyh0x2KzSj_fH5cwn9gxKkUp96BY7Jd2qUcmbrI2wL-dyrHK_Xza2RV3fPaku5pRmgCofNz5jo5Ddg06tOA7SJBYmixedq4aLTM8yvdAyeGucyQEQUE33VGtnNLu5642abUzfB8lQGXND4%3D&q=Guy+Hoquet+-+Agences+Les+Conseils+Immobiliers+Avis&sa=X&ved=2ahUKEwiPv_fj_qGMAxWEUaQEHUZuJoAQ0bkNegQIKRAE">AVIS</a>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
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

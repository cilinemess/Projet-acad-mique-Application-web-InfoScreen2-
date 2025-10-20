<?php
 session_start();
 //destruction de la session
 session_unset();
 //Redirection vers la page de connexion
 session_destroy();
 // libération des variables globales associées à la session
 header("Location:session.php");
       ?>
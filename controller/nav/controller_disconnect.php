<?php
session_start();
session_destroy();
header("location: ../../index.php?page=accueil&statut=deconnexion&enable=no");

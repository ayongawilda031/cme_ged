<?php 
if (isset($_SESSION['censure']) AND $_SESSION['censure']==1) {
	session_destroy();
	session_start();
   $_SESSION['gly'] = 'Votre compte a été bloqué par l\'Administrateur. vous n\'êtes plus authorisé !';
   
   $_SESSION['color'] = 'text-danger'; 
}
include_once 'Outils.class.php';
include_once 'nav/controller_nav.php';
include_once 'main/controller_main.php';
include_once 'footer/controller_footer.php';
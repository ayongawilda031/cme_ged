<?php
session_start();
require '../../../setting.php';
if ($_GET) {
	$format_post = new FormatForm;
	$donnees = $format_post->getForm($_GET);
	if (!empty($donnees) AND array_key_exists('mot_clef', $donnees)) {
		$mot_cle = $donnees['mot_clef'];
		$recherche = new SearchTable($db);
		$resultat = $recherche->search($mot_cle, 'rubriques', 'nom_rubrique');
		echo json_encode($resultat);
	}
}
?>
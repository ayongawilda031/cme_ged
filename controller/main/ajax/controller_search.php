<?php
session_start();
require '../../../setting.php';
include_once '../../../controller/Outils.class.php';
if ($_GET) {
	$format_post = new FormatForm;
	$donnees = $format_post->getForm($_GET);
	if (!empty($donnees) AND array_key_exists('mot_clef', $donnees)) {
		$mot_cle = $donnees['mot_clef'];
		$recherche = new SearchTable($db);
		if (array_key_exists('section', $donnees) AND !empty($donnees['section'])) {
			$outil1 = new Outils($donnees, $db);
			$type_inst = $outil1->check_img($donnees)['groupe'];
			$id_inst = $outil1->check_img($donnees)['id_recup'];
			//on test si c'est une administration ou un établissement
			if ($type_inst == 'institution') {
				$resultat = $recherche->search($mot_cle, 'rubriques', 'nom_rubrique', 'id_admin', $id_inst);
			}
			else if ($type_inst == 'etablissement') {
				$resultat = $recherche->search($mot_cle, 'rubriques', 'nom_rubrique', 'id_etab', $id_inst);
			}
			else{
				$resultat = $recherche->search($mot_cle, 'rubriques', 'nom_rubrique');
			}
		}
		else $resultat = $recherche->search($mot_cle, 'rubriques', 'nom_rubrique');
		echo json_encode($resultat);
	}
}
?>
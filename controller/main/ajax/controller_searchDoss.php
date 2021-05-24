<?php
session_start();
require '../../../setting.php';
if ($_GET) {
    $format_post = new FormatForm;
    $donnees = $format_post->getForm($_GET);
    if (!empty($donnees) AND array_key_exists('mot_clef_dossier', $donnees) AND array_key_exists('id_rubrique', $donnees)) {
        $mot_cle = $donnees['mot_clef_dossier'];
        $id_rubrique = (int)$donnees['id_rubrique'];
        $recherche = new SearchTable($db);
        $resultat = $recherche->search($mot_cle, 'dossiers', 'nom_dossier','id_rubrique',$id_rubrique);
        echo json_encode($resultat);
    }
}
?>
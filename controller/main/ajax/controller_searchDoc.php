<?php
session_start();
require '../../../setting.php';
if ($_GET) {
    $format_post = new FormatForm;
    $donnees = $format_post->getForm($_GET);
    if (!empty($donnees) AND array_key_exists('mot_clef_doc', $donnees) AND array_key_exists('id_dossier', $donnees)) {
        $mot_cle = $donnees['mot_clef_doc'];
        $id_dossier = (int)$donnees['id_dossier'];
        $recherche = new SearchTable($db);
        $resultat = $recherche->search($mot_cle, 'documents', 'nom_document','id_dossier',$id_dossier);
        echo json_encode($resultat);
    }
}
?>
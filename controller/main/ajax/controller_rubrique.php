<?php
require '../../../setting.php';
if ($_POST) {
    $format_post = new FormatForm;
    $donnees = $format_post->getForm($_POST);
    if (!empty($donnees) AND array_key_exists('id_rubrique', $donnees)) {
    	$id_rubrique = (int)$donnees['id_rubrique'];
        $dossierMan = new DossiersManager($db);
        $dossier = $dossierMan->getListRub($id_rubrique);
        //var_dump($dossier);
        if (count($dossier)==0) {
            echo json_encode('vide');
        }
        else{
            for ($i=0; $i < count($dossier) ; $i++) { 
                //echo $i;
            
                $row[$i] = array(
                    'id_dossier' => $dossier[$i]->id_dossier(),
                    'nom_dossier' => $dossier[$i]->nom_dossier()
                );
            }
            echo json_encode($row);
        }
    }
}
else echo "okok";
?>
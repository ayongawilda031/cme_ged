<?php
session_start();
require '../../../setting.php';
$response = array('response' => 'error', 'visible' => 'error',);
if ($_POST) {
    $format_post = new FormatForm;
    $donnees = $format_post->getForm($_POST);
    if (!empty($donnees) AND array_key_exists('id_personne', $donnees) AND array_key_exists('id_rubrique', $donnees) AND array_key_exists('visible_rubrique', $donnees)) {
    	$id_personne = (int)$donnees['id_personne'];
        //on teste les droits de celui qui veut changer la visibilté de la rubrique
        if (isset($_SESSION['droit']) AND ($_SESSION['droit']=='superUser' OR $_SESSION['droit']=='admin1')) {
            $visible_rubrique = (int)$donnees['visible_rubrique'];
            $id_rubrique = (int)$donnees['id_rubrique'];
            $rubriqueMan = new RubriquesManager($db);
            $rubriqueMan->updateVisible($id_rubrique, $visible_rubrique);
            if ($visible_rubrique==1) {
                $visible_rubrique=0;
            }
            else{
                $visible_rubrique=1;
            }
            $response = array('response' => 'success', 'visible_rubrique' => $visible_rubrique,);
        }
        else{
            $response = array('response' => 'error', 'visible' => 'non authorisé',);
        }
    }
}
echo json_encode($response);

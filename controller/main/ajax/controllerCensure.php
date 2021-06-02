<?php
require '../../../setting.php';
$response = array('response' => 'error', 'censure' => 'error',);
if ($_POST) {
    $format_post = new FormatForm;
    $donnees = $format_post->getForm($_POST);
    if (!empty($donnees) AND array_key_exists('id_personne', $donnees) AND array_key_exists('censure', $donnees)) {
    	$id_personne = (int)$donnees['id_personne'];
        $censure = (int)$donnees['censure'];
        $roleMan = new RoleManager($db);
        $roleMan->update($id_personne, $censure);
        if ($censure==1) {
            $censure=0;
        }
        else{
            $censure=1;
        }
        
        $response = array('response' => 'success', 'censure' => $censure,);
    }
}
echo json_encode($response);

<?php
require '../../../setting.php';
//$_POST['id_personne']=1;
if ($_POST) {
    $format_post = new FormatForm;
    $donnees = $format_post->getForm($_POST);
    if (!empty($donnees) AND array_key_exists('id_personne', $donnees)) {
        $id_personne = (int)$donnees['id_personne'];
        $vueMan = new VueManager($db);
        $messageMan = new MessagesManager($db);
        //on recupère les vues
        $list_sms=$messageMan->getList_not($id_personne);
        $list_vue=$vueMan->getList_not($id_personne);
        $total_sms = count($list_sms);
        $total_vue = count($list_vue);
        $total = $total_sms-$total_vue;
        
        echo json_encode($total);


    }
}
else echo "okok";
?>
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
        $list_vue=$vueMan->getList_not($id_personne);
        $list_sms=$messageMan->getList_not($id_personne);
        if (!empty($list_sms)) {
            $i=0;
            $id_message = [];
            $donnees_vue = [];
            $vue = [];
            foreach ($list_sms as $row) {
                $id_message[$i]=$row->id_message();

                $donnees_vue[$i] = array(
                    'id_message' => $id_message[$i], 
                    'id_personne' => $id_personne,
                    'date_vue' => date('Y-m-d H:m:s'),
                );
                //on teste si le message a été vu
                $sms_exist=$vueMan->get_exist($id_personne, $id_message);
                if ($sms_exist=='vide') {
                    $vue[$i] = new Vue($donnees_vue[$i]);
                    $vueMan->add($vue[$i]);
                }
                
                $i++;
            }
            echo json_encode("view");
        }
    }
}
else echo "okok";
?>
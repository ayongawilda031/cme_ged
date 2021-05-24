<?php
require '../../../setting.php';
if ($_POST) {
    $format_post = new FormatForm;
    $donnees = $format_post->getForm($_POST);
    if (!empty($donnees) AND array_key_exists('id_personne', $donnees) AND array_key_exists('contenu_message', $donnees)) {
        $id_personne = (int)$donnees['id_personne'];
        $contenu_message = $donnees['contenu_message'];
        $donnees_message = array(
            'id_message' => '',
            'contenu_message' => $contenu_message,
            'date_message' => date('Y-m-d H:m:s'),
            'id_personne' => $id_personne
        );
        $messageMan = new MessagesManager($db);
        $message = new Messages($donnees_message);
        $messageMan->add($message);
        echo json_encode("added");


    }
}
else echo "okok";
?>
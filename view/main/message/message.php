<?php 
session_start();
include_once '../../../setting.php';
$message = new MessagesManager($db);
$personneMan = new PersonnesManager($db);
$message_list = $message->getList();
$nb_message = count($message_list);
$i=0;
if (!empty($message_list)){ 
    
    foreach ($message_list as $row) {
        $i++;
        //var_dump($i%2);
        $id_personne = (int)$row->id_personne();
        $personne = $personneMan->get($id_personne);
        //on teste la position de l'index $i pour définir l'ordre d'affichage de la photo et du message
        if ($i%2==0) {
            ?>
            <div class="text-justify response_div">
                <div class="response_text">
                    <span class="text-primary" style="font-size: 11px;"><?=$personne->pseudo_personne()?></span><br />
                    <span><?=$row->contenu_message()?></span><br />
                    <span class="text-primary text-right response_date"><?=$row->date_message()?></span>
                </div>
                <div class="response_icn">
                    <span class="glyphicon glyphicon-user"></span>
                </div>
            </div>
            <?php
        }
        else{
        ?>
        <div class="text-justify response_div">
            <div class="response_icn">
                <span class="glyphicon glyphicon-user"></span>
            </div>
            <div class="response_text">
                <span class="text-primary" style="font-size: 11px;"><?=$personne->pseudo_personne()?></span><br />
                <span><?=$row->contenu_message()?></span><br />
                <span class="text-primary text-right response_date"><?=$row->date_message()?></span>
            </div>
        </div>
        <?php
        }
    }
}
else{
    ?>
    <div class="text-justify response_div">
        Aucun message n'a été posté !
    </div>
    
    <?php
}
?>
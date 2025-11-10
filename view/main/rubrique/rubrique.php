<?php 
session_start();
include_once '../../../setting.php';
include_once '../../../controller/Outils.class.php';
$id_user = (int)$_SESSION['id_personne'];
$outil1 = new Outils($_GET, $db);
$rubrique = new RubriquesManager($db);
$dossier = new DossiersManager($db);
$document = new DocumentsManager($db);

//partage
$partagee_man = new PartageeManager($db);
$test_partage = '';
//Finpartage

$type_inst = $outil1->check_img($_GET)['groupe'];
$id_inst = $outil1->check_img($_GET)['id_recup'];
if ($type_inst == 'institution') {
    $rubrique_list = $rubrique->getListById($id_inst, null);
    $ss_name = 'id_admin';
}
else if ($type_inst == 'etablissement') {
    $rubrique_list = $rubrique->getListById(null, $id_inst);
    $ss_name = 'id_etab';
}
else{
    $rubrique_list = $rubrique->getList();
    $ss_name = '';
} 

//var_dump($_GET, $id_inst, $type_inst, $rubrique_list);
//var_dump($outil1->section());
?>
<!-- Liste des rubriques -->
<div class="panel-heading explo_rub_liT">Liste de rubriques</div>
<input type="hidden" name="<?=$ss_name?>" id='ss_name' value="<?=$id_inst?>" rham="<?=$outil1->section()?>">
<div class="panel-body text-muted explo_rub_li">
    <p id="resultat"></p>

  <!-- List group -->
  <ul class="list-group">
    <li class="list-group-item text-danger li_column" style="background: #f2dede !important;">
        <span>Titre</span>
        <span>dossiers</span>
        <span>documents</span>
        <span>Ouvrir</span>
        <!-- <span>Importer</span> -->
        <span>Plus</span>
    </li>
    <?php
    //$rubrique_list = $rubrique->getList();
    $testRb = 0;
    if (!empty($rubrique_list)) {
        //var_dump($rubrique_list);
        $i=1;
        foreach ($rubrique_list as $row) {
            $id_rubrique = $row->id_rubrique();
            $visible_rubrique = (int)$row->visible_rubrique();
            $share_rubrique = (int)$row->partage_rubrique();
            //on initialise les variables du bouton partagé
            $test_partage = '';
            $attrshare_rubrique = 'unchecked';
            if ($row->partage_rubrique()==1) {
                $attrshare_rubrique="checked";
                $rbStyle = 'style="background:#1789d9 !important"';
                $test_partage = 'toutes les institutions';
            }
            //partage
            //on recupère les données de partage correspondant à la rubrique
            $partagee = $partagee_man->get($id_rubrique);
            //var_dump(count($partagee));
            if (count($partagee)>0) {
                $test_partage = 'une institution';
                if (count($partagee)>1) {
                    $test_partage = ' '.count($partagee).' institutions';
                }
                $attrshare_rubrique="checked";
                $rbStyle = 'style="background:#f19f1b !important; color:#fff !important;"';
            }
            //Finpartage
            //on verifie si la rubrique est masquée ou pas
            if ($visible_rubrique==0) {
              $attrvisible_rubrique ="checked";
              $rbStyle = 'style="background:#f2eaea"';
              if ($row->partage_rubrique()==1) {
                  $rbStyle = 'style="background:#1789d9 !important"';
              }
            }else{//si la rubrique est visible
              $attrvisible_rubrique ="";
              $rbStyle = '';
              if ($row->partage_rubrique()==1) {
                  $rbStyle = 'style="background:#1789d9 !important; color:#fff !important;"';
              }
              
                if (count($partagee)>0) {
                    $rbStyle = 'style="background:#f19f1b !important; color:#fff !important;"';
                }
            }
            $dossier_use = $dossier->getListRub($id_rubrique);
            $total = 0;
            //on compte le nombre de documents ajoutés
            if (!empty($dossier_use)) {
                foreach ($dossier_use as $row1) {
                    $id_dossier = $row1->id_dossier();
                    $doc_use = $document->getList_idDoss($id_dossier);
                    $total +=count($doc_use);

                }
            }
            //on compte le nombre de dossiers ajoutés
            $nbr_dossier = count($dossier_use);
            //on definit les élement de traitement
            $traitementMan = new TraitementManager($db);
            $traitement = $traitementMan->getRub($id_rubrique);
            //on recupère le nom de la personne qui a créé la rubrique
            $id_personne = $traitement->id_personne();
            $personneMan= new PersonnesManager($db);
            $personne = $personneMan->get($id_personne);
            $nom_personne = $personne->nom_personne()." ".$personne->prenom_personne();
            if ($visible_rubrique==1 OR (isset($_SESSION['droit']) AND ($_SESSION['droit']=='superUser' OR $_SESSION['droit']=='admin1'))) {
                ?>
                <li class="list-group-item li_column result_search" <?=$rbStyle?>>
                    <span class="rub_name"><?=$row->nom_rubrique()?></span>
                    <span>
                        <?=$nbr_dossier?>
                        <span class="glyphicon glyphicon-list-alt"></span>
                    </span>
                    <span>
                        <?=$total?>
                        <span class="glyphicon glyphicon-file"></span>
                    </span>
                    <span class="glyphicon glyphicon-folder-close open_rub"></span>
                    <!-- <span class="glyphicon glyphicon-download-alt down_rub"></span> -->
                    <span class="glyphicon glyphicon-plus-sign plus_rub"></span>
                    <span class="glyphicon glyphicon-minus-sign minus_rub"></span>
                </li>
                <li class="list-group-item detail_rub">
                    <input type="hidden" name="id_rubrique" class="rbId" value="<?=$id_rubrique?>">
                    <ul class="list-group">
                        <li class="list-group-item text-muted">
                            <span class="traite_explo_span">Créé le :</span>
                            <span><?=$traitement->date_traitement()?></span>
                        </li>
                        <li class="list-group-item text-muted">
                            <span class="traite_explo_span">Créé par :</span>
                            <span>Mr <?=$nom_personne?></span>
                        </li>
                        <li class="list-group-item text-muted">
                            <span class="traite_explo_span">Description :</span>
                            <span><?=$traitement->description_traitement()?></span>
                        </li>
                        <?php if (isset($_SESSION['droit']) AND ($_SESSION['droit']=='superUser' OR $_SESSION['droit']=='admin1')) {
                            ?>
                            <li class="list-group-item row detail_action_all"> 
                                <div class="col-xs-3">
                                    <input type="hidden" value="<?=$id_user?>" name="id_user" class="rbIduser">                      
                                    <input type="checkbox" <?=$attrvisible_rubrique?> value='<?=$visible_rubrique?>' name="visible" class="detail_action_allV">
                                    <span>Masquer</span>
                                </div>
                                <div class="col-xs-3 text-muted">
                                    <input type="hidden" value="<?=$id_user?>" name="id_user" class="rbIduser">                      
                                    <input type="checkbox" <?=$attrshare_rubrique?> value='<?=$share_rubrique?>' name="share" class="detail_action_allS">
                                    <span>Partager</span>
                                        
                                </div>
                                <div class="col-xs-3 text-primary">                       
                                    <!-- <input type="hidden" value="" name="" class="">
                                    <input type="checkbox" value='' name="" class=""> -->
                                    <span class="glyphicon glyphicon-download"></span>
                                    <span>Télécharger</span>
                                </div>
                                <div class="col-xs-3 text-danger">                       
                                    <!-- <input type="hidden" value="" name="" class="">
                                    <input type="checkbox" value='' name="" class=""> -->
                                    <span class="glyphicon glyphicon-remove"></span>
                                    <span>Supprimer</span>
                                </div>
                            </li>
                            <?php
                        }
                        //on teste si la rubrique a été partagée
                        //var_dump($test_partage);
                        if ($test_partage!='') {                        
                            ?>
                            <li class="list-group-item text-muted count_shr">
                                <span class="traite_explo_span">Rubrique partagée avec :</span><span> <?=$test_partage?></span>
                            </li>
                            <?php
                        }
                        ?>
                    </ul>
                </li>
                <?php
            }
            $i++;
        }
    }
    else{
        ?>
        <li class="list-group-item text-muted">Aucune rubrique n'a été ajoutée: Votre base de donnée est vide.</li>
        <?php
    }
    ?>
  </ul>
</div>
<!-- Liste des dosiers de la rubrique selectionnée -->
<div class="panel-body text-muted" id="dossierList">
    <!-- dossiers chargées avec ajax-->
</div>
<!-- Liste des documents du dossier selectionné -->
<div class="panel-body text-muted" id="documentList">
    <!-- documents chargées avec ajax-->
</div>
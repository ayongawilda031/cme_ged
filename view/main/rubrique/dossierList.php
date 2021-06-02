<?php
$id_rubrique=$_POST['id_rubrique'];
include_once '../../../setting.php';
$dossier = new DossiersManager($db);
$document = new DocumentsManager($db);
?>
<p id="resultat1"></p>
<!-- List group -->
<ul class="list-group">
<li class="list-group-item text-danger li_column" style="background: #f2dede !important;">
    <span>Titre</span>
    <span>documents</span>
    <span>Ouvrir</span>
    <!-- <span>Importer</span> -->
    <span>Plus</span>
</li>
<?php
$dossierList = $dossier->getListRub($id_rubrique);
if (!empty($dossierList)) {
    $i=1;
    foreach ($dossierList as $row) {
        $id_dossier = $row->id_dossier();
        $doc_use = $document->getList_idDoss($id_dossier);
        //on compte le nombre de documents ajoutés
        $total = count($doc_use);
        ?>
        <li class="list-group-item li_column result_doss">
            <span class="doss_name"><?=$row->nom_dossier()?></span>
            <span>
                <?=$total?>
                <span class="glyphicon glyphicon-file"></span>
            </span>
            <span class="glyphicon glyphicon-folder-close open_doss"></span>
            <!-- <span class="glyphicon glyphicon-download-alt down_doss"></span> -->
            <span class="glyphicon glyphicon-plus-sign plus_doss"></span>
            <span class="glyphicon glyphicon-minus-sign minus_doss"></span>
        </li>
        <li class="list-group-item detail_doss">
            <input type="hidden" name="id_dossier" value="<?=$id_dossier?>">
            <ul class="list-group">
                <li class="list-group-item text-muted">
                    <span class="traite_explo_span">Créé le :</span>
                    <span><?=$row->date_dossier()?></span>
                </li>
                <li class="list-group-item text-muted">
                    <span class="traite_explo_span">Description :</span>
                    <span><?=$row->description_dossier()?></span>
                </li>
                <li class="list-group-item row detail_action_all"> 
                    <div class="col-xs-3">                       
                        <input type="hidden" value="" name="" class="">
                        <input type="checkbox" value='' name="" class="">
                        <span>Visible</span>
                    </div>
                    <div class="col-xs-3 text-muted">                       
                        <input type="hidden" value="" name="" class="">
                        <input type="checkbox" value='' name="" class="">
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
            </ul>
        </li>
        <?php 
        $i++;
    }
}
else{
    ?>
    <li class="list-group-item text-muted">Aucun dossier n'a été ajoutée: Votre rubrique est vide.</li>
    <?php
}
?>
</ul>
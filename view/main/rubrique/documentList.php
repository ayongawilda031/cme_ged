<?php
$id_dossier=$_POST['id_dossier'];
include_once '../../../setting.php';
include_once '../../../controller/convert_size.php';
$document = new DocumentsManager($db);
$type = new TypesManager($db);
?>
<p id="resultat2"></p>
<!-- List group -->
<ul class="list-group">
<li class="list-group-item text-danger li_column" style="background: #f2dede !important;">
    <span>Titre</span>
    <span>Extension</span>
    <span>Taille</span>
    <span>Télécharger</span>
    <span>Plus</span>
</li>
<?php
$documentList = $document->getList_idDoss($id_dossier);
if (count($documentList)>0 OR !empty($documentList)) {
    $i=1;
    foreach ($documentList as $row) {
        $id_type = $row->id_type();
        $type_use = $type->get($id_type);
        //on compte le nombre de documents ajoutés
        ?>
        <li class="list-group-item li_column result_doc">
            <span class="doc_name"><?=$row->nom_document()?></span>
            <span>
                <?=$row->extension_document()?>
            </span>
            <span>
                <?=conversion($row->taille_document())?>
            </span>
            <?php
                $retVal = $row->extension_document();
                if ($retVal=='pdf') {
                    $class = 'down_pdf';
                } else {
                    $class = '';
                }
                
             ?>
            <span class="glyphicon glyphicon-download-alt down_doc <?=$class?>"></span>
            <span class="glyphicon glyphicon-plus-sign plus_doc"></span>
            <span class="glyphicon glyphicon-minus-sign minus_doc"></span>
        </li>
        <li class="list-group-item detail_doc">
            <input type="hidden" name="id_document" value="<?=$row->id_document()?>">
            <ul class="list-group">
                <li class="list-group-item text-muted">
                    <span class="traite_explo_span">Créé le :</span>
                    <span><?=$row->date_document()?></span>
                </li>
                <li class="list-group-item text-muted">
                    <span class="traite_explo_span">Description :</span>
                    <span><?=$row->description_document()?></span>
                </li>
                <li class="list-group-item text-muted">
                    <span class="traite_explo_span">Type :</span>
                    <span><?=$type_use->nom_Type()?></span>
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
    <li class="list-group-item text-muted">Aucun document n'a été ajouté: Votre dossier est vide.</li>
    <?php
}
?>
</ul>
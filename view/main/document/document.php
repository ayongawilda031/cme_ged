<?php
session_start();
include_once '../../../setting.php';
include_once '../../../controller/Outils.class.php';
$outil1 = new Outils($_GET, $db);
$rubrique = new RubriquesManager($db);
$dossier = new DossiersManager($db);


$type_inst = $outil1->check_img($_GET)['groupe'];
$id_inst = $outil1->check_img($_GET)['id_recup'];

if ($type_inst == 'institution') {
    $rubrique_list = $rubrique->getListById($id_inst, null);
}
else if ($type_inst == 'etablissement') {
    $rubrique_list = $rubrique->getListById(null, $id_inst);
}
else{
    $rubrique_list = $rubrique->getList();
}

//var_dump($rubrique_list);
if (!empty($rubrique_list)){

    $dossier_list = $dossier->getList();
    ?>
  <form  method="POST" class="form-horizontal connect_form" id="form_doc" action="controller/main/controller_file.php" enctype="multipart/form-data">
    <!--Interface de connection-->
    <div class="connect_form_div" id="no_doss_div">
        <div class="form-group col_inst_orDiv">
            <label for="rubrique_list" class="col-sm-2 control-label">Rubrique</label>
            <input type="hidden" name="section" value="<?=$outil1->check_img($_GET)['onglet']?>">
            
            <div class="col-xs-12 col-sm-10">
                <select id="rubrique_list" name="nom_rubrique_list" class="form-control control_border">
                    <option selected>Selectionner une rubrique</option>
                    <?php
                    foreach ($rubrique_list as $row) {
                        $visible_rubrique = (int)$row->visible_rubrique();
                        if ($visible_rubrique==1 OR (isset($_SESSION['droit']) AND ($_SESSION['droit']=='superUser' OR $_SESSION['droit']=='admin1'))) {
                            ?>
                            <option class="select_rubrique" value="<?=$row->id_rubrique()?>" ><?=$row->nom_rubrique()?></option>
                            <?php
                        }
                    } ?>
                    <option id="span3_4">....Ajouter une rubrique <span class="glyphicon glyphicon-plus text-info"></span></option>
                </select>
            </div>
        </div>
        <?php 
        if (!empty($dossier_list)) {
            # code...
             ?>
            <div class="form-group col_inst_orDiv no_doss">
                <label for="dossier_list" class="col-sm-2 control-label">Dossier</label>
                <div class="col-xs-12 col-sm-10">
                    <select id="dossier_list" name="nom_dossier_list" class="form-control control_border">
                        <option selected>Selectionner un dossier</option>
                    </select>
                </div>
            </div>
            <div class="form-group divv_nameDoc no_doss">
                <label for="nom_doc" class="col-sm-2 control-label">Titre</label>
                <div class="col-sm-10">
                  <input type="text" name="nom_doc" class="form-control control_border" id="nom_doc" placeholder="choisissez le fichier" required>
                </div>
            </div>
            <div class="form-group divv_nameDoc no_doss">
                <label for="nom_desc" class="col-sm-2 control-label">Description</label>
                <div class="col-sm-10">
                  <input type="text" name="nom_desc" class="form-control control_border" id="nom_desc" placeholder="choisissez le fichier" required>
                </div>
            </div>
            <div class="form-group divv_file no_doss">
                <label for="file" class="label-file" id="lab_form" style="font-size: 18px;">
                    <span class="glyphicon glyphicon-file" id="choix2"></span>
                    <span id="choix1">Choisir un fichier</span>
                </label>
                <input id="file" name="fichier" class="input-file" type="file">
                <input type="reset" name="reset" class="reset">
            </div>
              <!-- <div class="progress progress-striped active">
                  <div class="progress-bar" style="width: 0%;"></div>
              </div> -->
            <!-- <div class="file-upload-wrapper">
                <input type="file" id="input-file-now" class="file-upload" />
            </div> -->
            <div class="form-group no_doss">
                <div class="col-xs-12">
                    <button  type="submit" name="submit_connect" class="btn btn-warning" id="submit_connect">Importer les données</button>
                </div>
            </div>
            <?php 
        }
        else{ ?>
            <p class="bg-danger" id="no_dossp">
                <span class="glyphicon glyphicon-info-sign text-danger"></span>
                <span class="text-danger">Aucun document ne peut etre ajoute : ajouter d'abord </span><span class="text-primary" id="span4_doss">un dossier </span><span class="glyphicon glyphicon-hand-left text-danger animated zoomInDown"></span> <span class="text-danger icc animated">(cliquer ici)</span>
            </p>
            <?php
        } ?>
    </div>
  </form>
    <?php 
}
else{ ?>
    <p class="bg-danger">
        <span class="glyphicon glyphicon-info-sign text-danger"></span>
        <span class="text-danger">Aucun document ne peut etre ajoute : ajouter d'abord </span><span class="text-primary" id="span3_3">une rubrique </span><span class="glyphicon glyphicon-hand-left text-danger animated zoomInDown"></span> <span class="text-danger icc animated">(cliquer ici)</span>
    </p>
    <?php
} ?>

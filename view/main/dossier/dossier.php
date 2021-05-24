<?php 
include_once '../../../setting.php';
$rubrique = new RubriquesManager($db);
$rubrique_list = $rubrique->getList();
if (!empty($rubrique_list)){ ?>
  <form  method="POST" class="form-horizontal connect_form">
        <!--Interface de connection-->
        <div class="connect_form_div">
            <div class="col-xs-12 text-danger text-right" id="alert_no_doss">
                <span id="sms_alert_no_doss">les caractères alphanumériques ne sont pas utilisés</span>
                <span class="glyphicon glyphicon-remove" id="close_alert_no_doss"></span>
            </div>
            <div class="form-group">
                <label for="nom_dossier" class="col-sm-2 control-label">Dossier</label>
                <div class="col-sm-10">
                  <input type="text" name="nom_dossier" class="form-control control_border" id="nom_dossier" placeholder="entrer le nom du dossier">
                </div>
            </div>
            <div class="form-group">
                <label for="description_do" class="col-sm-2 control-label">Description</label>
                <div class="col-sm-10">
                  <input type="text" name="description_do" class="form-control control_border" id="description_do" placeholder="entrer une bref description de votre dossier...">
                </div>
            </div>
            <div class="form-group">
                <label for="rubrique_dossier" class="col-sm-2 control-label">Rubrique</label>    
                
                <div class="col-xs-12 col-sm-10">
                    <select id="rubrique_dossier" name="nom_rubrique_dossier" class="form-control control_border">
                        <option selected>Selectionner une rubrique</option>
                        <?php
                        foreach ($rubrique_list as $row) {
                        ?>
                        <option value="<?=$row->id_rubrique()?>" ><?=$row->nom_rubrique()?></option>
                        <?php } ?>
                        <option id="span3_42">....Ajouter une rubrique <span class="glyphicon glyphicon-plus text-info"></span></option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-2 col-sm-10">
                    <button  type="submit" name="submit_dossier" class="btn btn-danger" id="submit_dossier">Ajouter</button>
                </div>
            </div>
        </div>
  </form>
 <?php 
} 
else{ ?>
    <p class="bg-danger">
        <span class="glyphicon glyphicon-info-sign text-danger"></span>
        <span class="text-danger">Aucun dossier ne peut etre ajoute : ajouter d'abord </span><span class="text-primary" id="span3_32">une rubrique </span><span class="glyphicon glyphicon-hand-left text-danger animated zoomInDown"></span> <span class="text-danger icc animated">(cliquer ici)</span>
    </p>
    <?php
}?>
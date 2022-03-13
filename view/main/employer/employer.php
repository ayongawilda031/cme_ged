<?php
  session_start();
  include_once '../../../setting.php';
  include_once '../../../controller/Outils.class.php';
  $outil1 = new Outils($_GET, $db);
  $personne = new PersonnesManager($db);
  $dirigman = new DirigeantsManager($db);
  $roleMan = new RoleManager($db);
  $typeID = $outil1->check_img($_GET)['typeId'];
  $id_inst = (int)$outil1->check_img($_GET)['id_recup'];
  $groupe = $outil1->check_img($_GET)['onglet'];

  $personne_list = $personne->getList();
  //on recupère la liste des statut
  if ($typeID=='id_etab') {
    $dirig_list = $dirigman->getListById_etab($id_inst);
  }
  elseif ($typeID=='id_admin') {
    $dirig_list = $dirigman->getListById_admin($id_inst);
  }
  //on teste s'il ya une fonction non attribueée
  $test = false;
  foreach ($dirig_list as $row) {
    $id_dirig = $row->id_dirig();
    //on recupère la ligne de la table role correspondant à l'id_dirig
    $role1=$roleMan->get($id_dirig);
    //var_dump($role1);
    if ($role1=='vide') {
      $test = false;
      break;
    }
    else $test = true;
  } 
  //var_dump($id_inst, $groupe);
  //on teste s'il ya au moins une fonction de libre
?>
<div class="divBtn_check">
  <div class="bg-primary alert_show" style="border-radius: 4px;margin-bottom: 15px; padding: 15px;">
    <span>Voulez-vous ajouter un employer?</span>
    <button class="btn btn-danger" id="btn_no">Non</button>
    <button class="btn btn-success" id="btn_yes">Oui</button>
  </div>
  <div class="bg-primary alrt_poste" style="border-radius: 4px;margin-bottom: 15px; padding: 15px;">
    <span>Voulez-vous ajouter un poste?</span>
    <button class="btn btn-danger" id="btn_poste_no">Non</button>
    <button class="btn btn-success" id="btn_poste_yes">Oui</button>
  </div>
</div>
<hr>
<!-- Ajout d'employer -->
<div id="aj_emp">
  <?php if ($test == false) {?>
  <form method="POST" class="form-horizontal" id="emp_formul">
    <!--Interface d'ajout d'employés'-->
    <div id="connect_divGes">
      <h1 class="text_white_shadow">Ajouter un employer</h1>
      <div class="form-group">
        <div class="col-sm-12">
          <input type="text" name="nom_personne" class="form-control control_border" id="nom_personne" placeholder="Entrer le nom de l'employer" required>
          <label class="text-danger other_erreur"></label>
        </div>
      </div>
      <div class="form-group">
        <div class="col-sm-12">
          <input type="text" name="prenom_personne" class="form-control control_border" id="prenom_personne" placeholder="Entrer le prenom de l'employer" required>
          <label class="text-danger other_erreur"></label>
        </div>
      </div>
      <div class="form-group">
          <div class="col-sm-12">
              <select id="fonction_personne" name="fonction_personne" class="form-control">
                  <option selected autofocus>Selectionner une fonction</option>
                  <?php
                  foreach ($dirig_list as $row) {
                    $id_dirig = $row->id_dirig();
                    //on recupère la ligne de la table role correspondant à l'id_dirig
                    $role1=$roleMan->get($id_dirig);
                    var_dump($role1);
                    if ($role1=='vide') {
                      ?>
                      <option value="<?=$row->id_dirig()?>"><?=$row->fonction_dirig()?></option>
                      <?php 
                    }
                  } ?>
              </select>
              <label class="text-danger other_erreur"></label>
          </div>
      </div>
      <div class="form-group">
        <div class="col-sm-12">
          <input type="text" name="tel_personne" class="form-control control_border" id="tel_personne" placeholder="Entrer le numero de telephone" required>
          <label class="text-danger other_erreur"></label>
        </div>
      </div>
      <div class="form-group">
        <div class="col-sm-12">
          <input type="text" name="pseudo_personne" class="form-control control_border" id="pseudo_personne" placeholder="Entrer le pseudo de l'employer" required>
          <label class="text-danger other_erreur"></label>
        </div>
      </div>
      <div class="form-group">
        <div class="col-sm-12">
          <input type="password" name="password_personne" class="form-control control_border" id="password_personne" placeholder="Entrer le mot de passe" required>
          <label class="text-danger password_erreur"></label>
        </div>
      </div>
      <div class="form-group">
        <div class="col-sm-12">
          <input type="password" name="password_repeat" class="form-control control_border" id="password_repeat" placeholder="Entrer à nouveau le mot de passe" required>
          <label class="text-danger password_erreur"></label>
        </div>
      </div>
      <div class="form-group">
        <div class="col-sm-12">
          <input  type="submit" name="submit_addEmp" class="btn btn-info" id="submit_addEmp" value="Ajouter">
        </div>
      </div>
    </div>
  </form>
  <?php }else{ ?>
    <h2 class="text-danger">Aucun poste n'est disponible. Vous ne pouvez pas ajouter un nouvel employé!</h2>
  <?php } ?>
</div>
<!-- Ajout de poste -->
<div id="aj_poste">
  <form method="POST" class="form-horizontal" id="post_formul">
    <!--Interface d'ajout d'employés'-->
    <div id="connect_divGes1">
      <h1 class="text_white_shadow">Ajouter un poste</h1>
      <div class="form-group" id="div_posst">
          <div class="col-sm-12">
              <input type="text" name="fonction_poste" class="form-control control_border" id="fonction_poste" placeholder="Entrer le poste" required>
              <label class="text-danger other_erreur"></label>
          </div>
      </div>
      <div class="form-group">
        <div class="col-sm-12">
            <select id="droit_poste" name="droit_poste" class="form-control">
                <option selected autofocus value="admin1">admin1</option>
                <option value="admin2">admin2</option>
            </select>
        </div>
      </div>
      <div class="form-group">
        <div class="col-sm-12">
            <select id="grade_poste" name="grade_poste" class="form-control">
                <option selected autofocus value="Docteur">Docteur</option>
                <option value="Licence">Licence</option>
                <option value="Professeur">Professeur</option>
                <option value="Ingénieur">Ingénieur</option>
            </select>
        </div>
      </div>
      <div class="form-group">
        <div class="col-sm-12">
          <input type="text" name="structure" class="form-control control_border" id="structure" value="<?=$_GET['section']?>" disabled>
        </div>
      </div>
      <div class="form-group">
        <div class="col-sm-12">
          <input  type="submit" name="submit_addPost" class="btn btn-info" id="submit_addPost" value="Ajouter">
        </div>
      </div>
    </div>
  </form>
</div>
<hr>
<div class="panel panel-primary hide_pan">
  <!-- Default panel contents -->
  <div class="panel-heading" style="font-size: 20px;">Liste des employés</div>
  <!-- Table -->
  <table class="table">
    <thead>
      <tr class="text-info tr_back">
        <th scope="col" class="hidden-xs">#</th>
        <th scope="col">Nom</th>
        <th scope="col">Prenom</th>
        <th scope="col">Pseudo</th>
        <th scope="col">Fonction</th>
        <th scope="col">Grade</th>
        <th scope="col">Droit</th>
        <th scope="col">Tel</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      //var_dump($doc_list_article);
      $i_art =0;
      $sms_art = 'Aucun employé n\'a été ajouté';
      //var_dump($dirig_list, $id_inst);
      foreach ($dirig_list as $row) {
        $id_dirig = $row->id_dirig();
        $fonction_dirig = $row->fonction_dirig();
        $droit_dirig = $row->droit_dirig();
        $grade_dirig = $row->grade_dirig();
        //on recupère la ligne de la table role correspondant à l'id_dirig
        $role=$roleMan->get($id_dirig);
        if ($role!='vide') {
        
          $id_personne=$role->id_personne();
          //on verifie si la personne est censurée ou pas
          $censure = $role->censure();
          if ($censure==0) {
            $attrCensure ="";
          }else{
            $attrCensure ="checked";
          }
          $personne_current = $personne->get($id_personne);
          $i_art+=1;
          $sms_art = ''; 
       ?>
      <tr class="text-muted">
        <th scope="row" class="hidden-xs"><?=$i_art?></th>
        <th><?=$personne_current->nom_personne()?></th>
        <th><?=$personne_current->prenom_personne()?></th>
        <th><?=$personne_current->pseudo_personne()?></th>
        <th><?=$fonction_dirig?></th>
        <th><?=$grade_dirig?></th>
        <th><?=$droit_dirig?></th>
        <th><?=$personne_current->tel_personne()?></th>
        <th class="rdCheckStatut">
          <input type="hidden" value="<?=$id_personne?>" name="rdId_personne" class="rdId_personne">
          <input type="checkbox" value='<?=$censure?>' <?=$attrCensure?> name="statut" class="rdStatut">
          <span>désactivé</span>          
        </th>
      </tr>
      <?php 
          }
        } 
      ?>
    </tbody>
  </table>
  <?php 
    if ($sms_art!='') {
      ?>
      <li style="list-style: none;" class="list-group-item-danger text-center"><?=$sms_art?></li>
      <?php 
    }
   ?>
</div>
<hr>
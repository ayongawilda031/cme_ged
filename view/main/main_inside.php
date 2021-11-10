<input type="hidden" id="vvvv" value="<?=$outil1->check_img($_GET)['onglet']?>" name="vvvv">
<div class="container" id="smart_pdf">
    <div class="row">
        <div class="col-xs-12 div_close_pdf">
            <span class="glyphicon glyphicon-remove close_pdf"></span>
        </div>
    </div>
    <div class="row content_pdf">
        <div class="col-xs-12" id="viewpdf">
            
        </div>
    </div>
</div>
<div id="small_device">
    <div>
        <span id="small_device1">Num</span><span id="small_device2">eriX</span> <span id="small_device3">Gab</span> est une plateforme de gestion et de numérisation de la documentation administrative. Elle permet de creer des dossiers, d'y insérer vos documents pdf et enfin d'y ranger le tout dans des rubriques spécifiques. Ainsi vous pourrez desormais stocker toute votre documentation physique en fichiers numériques sans problèmes et en quelques cliques.
    </div><br/>
    <div class="text-center info_device">Cette application n'est visible que pour les laptops et les desktops.</div><br/><br/><br/><br/>
</div>
<div id="tchat">
    <h3 id="h3_tchat"><span class="glyphicon glyphicon-envelope"></span> message<span id="not_sms"></span></h3>
    <div class="spaceTop"></div>
    <div id="response">
        <!-- reponse ajouter via ajax -->
    </div>
    <div class="spaceTop" id="toptop"></div>
    <div id="tchat_send">
        <input type="hidden" name="id_personne" class="id_personne" value="<?=$_SESSION['id_personne']?>">
        <div class="send_body input-group">
            <input type="text" class="form-control" name="contenu_sms" id="send_input" placeholder="Entrer vos messages ici...">
        </div>
        <div class="send_gly">
            <span class="glyphicon glyphicon-send"></span>
        </div>
    </div>
</div>
<div id="main4" class="container main_inside">
    <div class="text-right text-success bg-success" id="addSmsEmp">
        
    </div>
    <?php
    //message de retour pour l'ajout de documentation
    if (isset($_SESSION['sms']) AND $_SESSION['sms']!='') {
        if ($_SESSION['sms']=='Le fichier a ete ajoute avec succes') {
            $class_err = 'text-success';
        }
        else {
            $class_err = 'text-danger';
        }
        ?>
        <div class="row" id="div_sms" style="background: #fff; border-radius: 5px; width: 70%;">
            <div class="col-xs-10 text-right <?=$class_err?>">
                <?=$_SESSION['sms']?>
            </div>
            <div class="col-xs-2 text-left <?=$class_err?>">
                <span class="glyphicon glyphicon-remove" id="close_sms"></span>
            </div>
        </div>
        <?php
        $_SESSION['sms']='';
    }
    ?>
    <div class="pagi_left">
        <span class="glyphicon glyphicon-chevron-left"></span>
    </div>
    <div class="row main_row main_row2">
        <div class="col-xs-6">
            <p class="text-center">
                <span id="span1" data-descr="En cliquant ici vous pouvez ajouter un document" class="icon_span glyphicon glyphicon-file animated bounce"></span><br/>
                <span class="span_text_imp">Nouveau fichier</span>
            </p>
        </div>
        <div class="col-xs-6">
            <p class="text-center">
                <span id="span2" data-descr="En cliquant ici vous pouvez explorer votre base de données" class="icon_span glyphicon glyphicon-th animated bounce"></span><br/>
                <span class="span_text_imp">Explorateur</span>
            </p>
        </div>
        <div class="col-xs-6">
            <p class="text-center">
                <span id="span3" data-descr="En cliquant ici vous pouvez ajouter une rubrique" class="icon_span glyphicon glyphicon-book animated bounce"></span><br/>
                <span class="span_text_imp">Nouvelle rubrique</span>
            </p>
        </div>
        <div class="col-xs-6">
            <p class="text-center">
                <span id="span4" data-descr="En cliquant ici vous pouvez ajouter un dossier" class="icon_span glyphicon glyphicon-folder-close animated bounce"></span><br/>
                <span class="span_text_imp">Nouveau dossier</span>
            </p>
        </div>
    </div>
    <div class="row main_row main_row1">
        <div class="col-xs-12">
            <h1 class="h1_opt">Services disponibles</h1>
            <div class="text-justify describe_option">
                <div class="text-center text-info" style="width: 15%">
                    <span class="glyphicon glyphicon-book gly_move" id="span3_2"></span>
                </div>
                <div style="width: 85%; padding-right:5px;">
                    <span>Cliquer sur l'icone de gauche pour acceder à <b class="text-info">l'intreface d'ajout de rubriques</b>.<br /> Sur cette interface, vous pouvez ajouter à votre <b class="text-info">base de données</b> une nouvelle rubrique qui contiendra vos <b class="text-info">futurs dossiers</b>.</span>
                </div>
            </div>
            <hr>
            <div class="text-justify describe_option" style="display: flex; flex-direction: row; align-items: center;">
                <div class="text-center text-info" style="width: 15%">
                    <span class="glyphicon glyphicon-folder-close gly_move" id="span4_1"></span>
                </div>
                <div style="width: 85%; padding-right:5px;">
                    <span>Cliquer sur l'icone de gauche pour acceder à <b class="text-info">l'intreface d'ajout de dossiers</b>.<br /> Sur cette interface, vous pouvez ajouter à vos <b class="text-info">rubriques</b> de nouveaux dossiers qui contiendront vos <b class="text-info">futurs documents numérisés</b>.</span>
                </div>
            </div>
            <hr>
            <div class="text-justify describe_option" style="display: flex; flex-direction: row; align-items: center;">
                <div class="text-center text-info" style="width: 15%">
                    <span id="span1_2" class="glyphicon glyphicon-file gly_move"></span>
                </div>
                <div style="width: 85%; padding-right:5px;">
                    <span>Cliquer sur l'icone de gauche pour acceder à <b class="text-info">l'intreface d'ajout de documents numériques</b>.<br /> Sur cette interface, vous pouvez ajouter à vos <b class="text-info">dossiers</b> des documents de type :<br/><b class="text-info"> WORD, EXCEL, POWERPOINT, PDF, JPEG, PNG</b>.</span>
                </div>
            </div>
            <hr>
            <div class="text-justify describe_option" style="display: flex; flex-direction: row; align-items: center;padding-bottom:30px;">
                <div class="text-center text-info" style="width: 15%">
                    <span id="span2_1" class="glyphicon glyphicon-th gly_move"></span>
                </div>
                <div style="width: 85%; padding-right:5px;">
                    <span>Cliquer sur l'icone de gauche pour acceder à <b class="text-info">l'explorateur de votre base de données</b>.<br /> Sur cette interface, vous pouvez visioner l'ensemble de vos données <b class="text-info">(Rubrique->Dossier->documents)</b> et les télécharger si besoin.
                </div>
            </div>
        </div>
    </div>
    <div class="row main_row main_row3">
        <div class="col-xs-12">
            <h1 style="color: #b57a30; text-shadow: 1px 1px 1px #000;"><span class="glyphicon glyphicon-arrow-left text-danger retour_menu"></span>Ajouter un <span class="hidden-xs">nouveau </span>fichier</h1>
            <p class="text-justify">
                Bonjour <?=$_SESSION['nom_personne']?>, sur cette interface vous pouvez ajouter un nouveau document:
            </p>
        </div>
         <div class="col-xs-12" id="rubrique_div"> 
            <!--  div utilisable via ajax  -->
            <?php //include_once 'rubrique/rubrique.php'; ?>
        </div>
    </div>
    <div class="row main_row main_row4">
        <div class="col-xs-12 bg-success text-success notif" id="notif_rubrique">
            <p style="display: flex; align-content: center; justify-content: space-between;">
                <span><span class="glyphicon glyphicon-ok"></span> Votre <span class="text-info">Rubrique</span> a ete ajouter avec succes</span>
                <span class="glyphicon glyphicon-remove text-danger remNot"></span>
            </p>
        </div>
        <div class="col-xs-12">
            <h1 id="h1_rub"><span class="glyphicon glyphicon-arrow-left text-danger retour_menu"></span>Ajouter une <span class="hidden-xs">nouvelle </span>rubrique</h1>
            <p class="text-justify">
                Bonjour <?=$_SESSION['nom_personne']?>, sur cette interface vous pouvez ajouter un nouvelle rubrique :
            </p>
        </div>
        <div class="col-xs-12">
          <form  method="POST" class="form-horizontal connect_form" id="form_rubrique">
                <!--Interface d'ajout de rubriques-->
                <div class="connect_form_div">
                    <input type="hidden" id="onglet_check" name="onglet" value="<?=$outil1->check_img($_GET)['onglet']?>">
                    <input type="hidden" id="groupe_check" name="groupe_check" value="<?=$outil1->check_img($_GET)['groupe']?>">
                    <input type="hidden" id="groupe_rubrique_check" name="<?=$outil1->check_img($_GET)['typeId']?>" value="<?=$outil1->check_img($_GET)['id_recup']?>">
                    <div class="col-xs-12 text-danger text-right" id="alert_no_ru">
                        <span id="sms_alert_no_ru">les caractères alphanumériques ne sont pas utilisés</span>
                        <span class="glyphicon glyphicon-remove" id="close_alert_no_ru"></span>
                    </div>
                    <div class="form-group">
                        <label for="nom_rubrique" class="col-sm-2 control-label">Rubrique</label>
                        <div class="col-sm-10">
                          <input type="text" name="nom_rubrique" class="form-control control_border" id="nom_rubrique" placeholder="Entrer le nom de la rubrique" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description_ru" class="col-sm-2 control-label">Description</label>
                        <div class="col-sm-10">
                          <!-- <input type="text" name="description_ru" class="form-control control_border" id="description_ru" placeholder="entrer une bref description..." required> -->
                          <textarea name="description_ru" class="form-control control_border" id="description_ru" placeholder="" required rows="5" cols="33">Entrer une brève description... 
                          </textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10">
                            <button  type="submit" name="submit_rubrique" class="btn btn-primary" id="submit_rubrique">Ajouter</button>
                        </div>
                    </div>
                </div>
          </form>
        </div>
    </div>
    <div class="row main_row main_row5">
        <div class="col-xs-12 bg-success text-success notif" id="notif_dossier">
            <p style="display: flex; align-content: center; justify-content: space-between;">
                <span><span class="glyphicon glyphicon-ok"></span> Votre <span class="text-info">Dossier</span> a ete ajouter avec succes</span>
                <span class="glyphicon glyphicon-remove text-danger remNot"></span>
            </p>
        </div>
        <div class="col-xs-12">
            <h1 id="h1_doss"><span class="glyphicon glyphicon-arrow-left text-danger retour_menu"></span>Ajouter un <span class="hidden-xs">nouveau </span>dossier</h1>
            <p class="text-justify">
                Bonjour <?=$_SESSION['nom_personne']?>, sur cette interface vous pouvez ajouter un nouveau dossier :
            </p>
        </div>
        <div class="col-xs-12" id="dossier_div">
            <!--  div utilisable via ajax  -->
            <?php //include_once 'dossier/dossier.php'; ?>
        </div>
    </div>
    <div class="row main_row main_row6">
        <div class="col-xs-12">
            <h1 class="exp_h1" id="exploh1">
                <span class="glyphicon glyphicon-arrow-left text-danger retour_menu">
                </span>
                <span>EXPLORATEUR</span>
                <div class="explo_search">
                    <form class="form-horizontal explo_form">
                        <div class="form-group">
                            <input type="text" class="form-control" id="recherche" name="recherche" placeholder="Entrer votre recherche ici..">
                        </div>
                    </form>
                    <span class="glyphicon glyphicon-search"></span>
                </div>
            </h1>
            <hr>
            <p class="text-center">
                Bienvenue dans l'explorateur de la base de donnée
            </p>

            <div class="panel panel-danger" id="explore_rub">
              <!--  div d'exploration de rubrique: utilisable via ajax  -->
            <?php //include_once 'rubrique/rubrique.php'; ?>
            </div>
        </div>
        <div class="col-xs-12">
            <!--  div utilisable via ajax  -->
            <?php //include_once 'dossier/dossier.php'; ?>
        </div>
    </div>
    <div class="row main_row main_row7">
        <div class="col-xs-12">
            <h1 id="h1_emp bg-primary"><span class="glyphicon glyphicon-arrow-left text-danger retour_menu"></span>Le personnel</h1>
            <hr>
            <p class="text-justify">
                Bonjour <?=$_SESSION['nom_personne']?>, vous êtes sur l'interface de gestion du personnel :
            </p>
        </div>
        <div class="col-xs-12" id="check_emp">
            <!--interface d'ajout d'employer chargé avec ajax-->
        </div>
    </div>
    <div class="pagi_right">
        <span class="glyphicon glyphicon-chevron-right"></span>
    </div>
</div>
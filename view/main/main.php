<div id="main1" class="container main">
    <div class="row">
        <?php
        if (isset($_SESSION['gly']) AND $_SESSION['gly']!='') {
            ?>
            <div class="col-xs-12 bg-danger" id="gly">
              <span class="text-danger" id="span_gly1"><?=$_SESSION['gly']?></span>
              <span class="glyphicon glyphicon-arrow-right text-info" id="span_gly2" style="font-size: 20px;"></span>
            </div>
            <?php
            $_SESSION['gly']='';
        }   ?>
        <div class="col-xs-12">
            <h1 class="text-center h1_title">Plateforme de numérisation  administrative</h1>
            <p class="p_accueil">
                Plateforme de <span class="content_span">gestion</span> et de <span class="content_span">numérisation</span> de la <span  class="content_span">documentation administrative</span>. Elle permet de creer des dossier, d'y insérer vos documents pdf et enfin d'y ranger le tout dans des rubriques spécifiques. Ainsi vous pourrez desormais stocker toute votre documentation physique en <span class="content_span">fichier numérique</span> sans problèmes et en quelques cliques.
            </p>
            <hr>
            <p class="p_btn">
                Pour accéder à la plateforme veillez cliquer ci-dessous. 
            </p>
            <p class="p_btn">
                <button class="btn btn-info" id="goToConnect">Connectez-vous</button>
            </p>
        </div>
    </div>
</div>
<div id="small_device">
    <div>
        <span id="small_device1">Num</span><span id="small_device2">eriX</span> <span id="small_device3">Gab</span> est une plateforme de gestion et de numérisation de la documentation administrative. Elle permet de creer des dossiers, d'y insérer vos documents pdf et enfin d'y ranger le tout dans des rubriques spécifiques. Ainsi vous pourrez desormais stocker toute votre documentation physique en fichiers numériques sans problèmes et en quelques cliques.
    </div>
    <br/>
    <div class="text-center info_device">Cette application n'est visible que pour laptop et desktop.</div><br/><br/><br/><br/>
</div>
<?php 
    include_once 'form_connect.php';
?>
<div id="main3" class="container main">
    <div class="row">
        <div class="col-xs-12">
            <h1 class="text-center h1_title">Aide</h1>
            <p>Les services disponibles sur cette plateforme sont :</p>
            <hr>
            <h2 class="text-info">1-Rubrique</h2>
            <p class="p_accueil">
                Sur cette interface, vous pouvez ajouter à votre base de données une nouvelle rubrique qui contiendra vos futurs dossiers.
            </p>
            <hr>
            <h2 class="text-info">2-Dossier</h2>
            <p class="p_accueil">
                Sur cette interface, vous pouvez ajouter à vos rubriques de nouveaux dossiers qui contiendront vos futurs documents numérisés.
            </p>
            <hr>
            <h2 class="text-info">3-Document</h2>
            <p class="p_accueil">
                Sur cette interface, vous pouvez ajouter à vos dossiers des documents de type :<br/>
                WORD, EXCEL, POWERPOINT, PDF, JPEG, PNG.
            </p>
            <hr>
            <h2 class="text-info">4-Explorateur</h2>
            <p class="p_accueil">
                Sur cette interface, vous pouvez visioner l'ensemble de vos données (Rubrique->Dossier->documents) et les télécharger si besoin. <br/>
                <span class="text-primary">N.B :</span>
                <span class="text-danger">Seul les fichiers pdf sont disponibles en téléchargement.</span>
            </p>
            <hr>
            <p class="p_btn">
                <button class="btn btn-primary" id="goToHome">Retour a l'accueil</button>
            </p>
        </div>
    </div>
</div>
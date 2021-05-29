<div class="container bbAccueil">
    <div class="row">
        <div class="col-xs-12 bbAccueil_div">
            <img class="img-responsive" src="assets/img/gabon1.jpg" alt="">
            <div class="bbBottomTitle">
                <h1>Bibliothèque Numérique Institutionnelle</h1>
                <?php
                if (isset($_SESSION['fonction_personne']) AND $_SESSION['fonction_personne']!='exclu') {
                    ?>
                    <h2 class="text-center">Cliquer sur le logo de l'établissement</h2>
                    <?php
                }
                ?>
                <div class="bbOption">
                    <?php
                    if (($_SESSION['institution'] == 'etablissements' OR $_SESSION['institution'] == 'tout') AND ($_SESSION['id_inst'] == 1 OR $_SESSION['id_inst'] == 'done')) {
                    
                        ?>
                        <a class="bbOp1" href="index.php?page=service&section=EPM">
                            <img src="assets/img/EPM.png" alt="epm">
                        </a>
                        <?php
                    }
                    if (($_SESSION['institution'] == 'etablissements' OR $_SESSION['institution'] == 'tout') AND ($_SESSION['id_inst'] == 3 OR $_SESSION['id_inst'] == 'done')) {

                        ?>
                        <a class="bbOp1" href="index.php?page=service&section=INS">
                            <img src="assets/img/insab.png" alt="insab">
                        </a>
                        <?php
                    }
                    if (($_SESSION['institution'] == 'etablissements' OR $_SESSION['institution'] == 'tout') AND ($_SESSION['id_inst'] == 4 OR $_SESSION['id_inst'] == 'done')) {
                    ?>
                        <a class="bbOp1" href="index.php?page=service&section=FS">
                            <img src="assets/img/faculte.png" alt="fac">
                        </a>
                        <?php
                    }
                    ?>

                </div>
                <div class="bbOption">
                    <?php
                    if (($_SESSION['institution'] == 'etablissements' OR $_SESSION['institution'] == 'tout') AND ($_SESSION['id_inst'] == 2 OR $_SESSION['id_inst'] == 'done')) {
                        ?>
                        <a class="bbOp1" href="index.php?page=service&section=ED">
                        <img class="ed" src="assets/img/ED.png" alt="ed">
                        </a>
                        <?php
                    }
                    if (($_SESSION['institution'] == 'administrations' OR $_SESSION['institution'] == 'tout') AND ($_SESSION['id_inst'] == 1 OR $_SESSION['id_inst'] == 'done')) {
                        ?>
                        <a class="bbOp1" href="index.php?page=service&section=RT">
                            <span>RECTORAT</span>
                        </a>
                            <?php
                    }
                    if (($_SESSION['institution'] == 'administrations' OR $_SESSION['institution'] == 'tout') AND ($_SESSION['id_inst'] == 2 OR $_SESSION['id_inst'] == 'done')) {
                        ?>
                        <a class="bbOp1" href="index.php?page=service&section=SG">
                            <span>SECRETARIAT GENERAL</span>
                        </a>
                            <?php
                    }
                    if($_SESSION['fonction_personne']=='exclu') {
                        ?>
                        <h2 style="color:#c43e1c !important;">Vous n'êtes pas authorisé à accéder à cette plateforme. Nous vous avons déconnecté. Aurevoir!</h2>
                        <?php
                        //on redirige les imposteurs de la plateforme sur l'interface de connexion
                        session_destroy();
                        session_start();
                        $_SESSION['gly'] = 'Vous n\'êtes pas authorisé';
                        
                        $_SESSION['color'] = 'text-danger';
                        //var_dump($_SESSION);
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
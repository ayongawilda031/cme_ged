<?php
/* 	$express1 = ($_SESSION['nom_inst'] == 'all');
	$express2 = ($_SESSION['nom_inst'] == 'EPM' OR $_SESSION['nom_inst'] == 'INS' OR $_SESSION['nom_inst'] == 'FS' OR $_SESSION['nom_inst'] == 'ED' OR $_SESSION['nom_inst'] == 'RT' OR $_SESSION['nom_inst'] == 'SG');
	$express3 = (isset($_GET['section'], $_GET['page']) AND $_GET['page']=='service');
	$express4 = (isset($_GET['section'], $_GET['page']) AND ($_GET['section'] == 'EPM' OR $_GET['section'] == 'INS' OR $_GET['section'] == 'FS' OR $_GET['section'] == 'ED' OR $_GET['section'] == 'RT' OR $_SESSION['nom_inst'] == 'SG'));
 */
	 if (($_SESSION['nom_inst'] == 'EPM' OR $_SESSION['nom_inst'] == 'INS' OR $_SESSION['nom_inst'] == 'FS' OR $_SESSION['nom_inst'] == 'ED' OR $_SESSION['nom_inst'] == 'RT' OR $_SESSION['nom_inst'] == 'SG') AND (isset($_GET['section'], $_GET['page']) AND $_GET['page']=='service')) {
		$_GET['section']=$_SESSION['nom_inst'];
	} else if(!(isset($_GET['section'], $_GET['page']) AND ($_GET['section'] == 'EPM' OR $_GET['section'] == 'INS' OR $_GET['section'] == 'FS' OR $_GET['section'] == 'ED' OR $_GET['section'] == 'RT' OR $_GET['section'] == 'SG'))) {
		$_GET['section']='';
		$_GET['page']='';
	} /**/
    $outil1 = new Outils($_GET, $db);
	
	//var_dump($outil1->etab_img());
	//$popopo = (isset($_GET['page'], $_GET['section']) AND $_GET['page']=='service' AND ($_GET['section']==$_SESSION['nom_inst'] OR $_SESSION['nom_inst']=='all') AND ($outil1->check_name($_GET)!='error404' OR $_SESSION['fonction_personne']!='exclu')) OR ($outil1->check_name($_GET)!='error404' OR $_SESSION['fonction_personne']!='exclu');
	
	
	if (($outil1->check_name($_GET)!='error404' OR $_SESSION['fonction_personne']!='exclu')) {	
		?>
		<div class="container-fluid avnav">
			<div class="row">
				<div id="col_nav" class="col-xs-12">
						<div class="div_nav" style="<?=$outil1->check_img($_GET)['couleur']?>">
							<div class="navLink">
								<a id="banner" href="index.php">
									<img class="<?=$outil1->check_img($_GET)['classe']?>" src="assets/img/<?=$outil1->check_img($_GET)['retour']?>" alt="">
								</a>
							</div>
							<div class="navLink">
								<?php
								if (isset($_SESSION['fonction_personne']) AND $outil1->check_name($_GET)!='error404') {
									?>
									<span class="avnav_title" style="<?=$outil1->check_img($_GET)['text']?>"><?=$outil1->check_name($_GET)?></span>
									<?php
								}
								else{
									?>
									<span class="avnav_title" style="<?=$outil1->check_img($_GET)['text']?>">Université des Sciences et Techniques de Masuku</span>

									<?php
								}
								?>
							</div>
							<!-- <div class="navLink">
								<a href="index.php?page=service">Bibliothèque</a> -->
								<!-- <span id="Biliothèque">Service</span> -->
							<!-- </div> -->
							<?php
							if(isset($_GET['page']) AND $_GET['page']=='service' ){ ?>
								<div class="navLink">
									<span id="navLinkService" style="<?=$outil1->check_img($_GET)['text']?>">Service</span>
								</div>
								<?php
								if (isset($_SESSION['droit']) AND ($_SESSION['droit']=='superUser' OR $_SESSION['droit']=='admin1')) {?>
									<div class="navLink">
										<input type="hidden" name="fonction" value="ici_fonction_dirig" id="fonction_emp">
										<span id="navLinkAdd" style="<?=$outil1->check_img($_GET)['text']?>">Gestion des employers</span>
									</div>
									<?php
								}
							}?>
							<div class="navLink">
								<a href="controller/nav/controller_disconnect.php" style="<?=$outil1->check_img($_GET)['text']?>" id="dcnct">deconnexion</a>
							</div>
						</div>
				</div>
			</div>
			<div id="nom_entreprise">
				<span><?=$_SESSION['nom_personne'].' '.$_SESSION['prenom_personne']?></span><br>
				<?php if (isset($_SESSION['fonction_personne'], $_SESSION['institution'], $_SESSION['id_inst'])) {?>
					<span class="text-danger"><?=$_SESSION['fonction_personne']?></span><br>
					
				<?php } ?>
			</div>
		</div>
		<?php 
	}
	else {
		header('location: index.php');
	}
 ?>
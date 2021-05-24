<?php
    $outil1 = new Outils($_GET);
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
						<span class="avnav_title" style="<?=$outil1->check_img($_GET)['text']?>"><?=$outil1->check_name($_GET)?></span>
					</div>
					<!-- <div class="navLink">
						<a href="index.php?page=service">Bibliothèque</a> -->
						<!-- <span id="Biliothèque">Service</span> -->
					<!-- </div> -->
					<?php if(isset($_GET['page']) AND $_GET['page']=='service' ){ ?>
						<div class="navLink">
							<span id="navLinkService" style="<?=$outil1->check_img($_GET)['text']?>">Service</span>
						</div>
						<div class="navLink">
							<input type="hidden" name="fonction" value="<?=$_SESSION['fonction_personne']?>" id="fonction_emp">
							<span id="navLinkAdd" style="<?=$outil1->check_img($_GET)['text']?>">Ajouter employer</span>
						</div>
					<?php } ?>
					<div class="navLink">
						<a href="controller/nav/controller_disconnect.php" style="<?=$outil1->check_img($_GET)['text']?>" id="dcnct">deconnexion</a>
					</div>
				</div>
		</div>
	</div>
	<div id="nom_entreprise">
		<span><?=$_SESSION['nom_personne'].' '.$_SESSION['prenom_personne']?></span>
	</div>
</div>
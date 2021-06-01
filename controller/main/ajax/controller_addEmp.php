<?php
session_start();
require '../../../setting.php';
if ($_POST) {
    $format_post = new FormatForm;
    $donnees = $format_post->getForm($_POST);
    if (!empty($donnees) AND array_key_exists('nom_personne', $donnees) AND array_key_exists('prenom_personne', $donnees) AND array_key_exists('id_dirig', $donnees) AND array_key_exists('tel_personne', $donnees) AND array_key_exists('pseudo_personne', $donnees) AND array_key_exists('password_personne', $donnees)) {
    	if (strlen($donnees['password_personne'])>=8) {
		    $password_personne = $donnees['password_personne'];
	        if (strlen($donnees['nom_personne'])>=4) {
		    	$nom_personne = $donnees['nom_personne'];
		        //on teste l'existence de certains caracteres dans les chaines entrees
		        $caractere  = [';', ',', '"', "'", '$','+', '*','?','<','>',']','[','{','}','+','#','^','|','%','!','=','(',')','`','~',':'];
		        $char_exclu = new SearchChar($nom_personne);
		        $char_excluTest = $char_exclu->search($caractere);
	        	if ($char_excluTest=='caractere existant'){
	        		echo json_encode('Les caracteres alphanumeriques sont exclus dans le nom');
	        	}
	        	else{
	        		if (strlen($donnees['prenom_personne'])>=4) {
				    	$prenom_personne = $donnees['prenom_personne'];
				        //on teste l'existence de certains caracteres dans les chaines entrees
				        $caractere  = [';', ',', '"', "'", '$','+', '*','?','<','>',']','[','{','}','+','#','^','|','%','!','=','(',')','`','~',':'];
				        $char_exclu1 = new SearchChar($prenom_personne);
				        $char_excluTest1 = $char_exclu1->search($caractere);
				    	if ($char_excluTest1=='caractere existant') {
	        				echo json_encode('Les caracteres alphanumeriques sont exclus dans le prenom');
				    	}
				    	else{
						    $pseudo_personne = $donnees['pseudo_personne'];
					        //on teste l'existence de certains caracteres dans les chaines entrees
					        $caractere  = [';', ',', '"', "'", '$','+', '*','?','<','>',']','[','{','}','+','#','^','|','%','!','=','(',')','`','~',':'];
					        $char_exclu2 = new SearchChar($pseudo_personne);
					        $char_excluTest2 = $char_exclu2->search($caractere);
					        if ($char_excluTest2=='caractere existant') {
					        	echo json_encode('Les caracteres alphanumeriques sont exclus dans le pseudo');
					        }
					        else{
						    	$tel_personne = $donnees['tel_personne'];
						    	if (strlen($donnees['tel_personne'])>=8) {
						    		$id_dirig = $donnees['id_dirig'];
							        $personneMan = new PersonnesManager($db);
							        //on teste si le pseudo est déja existant
							        $pseudo_exist = $personneMan->get_Testpseudo($pseudo_personne);
							        if ($pseudo_exist=='Error data') {
							        	//on definit un tableau
							        	$donnees_pers = array(
							        		'nom_personne' => $nom_personne,
							        		'prenom_personne' => $prenom_personne,
							        		'id_dirig' => $id_dirig,
							        		'tel_personne' => $tel_personne,
							        		'pseudo_personne' => $pseudo_personne,
							        		'password_personne' => $password_personne
							        	);
							        	//on hydrate l'objet personne
							        	$personne = new Personnes($donnees_pers);
							        	//ensuite on ajoute les information de la personne à la base de donnée
							        	$personneMan->add($personne);
										//on recupère l'identifiant de la personne ajoutée
										$personne_recup = $personneMan->get_pseudo($pseudo_personne, $password_personne);
										$id_personne = $personne_recup->id_personne();
										//on rempli la table role
										$donnee_role = array(
											'id_dirig' => $id_dirig, 
											'id_personne' => $id_personne,
											'date_role'=>date('Y-m-d H:m:s'),
											'censure'=>0,
										);
										$roleMan = new RoleManager($db);
										$role = new Role($donnee_role);
										$roleMan->add($role);
										echo json_encode('La personne a ete ajoute avec succes');
										
										//$roleMan->add($role);

							        }
							        else echo json_encode('Ce pseudo existe deja');
						    	}
						    	else echo json_encode('le numero doit contenir au moins 8 caracteres');
						    }
					    }
	        		}
	        		else echo json_encode('Le prenom doit contenir au moins 4 caracteres');

	        	}
	        }
	        else echo json_encode('Le nom doit contenir au moins 4 caracteres');
    	}
    	else echo json_encode('Le mot de passe doit contenir au moins 8 caracteres');
        
    }
	else echo json_encode('Veillez remplir tous les champs');
}
else echo json_encode('Une erreur est survenue');
?>
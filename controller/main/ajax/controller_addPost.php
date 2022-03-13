<?php
session_start();
require '../../../setting.php';
require_once '../../Outils.class.php';
if ($_POST) {
    $format_post = new FormatForm;
    $donnees = $format_post->getForm($_POST);
    if (!empty($donnees) AND array_key_exists('fonction_poste', $donnees) AND array_key_exists('grade_poste', $donnees) AND array_key_exists('droit_poste', $donnees) AND array_key_exists('structure', $donnees)) {
    	if (strlen($donnees['fonction_poste'])>1) {
		    	$fonction_poste = $donnees['fonction_poste'];
		        //on teste l'existence de certains caracteres dans les chaines entrees
		        $caractere  = [';', ',', '"', "'", '$','+', '*','?','<','>',']','[','{','}','+','#','^','|','%','!','=','(',')','`','~',':'];
		        $char_exclu = new SearchChar($fonction_poste);
		        $char_excluTest = $char_exclu->search($caractere);
	        	if ($char_excluTest=='caractere existant'){
                    $arrayNam = array(
                        'result' => $donnees,
                        'msg' => 'Les caracteres alphanumeriques ne sont pas authorisés'
                    );
	        		echo json_encode($arrayNam);
	        	}
	        	else{
                    $droit_poste = $donnees['droit_poste'];
                    $structure = $donnees['structure'];
                    $grade_poste = $donnees['grade_poste'];
                    //on teste l'existence de certains caracteres dans les chaines entrees
                    $caractere  = [';', ',', '"', "'", '$','+', '*','?','<','>',']','[','{','}','+','#','^','|','%','!','=','(',')','`','~',':'];
                    $char_exclu1 = new SearchChar($droit_poste);
                    $char_excluTest1 = $char_exclu1->search($caractere);
                    $char_exclui = new SearchChar($structure);
                    $char_excluTesti = $char_exclui->search($caractere);
                    $char_exclug = new SearchChar($grade_poste);
                    $char_excluTestg = $char_exclug->search($caractere);
                    if ($char_excluTest1=='caractere existant' || $char_excluTesti=='caractere existant' || $char_excluTestg=='caractere existant') {
                        echo json_encode('Les caracteres alphanumeriques sont pas authorisés');
                    }
                    else{
                        //on charge l'outil pour recupérer les valeurs afférentes à la structure
                        $outil1 = new Outils($_GET, $db);
                        //$donnee4 = array('sub' => , );
                        $donnee_outil1 = $outil1->check_img($donnees);
                        $dirigeantMan = new dirigeantsManager($db);
                        //on teste si le pseudo est déja existant
                        $poste_exist = $dirigeantMan->get_Testposte($fonction_poste);
                        if ($poste_exist=='Error data') {
                            //on definit un tableau
                            $donnees_dirig = array(
                                'fonction_dirig' => $fonction_poste,
                                'droit_dirig' => $droit_poste,
                                'grade_dirig' => $grade_poste
                            );
                            //on définit le type d'id et le nom
                            $donnees_dirig[$donnee_outil1['typeId']] = $donnee_outil1['id_recup'];
                            //on hydrate l'objet dirigeant
                            $dirigeant = new Dirigeants($donnees_dirig);
                            //ensuite on ajoute les informations du nouveau dirigeant à la base de données
                            //var_dump($dirigeant);
                            $dirigeantMan->add($dirigeant);
                            /* //on recupère l'identifiant de la personne ajoutée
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
                            $roleMan->add($role); */
                            $arrayName = array(
                                'msg' => 'Le poste a ete ajoute avec succes'
                            );
                            echo json_encode($arrayName);
                            
                            //$roleMan->add($role);

                        }
                        else{
                            $arrayName = array(
                                'msg' => 'Ce poste existe deja'
                            );
                            echo json_encode($arrayName);
                        }
                    }

	        	}
    	}
    	else{
            $arrayName = array(
                'msg' => 'Le poste doit contenir au moins 2 caracteres'
            );
            echo $arrayName;
        }
        
    }
	else{
        $arrayName = array(
            'msg' => 'Veillez remplir tous les champs'
        );
        echo json_encode($arrayName);
    }
}
else{
    $arrayName = array(
        'msg' => 'Une erreur est survenue'
    );
    echo json_encode($arrayName);
}
?>
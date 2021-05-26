<?php
	session_start();
	//$_POST['id_document']=56;
	//on definit la fonction de décomposition des nom
	function decomposeChemin($nom) 
	{    /* coupe le string en fonction du signe arobase */
	    $elements = explode("./../", $nom);
	    
	    /* donne une clé aux composants */
	    $composants = array(
	           "bad"    =>    $elements[0],
	           "true"    =>    $elements[1]
	        );

	    $comp = explode('/', $composants['true']);
	    //on definit les clé de sortie

	    $comp_out = array(
				"dir" => $comp[0],
	           "section"    =>    $comp[1],
	           "rubrique"    =>    $comp[2],
	           "dossier"	=>	$comp[3]
	        );
	    return $comp_out;
	}
	//os teste si l'id recupéré dans l'URL existe 
	if (isset($_POST['id_document'], $_POST['section'])) {
		$id=(int)$_POST['id_document'];
		$section = htmlspecialchars(trim($_POST['section']));
		//on extencie l'objet pdo
		include_once '../../../setting.php';
		include_once '../../Outils.class.php';
		$outil1 = new Outils($_POST);
		// on extencie l'objet manager
		$managerDoc = new DocumentsManager($db);
		$get_id=$managerDoc->get($id);
		if (!empty($get_id)) {
			$nom_doc = $get_id->nom_document();
			$chemin_doc = decomposeChemin($get_id->chemin_document());
			//on télécharge le fichier
			//header("location: ../fichiers/".$nom_doc);
			//$file = "../fichiers/".$nom_docs;
			$tab = [
				'current_pdf'=>$nom_doc,
				'dir'=>$chemin_doc['dir'],
				'section'=>$chemin_doc['section'],
				'rubrique'=>$chemin_doc['rubrique'],
				'dossier'=>$chemin_doc['dossier']
			];
		}
	}
	else{
		$tab = ['current_pdf'=>'Erreur'];
	}
	echo json_encode($tab)
	//var_dump($tab);
?>
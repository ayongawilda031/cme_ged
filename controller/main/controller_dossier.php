<?php 
/*$_POST['nom_dossier'] = 'dossier 1';
$_POST['description_do'] = 'blablabla';
$_POST['id_rubrique'] = 33;*/
include_once '../../setting.php';
if (isset($_POST)) {
    $format_post = new FormatForm;
    $donnees = $format_post->getForm($_POST);
    //echo json_encode($donnees);
    if(!empty($donnees) AND array_key_exists('nom_dossier', $donnees) AND array_key_exists('description_do', $donnees) AND array_key_exists('id_rubrique', $donnees) AND array_key_exists('onglet', $donnees)){

        $onglet = $donnees['onglet'];
        $nom_dossier = lcfirst($donnees['nom_dossier']);
        $description_dossier = $donnees['description_do'];
        $date_dossier = date('Y-m-d H:m:s');
        $date_statut = date('Y-m-d H:m:s');
        $id_rubrique = (int)$donnees['id_rubrique'];
        $id_statut = 1;
        $caractere  = [';', ',', '"', '\'', '$','+', '*','?','<','>',']','[','{','}','+','#','^','|','%','!','=','(',')','`','~',':'];
        $char_exclu = new SearchChar($nom_dossier);
        $char_excluTest = $char_exclu->search($caractere);
        //on ajoute le dossier à la rubrique dans le serveur
        $rubriqueMan = new RubriquesManager($db);
        $rubrique = $rubriqueMan->get($id_rubrique);
        $nom_rubrique = $rubrique->nom_rubrique();
        //on crée un fichier
        $chemin = '../../fichiers/'.$onglet.'/'.$nom_rubrique.'/'.$nom_dossier;
        if (!file_exists($chemin)) {
            //on extensie l'objet manager du dossier
            $dossierMan = new DossiersManager($db);
            // $list = $dossierMan->getList();
            // if (empty($list)) {
            //     $check_dossier = 'plein';
            // }
            // else{
            //     $check_dossier = $dossierMan->get_nom($nom_dossier);
            // }
            //on verifie si le nom du dossier contient des caractères inapropriés
            if ($char_excluTest=='caractere existant') {
                echo json_encode($char_excluTest);
            }
            else{
                $donnees_dossier = array(
                    'id_dossier' => '',
                    'nom_dossier' => $nom_dossier,
                    'description_dossier' => $description_dossier,
                    'date_dossier' => $date_dossier,
                    'date_statut' => $date_statut,
                    'id_rubrique' => $id_rubrique,
                    'id_statut' => $id_statut
                );
                //echo json_encode($donnees_dossier);
                $dossier = new Dossiers($donnees_dossier);
                //on ajoute la nouvelle dossier
                if ($dossierMan->add($dossier)==false) {
                    //on crée le fichier
                    mkdir($chemin, 0777);
                    echo json_encode('Success');
                }
                else{
                    echo json_encode('Error');
                }
            }
        }
        else{
            echo json_encode('vide');
        }
    }
}
?>
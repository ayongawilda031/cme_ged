<?php 
session_start();
/*$_POST['nom_rubrique']='r4';
$_POST['description_ru']='blablabla';*/
include_once '../../setting.php';
if (isset($_POST)) {
    $format_post = new FormatForm;
    $donnees = $format_post->getForm($_POST);
    if(!empty($donnees) AND array_key_exists('nom_rubrique', $donnees) AND array_key_exists('description_ru', $donnees)){
        $nom_rubrique = lcfirst($donnees['nom_rubrique']);
        $description_rubrique =$donnees['description_ru'];
        $id_personne = $_SESSION['id_personne'];
        $caractere  = [';', ',', '"', "'", '$','+', '*','?','<','>',']','[','{','}','+','#','^','|','%','!','=','(',')','`','~',':'];
        $char_exclu = new SearchChar($nom_rubrique);
        $char_excluTest = $char_exclu->search($caractere);
        if ($char_excluTest=='caractere existant') {
            echo json_encode($char_excluTest);
        }
        else{
            $donnees_rubrique = array('id_rubrique' => '', 'nom_rubrique' => $nom_rubrique);
            $rubriqueMan = new RubriquesManager($db);
            $rubrique = new Rubriques($donnees_rubrique);
            //on crée un fichier
            $chemin = '../../fichiers/'.$nom_rubrique;
            if (!file_exists($chemin)) {
                //on ajoute la nouvelle rubrique
                if ($rubriqueMan->add($rubrique)==false) {
                    //on recupère l'id de la rubrique ajoutée
                    $recup_rub =  $rubriqueMan->get_rubrique();
                    $id_rubrique = $recup_rub->id_rubrique();
                    //on definit la date actuelle
                    $now = date('Y-m-d H:m:s');
                    //on ajoute le traitement
                    $donnee_traitement = array(
                        'id_personne' => $id_personne,
                        'id_rubrique' => $id_rubrique,
                        'date_traitement' => $now,
                        'description_traitement' => $description_rubrique
                    );
                    $traitementMan = new TraitementManager($db);
                    $traitement = new Traitement($donnee_traitement);
                    $traitementMan->add($traitement);

                    //var_dump($recup_rub);
                    //on ajoute le fichier créé au repertoire
                    mkdir($chemin, 0777);
                    echo json_encode('Success');
                }
                else{
                    echo json_encode('Error');
                }
            }
            else{
                echo json_encode('exist');
            }
        }
    }
}
?>
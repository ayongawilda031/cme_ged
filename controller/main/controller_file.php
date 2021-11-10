<?php
session_start();
include_once '../../setting.php';
include_once '../Outils.class.php';
$outil1 = new Outils($_POST, $db);
$format_post = new FormatForm;
$donnees = $format_post->getForm($_POST);
$donnees1 = $format_post->getForm($_FILES);
//var_dump($_POST,$donnees,$_FILES);

if (isset($_POST['submit_connect'], $_FILES) AND !empty($_FILES) AND !empty($donnees)) {
    if (array_key_exists('nom_rubrique_list', $donnees) AND array_key_exists('nom_dossier_list', $donnees) AND array_key_exists('nom_doc', $donnees) AND array_key_exists('nom_desc', $donnees) AND array_key_exists('section', $donnees) AND ($_FILES['fichier']['error']==0 OR $_FILES['fichier']['error']==1)) {
        //on definit une fonction permettant de formater le nom du document
        function good_name($chaine){
            $espace = array(' ','\'','"',';','$','~','é','è','à','ê','ù',',');
            $tiret = array('','-','-','-','-','-','e','e','a','e','u','');
            return str_replace($espace, $tiret, $chaine);
        }
        $section = $donnees['section'];
        $titre_doc = good_name($donnees['nom_doc']);
        $nom_desc = $donnees['nom_desc'];
        $id_dossier = (int)$donnees['nom_dossier_list'];
        $id_rubrique = (int)$donnees['nom_rubrique_list'];
        //on definit le chemin du fichier
        $rubriqueMan = new RubriquesManager($db);
        $dossierMan = new DossiersManager($db);
        $rubrique = $rubriqueMan->get($id_rubrique);
        $nom_rubrique = $rubrique->nom_rubrique();
        $dossier = $dossierMan->get($id_dossier);
        $nom_dossier = $dossier->nom_dossier();
        $chemin = '../../fichiers/'.$section.'/'.$nom_rubrique.'/'.$nom_dossier;
        if (file_exists($chemin)) {
            //decomposition du nom du fichier
            function file_name($file) 
            {    //coupe le string en fonction du signe point 
                $elements = explode(".", $file);
                
                // donne une cle aux composants 
                $composants = array(
                       "name"    =>    $elements[0],
                       "extension"    =>    end($elements)
                    );

                return $composants;
            }
            $file_name = file_name($_FILES['fichier']['name']);
            //on remplace le nom du fichier par le nom renseigné dans le champ du formulaire
            $file_name['name']=$titre_doc;
            //on formate le nom
            $name = $file_name['name'].".".$file_name['extension'];
            //ajout du document dans le repertoire
            //tableau des données
            $donnees = array(
                'name' => $name,
                'type' => $_FILES['fichier']['type'],
                'tmp_name' => $_FILES['fichier']['tmp_name'],
                'error' => $_FILES['fichier']['error'],
                'size' => $_FILES['fichier']['size'],
                'chemin' => $chemin.'/'
            );
            // on hydrate la classe doc
            $doc = new Doc($donnees);
            //on ajoute le fichier au repertoire
            $add_file = new DocManager($doc);
            $msg = $add_file->msg();
            //var_dump($msg,$doc->size());
            if (isset($msg) AND $msg=='Le fichier a ete charge avec succes') {
                //si le fichier a été ajouté avec succes on stocke les informations dans la base de données
                $donnees2 = array(
                    'id_document' => '',
                    'nom_document' => $doc->name(),
                    'description_document' => $nom_desc,
                    'taille_document' => $doc->size(),
                    'extension_document' => $file_name['extension'],
                    'chemin_document' => $doc->chemin(),
                    'date_document' => date('Y-m-d H:m:s'),
                    'id_dossier' => $id_dossier,
                    'id_personne' => $_SESSION['id_personne'],
                    'id_type' => 1
                );
                //on hydrate la classe documents
                $document = new Documents($donnees2);
                //on ajoute le document a la base de donnée
                $manage_doc = new DocumentsManager($db);
                //on teste si le document qu'on veut ajouter n'est pas déja présent
                $list_doc = $manage_doc->getList();
                //on initialise les tableaux et variables qui vont être utilisé dans la boucle
                $tab1 = [];
                $tab2 = [];
                $tab3 = [];
                $m = '';
                $n = '';
                $o = '';
                //on lance une boucle qui parcoure la liste des classes retournées
                for ($i=0; $i <count($list_doc) ; $i++) {
                    $tab1[$i]=$list_doc[$i]->nom_document();
                    $tab2[$i]=$list_doc[$i]->taille_document();
                    $tab3[$i]=$list_doc[$i]->id_dossier();
                    //si le nom du document tapé par l'utilisateur, la taille et le dossier ne correspondent pas on vide l'index
                    if ($tab1[$i]!=$document->nom_document() OR $tab2[$i]!=$document->taille_document() OR $tab3[$i]!=$document->id_dossier()) {
                        $tab1[$i]='';
                        $tab2[$i]='';
                        $tab3[$i]='';
                    }
                    //on concatène les index avec des variables
                    $m.=$tab1[$i];
                    $n.=$tab2[$i];
                    $o.=$tab3[$i];
                    //si les variables concaténées ne sont pas vides on stocke l'objet correspond
                    if ($n!='' OR $m!='' OR $o!='') {
                        $list_doc2=$list_doc[$i];
                    }
                    //sinon on retourne un message d'erreur
                    else{
                        $list_doc2='error';
                    }
                }
                if ($m==$document->nom_document() AND $n==$document->taille_document() AND $o==$document->id_dossier()) {
                    $sms="ce document est deja existant";
                    $_SESSION['sms']=$sms;
                    $_SESSION['color']='text-danger';
                    header("location: ../../index.php?page=service&section=$section");
                    /*if ($document->id_genre()==8) {
                        header("location: ../../index.php?page=compte&option=infos_perso&consult=cv&statut=add");
                    }
                    else{
                        header("location: ../../index.php?page=compte&option=dossier&statut=add");
                    }*/
                }
                else{
                    $sms="Le fichier a ete ajoute avec succes";
                    $_SESSION['sms']=$sms;
                    $_SESSION['color']='text-success';
                    $add_document = $manage_doc->add($document);
                    header("location: ../../index.php?page=service&section=$section");
                    /*if ($document->id_genre()==8) {
                        header("location: ../../index.php?page=compte&option=infos_perso&consult=cv&statut=existe");
                    }
                    else{
                        header("location: ../../index.php?page=compte&option=dossier&statut=existe");
                    }*/
                }           
                //var_dump($document);
            }
            elseif (isset($msg) AND $msg=='Le fichier doit etre inferieur a 2Mo') {
                    $sms="La taille du fichier doit etre inferieur a 2Mo";
                    $_SESSION['sms']=$sms;
                    $_SESSION['color']='text-danger';
                    header("location: ../../index.php?page=service&section=$section");
                    /*if (isset($_GET['ID']) AND $_GET['ID']==sha1(8)) {
                        header("location: ../../index.php?page=compte&option=infos_perso&consult=cv&statut=full");
                    }
                    else{
                        header("location: ../../index.php?page=compte&option=dossier&statut=full");
                    }*/
            }
            //var_dump($donnees2);
            //echo $doc->chemin_definitif();
            //var_dump($_FILES['fichier']); 
        }
        else{
            $sms="Erreur: le chemin du fichier est introuvable!";
            $_SESSION['sms']=$sms;
            $_SESSION['color']='text-danger';
            header("location: ../../index.php?page=service&section=$section");

        }
    }
    else{
        $sms="Veillez renseigner le nom et le type de fichier";
        $_SESSION['sms']=$sms;
        $_SESSION['color']='text-danger';
        //var_dump($_FILES);
        header("location: ../../index.php?page=service&section=$section");
        /*if (isset($_GET['ID']) AND $_GET['ID']==sha1(8)) {
            header("location: ../../index.php?page=compte&option=infos_perso&consult=cv&statut=existe");
        }
        else{
            header("location: ../../index.php?page=compte&option=dossier&statut=existe");
        }*/
    }
}
else{
    header("location: ../../index.php?page=service&section=$section&statut=file_add");
}/**/
?>
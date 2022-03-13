<?php 

include_once '../../setting.php';
$format_post = new FormatForm;
$donnees = $format_post->getForm($_POST);
//var_dump($_POST,$donnees);
if (empty($donnees)) {
    /*echo "Erreur lors de la connexion : les champs sont vides";*/
    session_start();
    $_SESSION['color']='text-danger';
    $_SESSION['gly']='Erreur lors de la connexion : les champs sont vides';
    header("location: ../../index.php?page=accueil&statut=connexion");
}
else if (array_key_exists('submit_connect', $donnees) AND array_key_exists('mail_connect', $donnees) AND array_key_exists('password_connect', $donnees)){

    if (strlen($donnees['password_connect'])>=8) {

        $pseudo = $donnees['mail_connect'];
        $password = $donnees['password_connect'];
        //on teste l'existence de certains caracteres dans les chaines entrees
        $caractere  = [';', ',', '"', "'", '$','+', '*','?','<','>',']','[','{','}','+','#','^','|','%','!','=','(',')','`','~',':'];
        $char_exclu = new SearchChar($pseudo);
        $char_excluTest = $char_exclu->search($caractere);

        //on teste si nom est conforme
        if ($char_excluTest=='caractere existant'){
            //echo "Erreur lors de la connexion : Email incorrecte";
            session_start();
            $_SESSION['color']='text-danger';
            $_SESSION['gly']='Erreur lors de la connexion : Email incorrecte';
            header("location: ../../index.php?page=accueil&statut=connexion");
        }
        else{
            //var_dump($donnees);
            // on extencie l'objet manager
            $personnesManager = new PersonnesManager($db);
            //on selectionne les informations de la personnes correspondant à l'email et le mot de passe renseigner
            $personnes=$personnesManager->get_pseudo($pseudo, $password);
            if ($personnes!='Error data') {
                //var_dump($personnes);
                //on recupère les informations de la personne
                $id_personne = $personnes->id_personne();
                //on demarre la session
                session_start();
                $roleMan = new RoleManager($db);
                $role=$roleMan->getPers($id_personne);
                $_SESSION['censure'] = 0;
                if ($role!='vide') {
                    $id_dirig = $role->id_dirig();
                    $_SESSION['censure'] = $role->censure();
                    $dirigMan = new DirigeantsManager($db);
                    $dirigeant = $dirigMan->get($id_dirig);
                    $_SESSION['fonction_personne']=$dirigeant->fonction_dirig();
                    $_SESSION['droit']=$dirigeant->droit_dirig();
                    //on teste l'institution à ouvrir
                    $id_admin = $dirigeant->id_admin();
                    $id_etab = $dirigeant->id_etab();
                    if (is_null($id_admin)) {
                        $_SESSION['institution'] = 'etablissements';
                        $_SESSION['id_inst'] = $id_etab;
                        //on recupère le nom de l'établissement
                        $etab = new EtablissementsManager($db);
                        $instiRecup = $etab->get($_SESSION['id_inst']);
                        $_SESSION['nom_inst']= $instiRecup->sub_etab();
                    }
                    else if (is_null($id_dep)) {
                        //on teste si la personne dans l'institution possède des droits superUser
                        if ($_SESSION['droit']=='superUser') {
                            $_SESSION['institution'] = 'tout';
                            $_SESSION['id_inst'] = 'done';
                            $_SESSION['nom_inst']= 'all';
                        } 
                        else {
                            $_SESSION['institution'] = 'administrations';
                            $_SESSION['id_inst'] = $id_admin;
                            //on recupère le nom de l'administration
                            $admin = new AdministrationsManager($db);
                            $instiRecup = $admin->get($_SESSION['id_inst']);
                            $_SESSION['nom_inst']= $instiRecup->sub_admin();                            
                        }

                    }
                    else {
                        $_SESSION['institution'] = 'inexistant';
                        $_SESSION['id_inst'] = null;
                        $_SESSION['nom_inst']= null;
                    }
                }
                else{
                    if ($id_personne==1) {
                        $_SESSION['fonction_personne']='superUser';
                        $_SESSION['droit']='superUser';
                        $_SESSION['institution'] = 'tout';
                        $_SESSION['id_inst'] = 'done';
                        $_SESSION['nom_inst']= 'all';
                    }
                    else{
                        $_SESSION['fonction_personne']='exclu'; 
                        $_SESSION['droit']=null;
                        $_SESSION['institution'] = 'inexistant';
                        $_SESSION['id_inst'] = null;
                        $_SESSION['nom_inst']= null;
                    }
                }
                //on definit les variables de session
                $_SESSION['id_personne']=$id_personne;
                $_SESSION['nom_personne']=$personnes->nom_personne();
                $_SESSION['prenom_personne']=$personnes->prenom_personne();
                $_SESSION['tel_personne']=$personnes->tel_personne();
                $_SESSION['pseudo_personne']=$personnes->pseudo_personne();
                //$_SESSION['password_personne']=$password_personne;
                //var_dump($_SESSION);
                $_SESSION['color']='text-success';
                $_SESSION['gly']='Connexion etablie';
                header("location: ../../index.php?page=accueil&statut=connexion&enable=ok");
                //echo "Connexion etablie";
            }
            else{
                session_start();
                $_SESSION['color']='text-danger';
                $_SESSION['gly']='Erreur lors de la connexion : Email ou mot de passe incorrecte';
                header("location: ../../index.php?page=accueil&statut=connexion");
               /* echo "Erreur lors de la connexion : Email ou mot de passe incorrecte vous n'etes pas sur cette plateforme";*/
            }
        }
    }
    else{
        session_start();
        $_SESSION['color']='text-danger';
        $_SESSION['gly']='Erreur lors de la connexion : votre mot de passe est incorrecte';
        header("location: ../../index.php?page=accueil&statut=connexion");/**/
        //echo "Erreur lors de la connexion : votre mot de passe est incorrecte"; 
    }
}
else{
    session_start();
    $_SESSION['color']='text-danger';
    $_SESSION['gly']='Erreur lors de la connexion : Veiller remplir tous les champs';
    header("location: ../../index.php?page=accueil&statut=connexion");
}

?>
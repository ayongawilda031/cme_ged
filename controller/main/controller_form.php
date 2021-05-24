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
                $nom_personne = $personnes->nom_personne();
                $prenom_personne = $personnes->prenom_personne();
                $fonction_personne = $personnes->fonction_personne();
                $tel_personne = $personnes->tel_personne();
                $pseudo_personne = $personnes->pseudo_personne();
                $password_personne = $personnes->password_personne();
                //echo $id_personne."<br>";
                //on demarre la session
                session_start();
                //on definit les variables de session
                $_SESSION['id_personne']=$id_personne;
                $_SESSION['nom_personne']=$nom_personne;
                $_SESSION['prenom_personne']=$prenom_personne;
                $_SESSION['fonction_personne']=$fonction_personne;
                $_SESSION['tel_personne']=$tel_personne;
                $_SESSION['pseudo_personne']=$pseudo_personne;
                $_SESSION['password_personne']=$password_personne;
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
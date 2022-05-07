<?php
//classe permettant de partager des informations entre les établissements et les administrations 
class controller_share
{
    private $_id_rubrique;
    private $_db;
    public function __construct(int $id, $db){
        $this->_id_rubrique = $id;
		$this->setDb($db);
    }
    public function share_rub_all(){
        //on recupère la table correspondant à la rubrique que l'on aimerai partager        
        $rubMan = new RubriquesManager($this->_db);
        $rub = $rubMan->get($this->_id_rubrique);
        //on definit le paramètre de partage à 1
        $rub->setPartage_rubrique(1);
        //on update la base de données
        $rubMan->update($rub);
        //on recupère la rubrique modifiée pour verifier si la modification a été faite
        $rub2 = $rubMan->get($this->_id_rubrique);

        $donnee = array(
            'id_rubrique' => $rub->id_rubrique(),
            'nom_rubrique' => $rub->nom_rubrique(),
            'id_admin' => $rub->id_admin(), 
            'id_etab' => $rub->id_etab(), 
            'visible_rubrique' => (int)$rub->visible_rubrique(),
            'partage_rubrique' => (int)$rub->partage_rubrique(),
        );
        $donnee2 = array(
            'id_rubrique' => $rub2->id_rubrique(),
            'nom_rubrique' => $rub2->nom_rubrique(),
            'id_admin' => $rub2->id_admin(), 
            'id_etab' => $rub2->id_etab(), 
            'visible_rubrique' => (int)$rub2->visible_rubrique(),
            'partage_rubrique' => (int)$rub2->partage_rubrique(),
        );
        if ($donnee['partage_rubrique']===$donnee2['partage_rubrique']) {
            return $donnee2;
        }
        else return 'erreur de partage';
    }
    public function share_rub_any($tab_rep, $id_inst){
        //on effectue le partage
        if (count($tab_rep)>0) {
            //on recupère les identifiants de rubrique partagée et de l'institutio qui la partage
            $tab_partage = [];   
            $partageeMan = new PartageeManager($this->_db);
            for ($i=0; $i < count($tab_rep); $i++) {
                $tab_partage[$i] = array(
                    'id_etab' => '', 
                    'id_admin' => '',
                    'id_rubrique' => $this->_id_rubrique,
                    'id_admin' => '',
                    'created_at'=> date('d/m/Y H:m:s'),
                    'deleted_at'=> ''
                );
                //on teste si c'est une administration qui partage
                if (isset($id_inst['id_admin'])) {
                    if (isset($tab_rep[$i]['id_admin'])) {
                        //on prepare le tableau contenant les données qui permettront à l'objet partage de s'hydrater
                        $tab_partage[$i]['id_admin'] = (int)$tab_rep[$i]['id_admin']; 
    
                    }
                    if (isset($tab_rep[$i]['id_etab'])) {
                        //on prepare le tableau contenant les données qui permettront à l'objet partage de s'hydrater
                        $tab_partage[$i]['id_etab'] = (int)$tab_rep[$i]['id_etab'];
                        $tab_partage[$i]['id_admin'] = (int)$id_inst['id_admin'];
                    }
                }
                //on teste si c'est un établissement qui partage
                elseif (isset($id_inst['id_etab'])) {
                    if (isset($tab_rep[$i]['id_admin'])) {
                        //on prepare le tableau contenant les données qui permettront à l'objet partage de s'hydrater
                        $tab_partage[$i]['id_admin'] = (int)$tab_rep[$i]['id_admin']; 
                        $tab_partage[$i]['id_etab'] = (int)$id_inst['id_etab'];
    
                    }
                    if (isset($tab_rep[$i]['id_etab'])) {
                        //on prepare le tableau contenant les données qui permettront à l'objet partage de s'hydrater
                        $tab_partage[$i]['id_etab'] = (int)$tab_rep[$i]['id_etab'];
                    }
                }
                //on recupère la table correspondant à la rubrique que l'on aimerai partager 
                $partagee = new Partagee($tab_partage[$i]);  
                //on ajoute à la base de données
                $partageeMan->add($partagee);
            }
            //on recupère les éléments ajoutés
            $recup_part = $partageeMan->get($this->_id_rubrique);
            if (count($recup_part)==count($tab_partage)) {
                //on liste les résultat
                $t = 0;
                $tab_res = [];
                for ($i=0; $i < count($recup_part); $i++) { 
                    $tab_res[$i] = array(
                        'id_rubrique' => $recup_part[$i]->id_rubrique(),
                        'id_etab' => $recup_part[$i]->id_etab(), 
                        'id_admin' => $recup_part[$i]->id_admin(), 
                        'created_at' => $recup_part[$i]->created_at(),
                        'deleted_at' => $recup_part[$i]->deleted_at(), 
                    );
                }
                //return 'Les données ont été partagées avec succès avec '.count($recup_part).' institutions. Itération'.$t;
                return $tab_res;
            } else {
                return 'Erreur de partage';
            }
        }
        else return 'Error1 : not choice occured';
/*         //on recupère la table correspondant à la rubrique que l'on aimerai partager        
        $rubMan = new RubriquesManager($this->_db);
        $rub = $rubMan->get($this->_id_rubrique);
        //on definit le paramètre de partage à 1
        $rub->setPartage_rubrique(1);
        //on update la base de données
        $rubMan->update($rub);
        //on recupère la rubrique modifiée pour verifier si la modification a été faite
        $rub2 = $rubMan->get($this->_id_rubrique);

        $donnee = array(
            'id_rubrique' => $rub->id_rubrique(),
            'nom_rubrique' => $rub->nom_rubrique(),
            'id_admin' => $rub->id_admin(), 
            'id_etab' => $rub->id_etab(), 
            'visible_rubrique' => (int)$rub->visible_rubrique(),
            'partage_rubrique' => (int)$rub->partage_rubrique(),
        );
        $donnee2 = array(
            'id_rubrique' => $rub2->id_rubrique(),
            'nom_rubrique' => $rub2->nom_rubrique(),
            'id_admin' => $rub2->id_admin(), 
            'id_etab' => $rub2->id_etab(), 
            'visible_rubrique' => (int)$rub2->visible_rubrique(),
            'partage_rubrique' => (int)$rub2->partage_rubrique(),
        );
        if ($donnee['partage_rubrique']===$donnee['partage_rubrique']) {
            return $donnee2;
        }
        else return 'erreur de partage'; */
    }
    public function share_rub_all_remove(){
        //on recupère la table correspondant à la rubrique que l'on aimerai partager        
        $rubMan = new RubriquesManager($this->_db);
        $rub = $rubMan->get($this->_id_rubrique);
        //on teste si le partage a été déjà fait
        if ($rub->partage_rubrique()==1) {
            //on definit le paramètre de partage à 0
            $rub->setPartage_rubrique(0);
            //on update la base de données
            $rubMan->update($rub);
            //on recupère la rubrique modifiée pour verifier si la modification a été faite
            $rub2 = $rubMan->get($this->_id_rubrique);
            $donnee = array(
                'id_rubrique' => $rub->id_rubrique(),
                'nom_rubrique' => $rub->nom_rubrique(),
                'id_admin' => $rub->id_admin(), 
                'id_etab' => $rub->id_etab(), 
                'visible_rubrique' => (int)$rub->visible_rubrique(),
                'partage_rubrique' => (int)$rub->partage_rubrique(),
            );
            $donnee2 = array(
                'id_rubrique' => $rub2->id_rubrique(),
                'nom_rubrique' => $rub2->nom_rubrique(),
                'id_admin' => $rub2->id_admin(), 
                'id_etab' => $rub2->id_etab(), 
                'visible_rubrique' => (int)$rub2->visible_rubrique(),
                'partage_rubrique' => (int)$rub2->partage_rubrique(),
            );
            if ($donnee['partage_rubrique']===$donnee['partage_rubrique']) {
                return $donnee2;
            }
            else return 'erreur de partage';
        }
        else{
            
            $donnee = 'already share';
            return $donnee;
        }
    }
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}
?>
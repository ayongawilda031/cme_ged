<?php
session_start();
require '../../../setting.php';
if (isset($_GET['token']) AND $_GET['token']=='rhamses'){
    $adminMan1 = new AdministrationsManager($db);
    $adminMan2 = new EtablissementsManager($db);

    $admin1 = $adminMan1->getList();
    $admin2 = $adminMan2->getList();
    $tab=[];
    $i=0;

    //var_dump($admin1, $admin2);
    if (isset($admin1['reponse'], $admin2['reponse']) AND ($admin1['reponse']=='error get list' OR $admin2['reponse']=='error get list')) {
        $tab = array('response' => 'Error list');
    }
    else{
        foreach ($admin1 as $row) {
            $tab[$i] = array(
                'id_admin' => $row->id_admin(), 
                'nom_admin' => $row->nom_admin(), 
                'sub_admin' => $row->sub_admin(), 
            );
            $i++;
        }
        foreach ($admin2 as $r) {
            $tab[$i] = array(
                'id_etab' => $r->id_etab(), 
                'nom_etab' => $r->nom_etab(), 
                'sub_etab' => $r->sub_etab(), 
            );
            $i++;
        }

        
        $tab = array('response' => $tab);

        //var_dump($tab);
        echo json_encode($tab);
    } 
}
?>
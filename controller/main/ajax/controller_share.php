<?php
    include_once '../../../setting.php';
    if (isset($_POST['share'],$_POST['id_rubrique']) AND $_POST['share']=='all') {
        $id_rubrique = (int)(trim(htmlspecialchars($_POST['id_rubrique'])));
        //include_once '../model/Rubriques.class.php';
        include_once '../../../model/RubriquesManager.class.php';
        include_once '../controller_share.class.php';
        $share = new controller_share($id_rubrique, $db);
        $rub = $share->share_rub_all();
        $resp = array('response' => $rub, );
        echo json_encode($resp);
    }
    else if (isset($_POST['share'],$_POST['id_rubrique']) AND $_POST['share']=='all_remove') {
        $id_rubrique = (int)(trim(htmlspecialchars($_POST['id_rubrique'])));
        //include_once '../model/Rubriques.class.php';
        include_once '../../../model/RubriquesManager.class.php';
        include_once '../controller_share.class.php';
        $share = new controller_share($id_rubrique, $db);
        $rub = $share->share_rub_all_remove();
        $resp = array(
            'response' => $rub,
        );
        echo json_encode($resp);
    }
    elseif (isset($_POST['share_any'], $_POST['id_rubrique'], $_POST['id_inst'])) {
        $id_rubrique = (int)(trim(htmlspecialchars($_POST['id_rubrique'])));
        $id_inst = $_POST['id_inst'];
        /* $resp = array(
            'response' => $_POST['share_any'],
        ); */
        if (count($_POST['share_any'])>0) {
            $tab_admin=[];
            $tab_etab=[];
            //on teste si le partage est fait pour toutes les administrations
            if (count($_POST['share_any'])==5) {
                //include_once '../model/Rubriques.class.php';
                include_once '../../../model/RubriquesManager.class.php';
                include_once '../controller_share.class.php';
                $share = new controller_share($id_rubrique, $db);
                $rub = $share->share_rub_all();
                $resp = array('response' => $rub, );
                echo json_encode($resp);
            }
            //on teste si le partage est fait à quelques administrations
            else{
                //on formate les données reçu des clients pour différencier les id_amin des id_etab
                for ($i=0; $i < count($_POST['share_any']); $i++) { 
                    $ik=$_POST['share_any'][$i]['idName'];
                    if ($ik=='id_admin') {
                        $tab_admin[$i][$ik] = $_POST['share_any'][$i]['idValue'];
                    }
                    else if ($ik=='id_etab') {
                        $tab_etab[$i][$ik] = $_POST['share_any'][$i]['idValue'];
                    }
                }
                $tab_rep = array_merge($tab_admin, $tab_etab);

                //on effectue le partage
                include_once '../../../model/RubriquesManager.class.php';
                include_once '../controller_share.class.php';
                $share = new controller_share($id_rubrique, $db);
                $rub = $share->share_rub_any($tab_rep, $id_inst);
                $resp = array('response' => $rub, );
                //echo json_encode($rub);/*  */

                echo json_encode($resp);
            }
        }
        else{
            $resp = array('response' => 'error', );
            echo json_encode($resp);
        }
    }
    else{
        $resp = array('response' => 'error', );
        echo json_encode($resp);
    }
?>
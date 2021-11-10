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
    else{
        $resp = array('response' => 'error', );
        echo json_encode($resp);
    }
?>
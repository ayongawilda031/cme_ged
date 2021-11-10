$(document).ready(function() {
    $('.bbOp1').hover(function() {
        var nom = $(this).children('img').attr('alt')
        if (!nom) {
            nom = $(this).children('span').text()            
        }
        $('.bbBottomTitle h2').css('color','#336699').text(traduire(nom))
        //alert('ok');
    },function() {
        $('.bbBottomTitle h2').css('color', '#858e97').text('Cliquer sur le logo de l\'établissement')
        //alert('okok')
    });
    //gestion des upload
    //$('.file-upload').file_upload();
});
function traduire(mot){
    var motInit = '';
    if (mot=='epm') {
        motInit = 'Ecole Polytechnique de Masuku';
    }
    else if (mot=='insab') {
        motInit = 'Institut National Supérieur d\'Agronomie et de Biotechnologie';
    }
    else if (mot=='fac') {
        motInit = 'Faculté des Sciences';
    }
    else if (mot=='ed') {
        motInit = 'Ecole Doctorale';
    }
    else {
        motInit = mot;
    }
    return motInit;
}
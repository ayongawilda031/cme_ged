$(document).ready(function() {
    var response = $('#response');
    var send = $('.glyphicon-send');
    var contenu_sms =$('input#send_input');
    var id_personne = $('input.id_personne').val();

    $('#tchat').hover(function() {
        //on charge les messages
        response.load('view/main/message/message.php');
        //on marque le message comme vue
        $.post('controller/main/ajax/controller_addVue.php', {id_personne: id_personne}, function(data, textStatus, xhr) {
            //$('.response_div:nth-child(2n) .response_text').css('background', '#bccdd5');
        });
        //console.log($(this).scrollTop());
    }, function() {
        response.html('<div class="text-center">chargement...</div>');
    });
    send.click(function() {
        //console.log(id_personne+"  "+$.trim(contenu_sms.val()));
        $.post('controller/main/ajax/controller_addMessage.php', {id_personne: id_personne,contenu_message: $.trim(contenu_sms.val())}, function(data, textStatus, xhr) {
            //console.log(data);
            contenu_sms.val("");
            response.load('view/main/message/message.php');
            //console.log($('#tchat').scrollTop());
        },'json');
    });
    not_sms();
    //on execute la fonction précédente toute les 1s
    function not_sms() {
        //compte à rebourd
        setInterval(function(){
            var id_personne = $('input.id_personne').val();
            $.post('controller/main/ajax/controller_not_sms.php', {id_personne: id_personne}, function(data, textStatus, xhr) {
                if (data<=1) {
                    $('#not_sms').text(" reçu ("+data+")");

                }
                else {
                    $('#not_sms').text("s reçus ("+data+")");

                }
            },'json');
        }, 1000);
        
        //setInterval(not_sms(),1000);
    }
});
$(document).ready(function() {
    //script de fermeture du sms d'erreur
    $('#close_sms').click(function() {
      $('#div_sms').fadeOut();
    });
    //script de chargement du fichier excel
    $('.label-file').click(function(){
        //$(this).hide();
      
    });
    /*$('.import').on('click', '.selector', function(event) {
        event.preventDefault();
        
    });*/
    
    /*$('#submit_connect').click(function(){

      //alert($('#file').val());
      $('.progress-bar').css('width', '100%');
      $.ajax({
        url:"controller/importExcel.php",
        method:"POST",
        data:form_search,
        dataType:"JSON",
        success:function(response, statut){
          //alert('ok');
          if (response.error) {
            
            $('#list_search').html(response.error);
            $('input:not(":button, :submit, :hidden")').val("");
            $('#close_search').click(function(){
              $('#list_search').html('<li class="list-group-item" id="list_search"></li>');
            });
          }
        }
      });
      return false;
    });*/
    // script de soumission du formulaire d'ajout des rubrique
    /*$('#submit_rubrique').on('click', function() {
      event.preventDefault();
      alert('ok is running');
      return false;
    });*/
    //lorsqu'on ferme le message d'erreur du nom de la rubrique
    $('#close_alert_no_ru').click(function(event) {
      $('#alert_no_ru').hide();
    })
    //script d'ajout de Rubrique
    $('#submit_rubrique').click(function() {
      /* Act on the event */
      //alert('ok is running');
      /*var id_admin='';
      var id_etab='';*/
      var onglet_check = $('#onglet_check').val();
      var groupe_check = $('#groupe_check').val();
      /*var name_groupe_check = $('#groupe_rubrique_check').attr('name');*/
      var id_groupe_check = $('#groupe_rubrique_check').val();

      var nom_rub = $('#nom_rubrique').val();
      var description_rub = $('#description_ru').val();
      $.post('controller/main/controller_rub.php', {nom_rubrique: nom_rub, description_ru:description_rub, id:id_groupe_check, groupe:groupe_check, onglet:onglet_check}, function(data, textStatus, xhr) {
        
        if (data=='caractere existant') {
          $('#alert_no_ru').show();
          $('#sms_alert_no_ru').text('Erreur : vous avez entré des caractères alphanumériques non authorisés !');
          $('#alert_no_ru').removeClass('text-success').addClass('text-danger').fadeIn();
          //console.log(data);
        }
        else{
          $('#alert_no_ru').hide();
          //console.log(data);
          if (data==='Error') {
            $('#sms_alert_no_ru').text('Une erreur est survenue');
            $('#alert_no_ru').removeClass('text-danger').addClass('text-success').fadeIn(function() {
              $('#nom_rubrique').val('');
              $('#description_ru').val('Entrer une brève description... ');
            });
          }
          if (data==='exist') {
            $('#sms_alert_no_ru').text('Erreur : rubrique déjà existante');
            $('#alert_no_ru').removeClass('text-danger').addClass('text-warning').fadeIn(function() {
              $('#nom_rubrique').val('');
              $('#description_ru').val('Entrer une brève description... ');
            });
          }
          else if (data==='Success') {
            $('#sms_alert_no_ru').text('La rubrique a été ajoutée avec succès');
            $('#alert_no_ru').removeClass('text-danger').removeClass('text-warning').addClass('text-success').fadeIn(function() {
              $('#nom_rubrique').val('');
              $('#description_ru').val('Entrer une brève description... ');
            });
          }

        }
      },"json");      
      return false;
    });
});
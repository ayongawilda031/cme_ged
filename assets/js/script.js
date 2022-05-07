$(document).ready(function(){
  var vvvv = $('#vvvv').val();
  //script de la page d'accueil
  $('#goToConnect, #navLinkConnect, #span_gly2').click(function() {
    $('#footer').show().css({
      'opacity':'1',
      'transition':'0.5s'
    });
    $('#main1, #main3').css('opacity', '0').hide(0, function() {
      $('#main2').css('opacity', '0').show(0, function() {
        $(this).css({
          'opacity': '1','transition':'0.8s'});
      });
    });
  });
  $('#navLinkHome, #goToHome').click(function() {
    $('#footer').show().css({
      'opacity':'1',
      'transition':'0.5s'
    });
    $('#main2, #main3').css('opacity', '0').hide(0, function() {
      $('#main1').css('opacity', '0').show(0, function() {
        $(this).css({
          'opacity': '1','transition':'0.5s'});
      });
    });
  });
  $('#navLinkHelp').click(function() {
    $('#main2, #main1, #footer').css('opacity', '0').hide(0, function() {
      $('#main3').css('opacity', '0').show(0, function() {
        $(this).css({
          'opacity': '1','transition':'0.5s'});
      });
    });
  });
  //script de la page des services
  /*$('.main_inside').hover(function() {
    $('.main_row').css({
      'left': '0px',
      'transition': '1s'
    });
  }, function() {
    $('.main_row').css({
      'left': '-100%',
      'transition': '1s'
    });
  });*/
  //script du menu lorsque quelqu'un est connecte
  $('.pagi_right span, .retour_menu, #navLinkService').click(function() {
    //on vide le champ de checherche
    $('#recherche').val('');
    $('.glyphicon-hand-left, .icc').removeClass('zoomInDown');
    $('.main_inside').css('background-color', 'rgba(255,255,255,0.95)');
    $('.main_row3, .main_row4, .main_row5, .main_row6, .main_row7').hide();
    $('.pagi_right span, .retour_menu').fadeOut();
    $('.pagi_left span').fadeIn();
    $('.main_row2').fadeOut(function(){
       $('.main_row1').css({
        'left': '0',
        'transition':'5s'
      }).fadeIn(); 
    }).removeClass('main_change1').addClass('main_change2, animated, bounceOutRight');
  });
  $('.pagi_left span').click(function() {
    $(this).fadeOut();
    $('.main_row1').css({
      'letf': '-400%',
      'transition':'5s'
    }).fadeOut(function(){
      $('.main_inside').css({
        'color':'#000'

      });
      $('.pagi_right span').fadeIn();
      $('.main_row2').fadeIn().removeClass('main_change2').addClass('main_change1');
    });
  });

  //script d'animation pour les icones
  $('.icon_span').hover(function() {
    $('.icon_span').removeClass('swing');
    /* $(this).removeClass('bounce');
    $(this).addClass('swing'); */
  }, function() {
    /* $(this).removeClass('swing');
    $(this).addClass('bounce'); */
  });
  $('#span4').hover(function() {
    $(this).removeClass('glyphicon-folder-close').addClass('glyphicon-folder-open');
  }, function() {
    $(this).removeClass('glyphicon-folder-open').addClass('glyphicon-folder-close');
  });
  //interface d'ajout d'un nouvel employé
  var fonction = $('#fonction_emp').val();
  $('#navLinkAdd').click(function() {
    $('.main_row, .pagi_right span, .pagi_left span').hide();
    $('.main_inside').css('opacity', '0.1');
    $('.main_row7').fadeIn(function() {
      $('.main_inside').css('opacity', '1');
      $('.retour_menu').fadeIn(3000);
    });
    //on charge le fichier qui contient le tableau et le formulaire des employers
    $('#check_emp').load('view/main/employer/employer.php?section='+vvvv+'',{
    fonction_personne: fonction} ,
      function(){
        /*script pour cacher ou afficher le personnel*/
        $('#btn_yes').click(function(event) {
          $('#aj_emp').fadeIn(function() {
            $('.hide_pan, #aj_poste').fadeOut();
            $('.form-control').keyup(function(event) {
              $(this).removeClass('has_error').next('.password_erreur, .other_erreur').text('');
            });
            $('#submit_addEmp').click(function() {
              var nom_emp = $('#nom_personne').val();
              var prenom_emp = $('#prenom_personne').val();
              var id_dirig = $('#fonction_personne').val();
              var num_emp = $('#tel_personne').val();
              var pseudo_emp = $('#pseudo_personne').val();
              var pass_emp = $('#password_personne').val();
              var passRepeat_emp = $('#password_repeat').val();
              if (nom_emp!='' && prenom_emp!='' && id_dirig!='Selectionner une fonction' && num_emp!='' && num_emp>0 && pseudo_emp!='' && pass_emp!='' && passRepeat_emp!='') {
                $('.form-control').removeClass('has_error').next('.password_erreur, .other_erreur').text('');
                if (pass_emp===passRepeat_emp){
                  $('.password_erreur').text('');
                  $('#password_personne,#password_repeat').removeClass('has_error');
                  //alert(nom_emp+' '+prenom_emp+' '+fonction_emp+' '+num_emp+' '+mail_emp+' '+pseudo_emp+' '+pass_emp+' '+passRepeat_emp);
                  $.post('controller/main/ajax/controller_addEmp.php', {nom_personne: nom_emp,prenom_personne: prenom_emp,id_dirig: id_dirig,tel_personne: num_emp,pseudo_personne: pseudo_emp,password_personne: passRepeat_emp}, function(data, textStatus, xhr) {
                    if (data==='Le mot de passe doit contenir au moins 8 caracteres'){
                      $('.password_erreur').text('Les mots de passe doivent contenir au moins 8 caractères');
                      $('#password_personne,#password_repeat').addClass('has_error');
                    }
                    else {
                      $('.password_erreur').text('');
                      $('#password_personne,#password_repeat').removeClass('has_error');
                      if (data==='Le nom doit contenir au moins 4 caracteres'){
                        $('#nom_personne').next('.other_erreur').text('Le nom doit contenir au moins 4 caractères');
                        $('#nom_personne').addClass('has_error');
                      }
                      else{
                        $('#nom_personne').next('.other_erreur').text('');
                        $('#nom_personne').removeClass('has_error');
                        if (data==='Les caracteres alphanumeriques sont exclus dans le nom'){
                          $('#nom_personne').next('.other_erreur').text('Les caractères alphanumériques sont exclus dans le nom');
                          $('#nom_personne').addClass('has_error');
                        }
                        else {
                          $('#nom_personne').next('.other_erreur').text('');
                          $('#nom_personne').removeClass('has_error');
                          if (data==='Le prenom doit contenir au moins 4 caracteres'){
                            $('#prenom_personne').next('.other_erreur').text('Le prenom doit contenir au moins 4 caractères');
                            $('#prenom_personne').addClass('has_error');
                          }
                          else{
                            $('#prenom_personne').next('.other_erreur').text('');
                            $('#prenom_personne').removeClass('has_error');
                            if (data==='Les caracteres alphanumeriques sont exclus dans le prenom'){
                              $('#prenom_personne').next('.other_erreur').text('Les caracteres alphanumériques sont exclus dans le prénom');
                              $('#prenom_personne').addClass('has_error');
                            }
                            else{
                              $('#prenom_personne').next('.other_erreur').text('');
                              $('#prenom_personne').removeClass('has_error');
                              if (data==='Les caracteres alphanumeriques sont exclus dans le pseudo'){
                                $('#pseudo_personne').next('.other_erreur').text('Les caractères alphanumériques sont exclus dans le pseudo');
                                $('#pseudo_personne').addClass('has_error');
                              }
                              else{
                                $('#pseudo_personne').next('.other_erreur').text('');
                                $('#pseudo_personne').removeClass('has_error');
                                if (data==='le numero doit contenir au moins 8 caracteres'){
                                  $('#tel_personne').next('.other_erreur').text('Le numero de téléphone doit contenir au moins 8 caractères');
                                  $('#tel_personne').addClass('has_error');
                                }
                                else{
                                  $('#tel_personne').next('.other_erreur').text('');
                                  $('#tel_personne').removeClass('has_error');
                                  //console.log(data);
                                  if (data==='Ce pseudo existe deja'){
                                    $('#pseudo_personne').next('.other_erreur').text('Ce pseudo est déjà utilisé!');
                                    $('#pseudo_personne').addClass('has_error');
                                  }
                                  else{
                                    $('#pseudo_personne').next('.other_erreur').text('');
                                    $('#pseudo_personne').removeClass('has_error');
                                    if (data==='La personne a ete ajoute avec succes') {
                                      $('#addSmsEmp').fadeIn().text("L'employé a été ajouté avec succès").fadeOut(6000);
                                      $('.glyphicon-hand-left, .icc').removeClass('zoomInDown');
                                      $('.main_inside').css('background-color', 'rgba(255,255,255,0.7)');
                                      $('.main_row3, .main_row4, .main_row5, .main_row6, .main_row7').hide();
                                      $('.pagi_right span, .retour_menu').fadeOut();
                                      $('.pagi_left span').fadeIn();
                                      $('.main_row2').fadeOut(function(){
                                         $('.main_row1').css({
                                          'left': '0',
                                          'transition':'5s'
                                        }).fadeIn(); 
                                      }).removeClass('main_change1').addClass('main_change2, animated, bounceOutRight');
                                    }
                                    else {
                                      alert('une erreur est survenue');
                                    }

                                  }
                                }
                              }
                            }

                          }
                        }
                      }
                    }
                  },'json');
                }
                else{
                  $('.password_erreur').text('Les mots de passe doivent être identiques');
                    $('#password_personne,#password_repeat').addClass('has_error');
                }
              }
              else {
                  if (nom_emp==='') {
                    $('#nom_personne').next('.other_erreur').text('veillez renseigner obligatoirement ce champ');
                    $('#nom_personne').addClass('has_error');
                  }
                  else{
                    $('#nom_personne').next('.other_erreur').text('');
                    $('#nom_personne').removeClass('has_error');
                  }
                  if (prenom_emp==='') {
                    $('#prenom_personne').next('.other_erreur').text('veillez renseigner obligatoirement ce champ');
                    $('#prenom_personne').addClass('has_error');
                  }
                  else{
                    $('#prenom_personne').next('.other_erreur').text('');
                    $('#prenom_personne').removeClass('has_error');
                  }
                  if (fonction_emp==='Selectionner une fonction') {
                    $('#fonction_personne').next('.other_erreur').text('veillez renseigner obligatoirement ce champ');
                    $('#fonction_personne').addClass('has_error');
                  }
                  else{
                    $('#fonction_personne').next('.other_erreur').text('');
                    $('#fonction_personne').removeClass('has_error');
                  }
                  if (num_emp==='' || num_emp<0 || Number.isInteger(num_emp)===false) {
                    $('#tel_personne').next('.other_erreur').text('veillez entrer un numero de telephone valide');
                    $('#tel_personne').addClass('has_error');
                  }
                  else{
                    $('#tel_personne').next('.other_erreur').text('');
                    $('#tel_personne').removeClass('has_error');
                  }
                  if (pseudo_emp==='') {
                    $('#pseudo_personne').next('.other_erreur').text('veillez renseigner obligatoirement ce champ');
                    $('#pseudo_personne').addClass('has_error');
                  }
                  else{
                    $('#pseudo_personne').next('.other_erreur').text('');
                    $('#pseudo_personne').removeClass('has_error');
                  }
                  if (pass_emp==='') {
                    $('#password_personne').next('.password_erreur').text('veillez renseigner obligatoirement ce champ');
                    $('#password_personne').addClass('has_error');
                  }
                  else{
                    //$('#password_personne').next('.password_erreur').text('');
                      if (pass_emp===passRepeat_emp){
                        $('.password_erreur').text('');
                        $('#password_personne,#password_repeat').removeClass('has_error');
                        //alert(nom_emp+' '+prenom_emp+' '+fonction_emp+' '+num_emp+' '+mail_emp+' '+pseudo_emp+' '+pass_emp+' '+passRepeat_emp);
                      }
                      else{
                        $('.password_erreur').text('Les mots de passe doivent être identiques');
                        $('#password_personne,#password_repeat').addClass('has_error');
                      }
                  }
                  if (passRepeat_emp==='') {
                    $('#password_repeat').next('.password_erreur').text('veillez renseigner obligatoirement ce champ');
                    $('#password_repeat').addClass('has_error');
                  }
                  else{
                    //$('#password_repeat').next('.password_erreur').text('');
                    if (pass_emp===passRepeat_emp){
                      $('.password_erreur').text('');
                      $('#password_personne,#password_repeat').removeClass('has_error');
                      //alert(nom_emp+' '+prenom_emp+' '+fonction_emp+' '+num_emp+' '+mail_emp+' '+pseudo_emp+' '+pass_emp+' '+passRepeat_emp);
                    }
                    else{
                      $('.password_erreur').text('Les mots de passe doivent être identiques');
                      $('#password_personne,#password_repeat').addClass('has_error');
                    }
                  }
                  //$('.password_erreur, .other_erreur').text('veillez renseigner obligatoirement ce champ');
                }
              return false;
            });
          });
        });
        $('#btn_no').click(function(event) {
          $('#aj_emp, #aj_poste').fadeOut(function() {
            $('.hide_pan').fadeIn();
          });
        });
        //script permettant d'ajouter un poste
        $('#btn_poste_yes').on('click', function(){
          $('#aj_poste').css('display','block');
          $('#aj_emp, .hide_pan').fadeOut();
          //lorsqu'on clique sur l'ajout du poste
          $('#submit_addPost').on('click', function(event){
            var fonction_poste = $('#fonction_poste').val().trim();
            var droit_poste = $('#droit_poste').val().trim();
            var structure = $('#structure').val().trim();
            var grade_poste = $('#grade_poste').val().trim();
            var errorMsg = $(this).parent('.col-sm-12').parent('.form-group').parent('#connect_divGes1').children('#div_posst').children('.col-sm-12').children('.other_erreur');

            if (fonction_poste!='' && droit_poste!='' && grade_poste!='' && structure!='' && fonction_poste.length>1) {
              errorMsg.html('');
              //alert(fonction_poste+' '+droit_poste+' '+structure);
              $('#fonction_poste').removeClass('has_error');
              $.post("controller/main/ajax/controller_addPost.php",
                {fonction_poste : fonction_poste, droit_poste : droit_poste, structure : structure, grade_poste : grade_poste},
                function (data, textStatus, jqXHR) {
                  if (data.msg==='Le poste a ete ajoute avec succes') {
                    $('#addSmsEmp').fadeIn().text(data.msg).fadeOut(6000);
                    $('.glyphicon-hand-left, .icc').removeClass('zoomInDown');
                    $('.main_inside').css('background-color', 'rgba(255,255,255,0.7)');
                    $('.main_row3, .main_row4, .main_row5, .main_row6, .main_row7').hide();
                    $('.pagi_right span, .retour_menu').fadeOut();
                    $('.pagi_left span').fadeIn();
                    $('.main_row2').fadeOut(function(){
                       $('.main_row1').css({
                        'left': '0',
                        'transition':'5s'
                      }).fadeIn(); 
                    }).removeClass('main_change1').addClass('main_change2, animated, bounceOutRight');
                  }
                  else{
                    $('#fonction_poste').addClass('has_error');
                    errorMsg.html(data.msg);
                  }
                },
                "json"
              );
            }
            else{
              errorMsg.text('Veuillez entrer un poste valide');
              $('#fonction_poste').addClass('has_error');
            }
            event.preventDefault();
          });
        });
        
        //script permettant de désactiver un utilisateur
        $('.rdStatut').on('click', function () {
          $(this).addClass('rdStatut_active');
          var rdId_personne=$(this).parent('.rdCheckStatut').children('.rdId_personne').val();
          var rdCensure=$(this).val();
          //alert(rdId_personne);
          $('.main_row7').prepend('<div class="loading_page"><div class="text-danger">Votre requête est en cours de chargement....</div></div>');
          $.post("controller/main/ajax/controllerCensure.php", {id_personne:rdId_personne, censure:rdCensure},
            function (data, textStatus, jqXHR) {
              if (data.response=="success") {
                var sms_censure='';
                if (data.censure==1) {
                  sms_censure='Votre employer a été censuré avec succès!';
                  $('.rdStatut_active').val(data.censure);
                  $('.rdStatut').removeClass('rdStatut_active');

                }
                else if(data.censure==0){
                  sms_censure='Votre employer a été débloqué avec succès!';
                  $('.rdStatut_active').val(data.censure);
                  $('.rdStatut').removeClass('rdStatut_active');

                }
                $('.loading_page').html('<div class="text-success">'+sms_censure+'<button class="btn btn-success back_emploi">Retour</button></div>');
                $('.back_emploi').on('click', function(event){
                  $('.loading_page').hide();
                });
                
              } else {
                $('.loading_page').html('<div class="text-warning">Une erreur est survenue<button class="btn btn-warning back_emploi">Retour</button></div>');
                $('.back_emploi').on('click', function(event){
                  $('.loading_page').hide();
                });
              }
            },
            "json"
          );
        });
    }); 
  });
  //interface d'exploration
  $('#span2, #span2_1').click(function(event) {
    //$('#span3_4').remove();
    $('.main_row, .pagi_right span, .pagi_left span').hide();
    $('.main_inside').css('opacity', '0.1');
    $('.main_row6').fadeIn(function() {
      $('.main_inside').css('opacity', '1');
      $('.retour_menu').fadeIn(3000);
    });
    //on charge la liste des rubriques
    $('#explore_rub').load('view/main/rubrique/rubrique.php?section='+vvvv+'', function(){
      //algo pour gerer la visibilité d'une rubrique
      $(".detail_action_allV").on('click', function(){
        $(this).addClass('detail_action_allV_active');
        var rbId_rubrique = $(this).parent('.col-xs-3').parent('.detail_action_all').parent('.list-group').parent('.detail_rub').children('.rbId').val();
        var rbVisible = $(this).val();
        var rbIduser = $(this).parent('.col-xs-3').children('.rbIduser').val();
        //alert(rbId_rubrique+' '+rbVisible+' '+rbIduser);
        //on initialise l'interface de notification
        $('.main_row6').prepend('<div class="loading_page"><div class="text-danger">Votre requête est en cours de chargement....</div></div>');
        //ensuite on lance notre requête asynchrone
        $.post("controller/main/ajax/controllerVisibleRb.php", {id_personne:rbIduser, id_rubrique:rbId_rubrique, visible_rubrique:rbVisible},
          function (data, textStatus, jqXHR) {
            if (data.response=="success") {
              var sms_visible_rubrique='';
              if (data.visible_rubrique==0) {
                sms_visible_rubrique='Votre rubrique a été masquée avec succès!';
                $('.detail_action_allV_active').val(data.visible_rubrique);
                //$('.detail_action_allV_active').parent('.col-xs-3').parent('.detail_action_all').parent('.list-group').parent('.detail_rub')
                $('.detail_action_allV').removeClass('detail_action_allV_active');

              }
              else if(data.visible_rubrique==1){
                sms_visible_rubrique='Votre rubrique a été rendue visible avec succès!';
                $('.detail_action_allV_active').val(data.visible_rubrique);
                //$('.detail_action_allV_active').parent('.col-xs-3').parent('.detail_action_all').parent('.list-group').parent('.detail_rub')
                $('.detail_action_allV').removeClass('detail_action_allV_active');

              }
              $('.loading_page').html('<div class="text-success">'+sms_visible_rubrique+'<button class="btn btn-success back_emploi">Retour</button></div>');
              $('.back_emploi').on('click', function(event){
                $('.loading_page').hide();
              });
              
            } else {
              $('.loading_page').html('<div class="text-warning">Une erreur est survenue : '+data.visible+'<button class="btn btn-warning back_emploi">Retour</button></div>');
              $('.back_emploi').on('click', function(event){
                $('.loading_page').hide();
              });
            }
          },
          "json"
        );

      });
      //algo pour le partage de la rubrique
      partage_avance();
      
      //algorithme de recheche de rubrique
      $('#recherche').addClass('recherche_rub').removeClass('recherche_doss').removeClass('recherche_doc');
      $('.recherche_rub').keyup(function() {
        var recherche =$.trim($(this).val());
        
        var vvvv = $('#vvvv').val();
        if (recherche.length>0) {
          $.get('controller/main/ajax/controller_search.php',{mot_clef: recherche, section: vvvv}, function(data) {
            if (data==='Aucun resultat') {
              $('.result_search').hide();
              $('#resultat').html(data+' trouvé pour : <span class="text-danger">'+recherche+'<span>');
            }
            else{
              $('.result_search').hide();
              var nbr_result = data.length;
              if(nbr_result>0){
                if (nbr_result>1) {
                  $('#resultat').html(nbr_result+' résultats ont été trouvés');
                }
                else {
                  $('#resultat').html(nbr_result+' résultat a été trouvé');
                }
                //on actualise la liste des rubriques
                  for (var i = 0; i < nbr_result; i++) {
                    $('.rub_name').each(function(index, el) {
                      var valeur = $(this).text();
                      if (valeur===data[i]) {
                        //console.log(data);
                        //console.log(valeur);
                        $(this).parent('.result_search').show();
                      }
                    });
                  }


              }

            }
          }, 'json');
        }
        else{
          $('#resultat').html('');
          $('.result_search').show();
        }
      });

      //animation icone ouverture de rubrique
      $('.open_rub').hover(function() {
          $(this).removeClass('glyphicon-folder-close').addClass('glyphicon-folder-open');
        }, function() {
          $(this).removeClass('glyphicon-folder-open').addClass('glyphicon-folder-close');
      });
      //animation icone fermeture de rubrique
      $('.down_rub').hover(function() {
          $(this).removeClass('glyphicon-download-alt').addClass('glyphicon-download');
        }, function() {
          $(this).removeClass('glyphicon-download').addClass('glyphicon-download-alt');
      });
      $('.plus_rub').click(function() {
        $(this).hide()
               .parent('.li_column')
               .next('.detail_rub').fadeIn();
        $(this).next('.minus_rub').show();
        $('.minus_rub').click(function() {
          $(this).hide()
                 .parent('.li_column')
                 .next('.detail_rub')
                 .fadeOut();
          $(this).parent('.li_column').children('.plus_rub').show();  
        });
      });
      //on ouvre une rubrique
      $('.open_rub').click(function() {
        //on vide le champ de checherche
        $('#recherche').val('');
        var rub_name=$(this).parent('.li_column').children('.rub_name').text();
        var id_rub=$(this).parent('.li_column').next('.detail_rub').children('input').val();
        //alert(id_rub);
        $('.explo_rub_li').css('opacity', '0.1');
        $('.explo_rub_li').hide();
        $('.explo_rub_liT').html('<span class="close_rub_content">Liste de rubriques </span><span class="glyphicon glyphicon-triangle-left close_rub_content"></span> '+rub_name+' (liste des dossiers)');
        $('.close_rub_content').click(function() {
          //on cache les résultats de la recherche de dossier
          //on affiche la liste de rubrique
          $('#resultat').html('');
          $('.result_search').show();/**/
          $('#recherche').addClass('recherche_rub').removeClass('recherche_doss').removeClass('recherche_doc');
          //on vide le champ de checherche
          $('#recherche').val('');
          $('#resultat1').hide();
          $('#dossierList').hide();
          $('.explo_rub_li').css('opacity', '0.5');
          $('.explo_rub_liT').html('Liste de rubriques');
          $('.explo_rub_li').fadeIn(function() {
            $(this).css('opacity', '1');
          });
        });
        $('#dossierList').load('view/main/rubrique/dossierList.php',{id_rubrique: id_rub} ,
          function(){
          $(this).show();
          //algorithme de recheche de dossier
          $('#recherche').addClass('recherche_doss').removeClass('recherche_rub').removeClass('recherche_doc');
          $('.recherche_doss').keyup(function() {
            var recherche1 =$.trim($(this).val());
            if (recherche1.length>0) {
              $.get('controller/main/ajax/controller_searchDoss.php',{mot_clef_dossier: recherche1, id_rubrique: id_rub}, function(data_doss) {
                //console.log(data_doss);
                if (data_doss==='Aucun resultat') {
                  $('.result_doss').hide();
                  $('#resultat1').html(data_doss+' trouvé pour : <span class="text-danger">'+recherche1+'<span>');
                }
                else{
                  $('.result_doss').hide();
                  var nbr_result = data_doss.length;
                  if(nbr_result>0){
                    if (nbr_result>1) {
                      $('#resultat1').html(nbr_result+' résultats ont été trouvés');
                    }
                    else {
                      $('#resultat1').html(nbr_result+' résultat a été trouvé');
                    }
                    //on actualise la liste des rubriques
                    for (var i = 0; i < nbr_result; i++) {
                      $('.doss_name').each(function(index, el) {
                        var valeur = $(this).text();
                        if (valeur===data_doss[i]) {
                          //console.log(data);
                          //console.log(valeur);
                          $(this).parent('.result_doss').show();
                        }
                      });
                    }


                  }

                }
              }, 'json');
            }
            else{
              $('#resultat1').html('');
              $('.result_doss').show();
            }
          });
          //animation icone ouverture d'un dossier
          $('.open_doss').hover(function() {
              $(this).removeClass('glyphicon-folder-close').addClass('glyphicon-folder-open');
            }, function() {
              $(this).removeClass('glyphicon-folder-open').addClass('glyphicon-folder-close');
          });
          //animation icone fermeture d'un dossier
          $('.down_doss').hover(function() {
              $(this).removeClass('glyphicon-download-alt').addClass('glyphicon-download');
            }, function() {
              $(this).removeClass('glyphicon-download').addClass('glyphicon-download-alt');
          });
          $('.plus_doss').click(function() {
            $(this).hide()
                   .parent('.li_column')
                   .next('.detail_doss').fadeIn();
            $(this).next('.minus_doss').show();
            $('.minus_doss').click(function() {
              $(this).hide()
                     .parent('.li_column')
                     .next('.detail_doss')
                     .fadeOut();
              $(this).parent('.li_column').children('.plus_doss').show();  
            });
          });
          $('.open_doss').click(function() {
            //on vide le champ de checherche
            $('#recherche').val('');
            $('#resultat1').html('');
            $('.result_doss').show();
            //on affiche la liste de rubrique
            $('#resultat').html('');
            $('.result_search').show();

            var doss_name=$(this).parent('.li_column').children('.doss_name').text();
            var id_doss=$(this).parent('.li_column').next('.detail_doss').children('input').val();
            $('#dossierList').css('opacity', '0.1');
            $('#dossierList').hide();
            $('.explo_rub_liT').html('<span>Liste de rubriques </span><span class="glyphicon glyphicon-triangle-left"></span> <span class="close_doss_content">'+rub_name+'</span> </span><span class="glyphicon glyphicon-triangle-left close_doss_content"></span> '+doss_name+' (liste des documents)');
            $('.close_doss_content').click(function() {
                  
              //on vide le champ de checherche
              $('#recherche').val('');
              $('#resultat1').html('');
              $('.result_doss').show();
              //on affiche la liste de rubrique
              $('#resultat').html('');
              $('.result_search').show();

              $('#recherche').addClass('recherche_doss').removeClass('recherche_rub').removeClass('recherche_doc');
              $('#documentList').hide();
              $('#dossierList').css('opacity', '0.5');
              $('.explo_rub_liT').html('<span class="close_rub_content">Liste de rubriques </span><span class="glyphicon glyphicon-triangle-left close_rub_content"></span> '+rub_name+' (liste des dossiers)');
              $('#dossierList').fadeIn(function() {
                $(this).css('opacity', '1');
                $('.close_rub_content').click(function() {
                  $('#recherche').addClass('recherche_rub').removeClass('recherche_doss').removeClass('recherche_doc');
                  
                  //on vide le champ de checherche
                  $('#recherche').val('');
                  $('#resultat1').html('');
                  $('.result_doss').show();
                  //on affiche la liste de rubrique
                  $('#resultat').html('');
                  $('.result_search').show();
                  //on cache les résultats de la recherche de dossier
                  /*$('#dossierList').hide();
                  //on affiche la liste de rubrique
                  $('#resultat').html('');
                  $('.result_search').show();*/
                  $('#dossierList').hide();
                  $('.explo_rub_li').css('opacity', '0.5');
                  $('.explo_rub_liT').html('Liste de rubriques');
                  $('.explo_rub_li').fadeIn(function() {
                    $(this).css('opacity', '1');
                  });
                });
              });
            });
            $('#documentList').load('view/main/rubrique/documentList.php',{
            id_dossier: id_doss} ,
              function(){
              $(this).show();
              //algorithme de recheche de document
              $('#recherche').addClass('recherche_doc').removeClass('recherche_doss').removeClass('recherche_rub');
              $('.recherche_doc').keyup(function() {
                var recherche2 =$.trim($(this).val());
                if (recherche2.length>0) {
                  $.get('controller/main/ajax/controller_searchDoc.php',{mot_clef_doc: recherche2, id_dossier: id_doss}, function(data_doc) {
                    //console.log(data_doc);
                    if (data_doc==='Aucun resultat') {
                      $('.result_doc').hide();
                      $('#resultat2').html(data_doc+' trouvé pour : <span class="text-danger">'+recherche2+'<span>');
                    }
                    else{
                      $('.result_doc').hide();
                      var nbr_result1 = data_doc.length;
                      if(nbr_result1>0){
                        if (nbr_result1>1) {
                          $('#resultat2').html(nbr_result1+' résultats ont été trouvés');
                        }
                        else {
                          $('#resultat2').html(nbr_result1+' résultat a été trouvé');
                        }
                        //on actualise la liste des rubriques
                        for (var i = 0; i < nbr_result1; i++) {
                          $('.doc_name').each(function(index, el) {
                            var valeur1 = $(this).text();
                            if (valeur1===data_doc[i]) {
                              //console.log(data_doc[i]);
                              //console.log(valeur);
                              $(this).parent('.result_doc').show();
                            }
                          });
                        }


                      }

                    }
                  }, 'json');
                }
                else{
                  $('#resultat2').html('');
                  $('.result_doc').show();
                }
              });

              //animation icone fermeture d'un dossier
              $('.down_doc').hover(function() {
                  $(this).removeClass('glyphicon-download-alt').addClass('glyphicon-download');
                }, function() {
                  $(this).removeClass('glyphicon-download').addClass('glyphicon-download-alt');
              });
              $('.plus_doc').click(function() {
                $(this).hide()
                       .parent('.li_column')
                       .next('.detail_doc').fadeIn();
                $(this).next('.minus_doc').show();
                $('.minus_doc').click(function() {
                  $(this).hide()
                         .parent('.li_column')
                         .next('.detail_doc')
                         .fadeOut();
                  $(this).parent('.li_column').children('.plus_doc').show();  
                });
              });
              //script pour l'ouverture du fichier pdf
              $('.down_pdf').click(function() {
                var viewer = $('#viewpdf');
                var id_doc=$(this).parent('.li_column').next('.detail_doc').children('input').val();
                //alert('pdf'+id_doss);
                $('#smart_pdf').fadeIn();
                $('.close_pdf').click(function() {
                  $('#viewpdf').html('');
                  $('#smart_pdf').fadeOut();
                });
                $.post('controller/main/ajax/controller_downloadAjax.php', {id_document: id_doc, section:vvvv}, function(data, textStatus, xhr) {
                  $('#show_script').load('view/main/rubrique/script_pdf.php',{
                  view: "pdf"} ,
                    function(){
                    //console.log(data);
                    PDFObject.embed(data.dir+'/'+data.section+'/'+data.rubrique+'/'+data.dossier+'/'+data.current_pdf, viewer);
                  });
                },"json");
              });
              
            });
            
            //var Explo=$('.explo_rub_liT').html();
            //alert(id_doss+'-'+doss_name+'-'+Explo);
            /* Act on the event */
          });
        }); 
      });
    });
  });
  //interface d'ajout de nouveau document
  $('#span1, #span1_2').click(function() {
    var vvvv = $('#vvvv').val();
    //on charge l'interface d'ajout de document
    $('#rubrique_div').load('view/main/document/document.php?section='+vvvv+'', function(){
      //script de basculement vers l'interface d'ajout de rubrique
      $('#span3_3, #span3_4').click(function() {
        //$('#span3_4').remove();
        $('.main_row, .pagi_right span, .pagi_left span').hide();
        $('.main_inside').css('opacity', '0.1');
        $('.main_row4').fadeIn(function() {
          $('.main_inside').css('opacity', '1');
          $('.retour_menu').fadeIn(3000);
        });
      });
      //script de basculement vers l'interface d'ajout de dossier
      $('#span4_doss').click(function() {
        var vvvv = $('#vvvv').val();
        //on charge l'interface d'ajout de document
        $('#dossier_div').load('view/main/dossier/dossier.php?section='+vvvv+'', function(){
          //script de basculement vers l'interface d'ajout de rubrique      
          $('#span3_32, #span3_42').click(function() {
            ////$('#span3_4').remove();
            $('.main_row, .pagi_right span, .pagi_left span').hide();
            $('.main_inside').css('opacity', '0.1');
            $('.main_row4').fadeIn(function() {
              $('.main_inside').css('opacity', '1');
              $('.retour_menu').fadeIn(3000);
            });
          });
          //script d'ajout de dossier
          $('#submit_dossier').click(function() {
            var nom_dossier = $('#nom_dossier').val();
            var description_dossier = $('#description_do').val();
            var id_rubrique = $('#rubrique_dossier').val();
            $.post('controller/main/controller_dossier.php', {nom_dossier: nom_dossier, description_do: description_dossier, id_rubrique: id_rubrique}, function(data, textStatus, xhr) {
              
              if (data=='caractere existant') {
                $('#alert_no_doss').show();
                //console.log(data);
              }
              else{
                $('#alert_no_doss').hide();
                //console.log(data);
                if (data==='Error') {
                  $('#sms_alert_no_doss').text('Une erreur est survenue');
                  $('#alert_no_doss').removeClass('text-danger').addClass('text-success').fadeIn(function() {
                    $('#nom_dossier').val('');
                    $('#description_do').val('');
                  });
                }
                else if (data==='vide') {
                  $('#sms_alert_no_doss').text('Erreur : ce dossier existe déjà');
                  $('#alert_no_doss').removeClass('text-danger').addClass('text-warning').fadeIn(function() {
                    $('#nom_dossier').val('');
                    $('#description_do').val('');
                  });
                }
                else if (data==='Success') {
                  $('#sms_alert_no_doss').text('Le dossier a été ajoutée avec succès');
                  $('#alert_no_doss').removeClass('text-danger').removeClass('text-warning').addClass('text-success').fadeIn(function() {
                    $('#nom_dossier').val('');
                    $('#description_do').val('');
                  });
                }

              }
            },"json");
            return false;
          });
          //lorsqu'on ferme le message d'erreur du nom du dossier
          $('#close_alert_no_doss').click(function(event) {
            $('#alert_no_doss').hide();
          });
        });
        $('.main_row, .pagi_right span, .pagi_left span').hide();
        $('.main_inside').css('opacity', '0.1');
        $('.main_row5').fadeIn(function() {
          $('.main_inside').css('opacity', '1');
          $('.glyphicon-hand-left').addClass('zoomInDown');
          $('.retour_menu').fadeIn(3000,function(){
            $('.icc').addClass('zoomInDown');
          });
        });
      });
      //script pour le changement dynamique de dossier
      $('select .select_rubrique').click(function() {
        console.log('ok');
        $('#dossier_list').empty();
        var id_rub = $(this).val()
        if (id_rub!=0){
          $.post('controller/main/ajax/controller_rubrique.php', {id_rubrique: id_rub}, function(data, textStatus, xhr) {
            //alert(id_rub);
            var tab_select = new Array();
            //console.log(data);
            if (data==='vide') {
              $('#dossier_list').css('color', '#a94442').append('<option class="text-danger" selected>Aucun dossier</option>');
            }
            else{
              $('#dossier_list').css('color', '#222');
              for (var i = 0;  i < data.length;  i++) {
                var id_dossier=data[i].id_dossier;
                $('#dossier_list').append('<option value="'+id_dossier+'">'+data[i].nom_dossier+'</option>');
              }
            }
          },"json");
        }
      });/**/
      //pour google chrome
      /*var select_rubrique = document.querySelector('.select_rubrique');
      select_rubrique.addEventListener('click', function() {
        $('#dossier_list').empty();
        var id_rub = $(this).val()
        if (id_rub!=0){
          $.post('controller/main/ajax/controller_rubrique.php', {id_rubrique: id_rub}, function(data, textStatus, xhr) {
            //alert(id_rub);
            var tab_select = new Array();
            //console.log(data);
            if (data==='vide') {
              $('#dossier_list').css('color', '#a94442').append('<option class="text-danger" selected>Aucun dossier</option>');
            }
            else{
              $('#dossier_list').css('color', '#222');
              for (var i = 0;  i < data.length;  i++) {
                var id_dossier=data[i].id_dossier;
                $('#dossier_list').append('<option value="'+id_dossier+'">'+data[i].nom_dossier+'</option>');
              }
            }
          },"json");
        }
      });*/
      //script d'affichage d'options supplémentaires lors de l'upload du document
      $('#form_doc').mousemove(function(event){
        //on stocke le nom du fichier importé dans une variable
        var fichier_temp = $('#file').val();
        //on supprime le chemin temporaire de la chaine
        var fichier = fichier_temp.substr(12);
        //alert(fichier);
        if (fichier=='') {
          $('.reset').hide();
        }
        else{
          //on rend visble le champ nom_doc
          $('.divv_nameDoc').fadeIn();
          //on definit le nom du fichier
          var words = fichier.split('.');
          //on remplit le champ du nom du document
          $('#nom_doc').attr('value', words[0]);
          //et on continue
          $('#lab_form').removeClass('label-file').attr("for","");
          $('#choix1').text(fichier);
          $('#choix2').removeClass('glyphicon-file').addClass('glyphicon-remove');
          $('.reset').show();
          $('.import').fadeIn(1000);
        }
      });
      $('.reset').click(function(){
        //on initialise la barre progressive
        //$('.progress-bar').css('width', '0%');
        //on masque le champ nom_doc
        $('.divv_nameDoc').fadeOut(1000);
        //on vide le champ du nom du document
        $('#nom_doc').attr('value', '');
        //on stocke le nom du fichier importé dans une variable
        var fichier_temp = $('#file').val();
        //on supprime le chemin temporaire de la chaine
        var fichier = fichier_temp.substr(12);
        $('#lab_form').addClass('label-file').attr("for","file");
        $('#choix1').text('Choisir un fichier word, excel ou pdf');
        $('#choix2').removeClass('glyphicon-remove').addClass('glyphicon-file');
        $(this).hide();
        $('.import').fadeOut(500);
      });
    });
    $('.main_row, .pagi_right span, .pagi_left span').hide();
    $('.main_inside').css('opacity', '0.1');
    $('.main_row3').fadeIn(function() {
      $('.main_inside').css('opacity', '1');
      $('.glyphicon-hand-left').addClass('zoomInDown');
      $('.retour_menu').fadeIn(3000,function(){
        $('.icc').addClass('zoomInDown');
      });
    });
  });
  //interface d'ajout de nouvelles rubriques
  $('#span3, #span3_2').click(function() {
    //$('#span3_4').remove();
    $('.main_row, .pagi_right span, .pagi_left span').hide();
    $('.main_inside').css('opacity', '0.1');
    $('.main_row4').fadeIn(function() {
      $('.main_inside').css('opacity', '1');
      $('.retour_menu').fadeIn(3000);
    });
  });
  //interface d'ajout de nouveau dossier
  $('#span4, #span4_1, #span4_doss').click(function() {
    var vvvv = $('#vvvv').val();
    //on charge l'interface d'ajout de document
    $('#dossier_div').load('view/main/dossier/dossier.php?section='+vvvv+'', function(){
      //script de basculement vers l'interface d'ajout de rubrique      
      $('#span3_32, #span3_42').click(function() {
        ////$('#span3_4').remove();
        $('.main_row, .pagi_right span, .pagi_left span').hide();
        $('.main_inside').css('opacity', '0.1');
        $('.main_row4').fadeIn(function() {
          $('.main_inside').css('opacity', '1');
          $('.retour_menu').fadeIn(3000);
        });
      });
      //script d'ajout de dossier
      $('#submit_dossier').click(function() {
        var onglet_check = $('#onglet_doss_check').val();
        var nom_dossier = $('#nom_dossier').val();
        var description_dossier = $('#description_do').val();
        var id_rubrique = $('#rubrique_dossier').val();
        $.post('controller/main/controller_dossier.php', {nom_dossier: nom_dossier, description_do: description_dossier, id_rubrique: id_rubrique, onglet:onglet_check}, function(data, textStatus, xhr) {
          
          if (data=='caractere existant') {
            $('#alert_no_doss').show();
            //console.log(data);
          }
          else{
            $('#alert_no_doss').hide();
            //console.log(data);
            if (data==='Error') {
              $('#sms_alert_no_doss').text('Une erreur est survenue');
              $('#alert_no_doss').removeClass('text-danger').addClass('text-success').fadeIn(function() {
                $('#nom_dossier').val('');
                $('#description_do').val('');
              });
            }
            else if (data==='vide') {
              $('#sms_alert_no_doss').text('Erreur : ce dossier existe déjà');
              $('#alert_no_doss').removeClass('text-danger').addClass('text-warning').fadeIn(function() {
                $('#nom_dossier').val('');
                $('#description_do').val('');
              });
            }
            else if (data==='Success') {
              $('#sms_alert_no_doss').text('Le dossier a été ajoutée avec succès');
              $('#alert_no_doss').removeClass('text-danger').removeClass('text-warning').addClass('text-success').fadeIn(function() {
                $('#nom_dossier').val('');
                $('#description_do').val('');
              });
            }

          }
        },"json");
        return false;
      });
      //lorsqu'on ferme le message d'erreur du nom du dossier
      $('#close_alert_no_doss').click(function(event) {
        $('#alert_no_doss').hide();
      });
    });
    $('.main_row, .pagi_right span, .pagi_left span').hide();
    $('.main_inside').css('opacity', '0.1');
    $('.main_row5').fadeIn(function() {
      $('.main_inside').css('opacity', '1');
      $('.glyphicon-hand-left').addClass('zoomInDown');
      $('.retour_menu').fadeIn(3000,function(){
        $('.icc').addClass('zoomInDown');
      });
    });
  });
  //interface de notification
  $('.remNot').click(function(event) {

    $('.notif').slideToggle('slow');
  });
  //fonction permettant faire bouger les icone en continue
  $('.describe_option').mouseenter(function() {
    $(this).children('div').children('.gly_move').removeClass('animated jackInTheBox');
    $(this).animate(1000, function() {
      $(this).css({
        'background': 'rgba(255,255,255,0.7)',
        'border-radius': '5px',
        'color':'#444'
      });
    });
  });
  $('.describe_option').mouseleave(function() {
    //$(this).children('div').children('.gly_move').removeClass('animated jackInTheBox');
    $(this).animate(500, function() {
      $(this).css({
        'background': 'transparent',
        'color':'#000'
      });
    });
  });
  setInterval(function () {
    $('.gly_move').addClass('animated jackInTheBox');
  }, 500);
  //script pour le message d'erreur
  $('#span_gly2').click(function() {
    $('#gly').fadeOut();
  });
});
//fonction utile du programme
//fontion permettant de visualiser la liste des intitutions
function showAdministrations(rbId_rubrique) {
  let tab = [];
  let id_rubrique = rbId_rubrique;
  //on recupère l'id de l'institution
  let ss_name = parseInt($('#ss_name').val());
  let ss_name_value = $('#ss_name').attr('name');
  let ss_rham = $('#ss_name').attr('rham');
  let tab_ss = {};
  tab_ss[ss_name_value]=ss_name;
  //console.log(ss_name_value,ss_name)
  $.get("controller/main/ajax/controller_show_administration.php", {token:'rhamses'},
    function (data, textStatus, jqXHR) {
      let nb_admin = data.response.length;
      let submit_share = $('.loading_page_div button');
      //console.log(id_rubrique, data.response)
      if (nb_admin>0) {
        for (let i = 0; i < nb_admin; i++) {
          let element = data.response[i];
          //console.log(element);
          //tab[i] = element;
          if (element.nom_admin!=undefined && element.sub_admin!=ss_rham) {
            $('.forOneChoice').append('<div><input class="forOneChoice_input" type="checkbox" value="'+element.id_admin+'" name="id_admin"> <span>'+element.nom_admin+'</span></div>');
          }
          if (element.nom_etab!=undefined && element.sub_etab!=ss_rham) {
            $('.forOneChoice').append('<div><input class="forOneChoice_input" type="checkbox" value="'+element.id_etab+'" name="id_etab"> <span>'+element.nom_etab+'</span></div>');    
          }
        }
        let input_share = $('.forOneChoice_input');
        submit_share.on('click', function() {
          //alert('ok')
          let tab_share = {}, i=0;
          input_share.each(function (index, element) {
            // element == this
             if ($(this).is(':checked')) {
              tab_share[i]={
                idName : $(this).attr('name'),
                idValue : $(this).val()
              };
              i++;
            } /**/
            
          });
          //var nb_check = Object.values(tab_share).length;
          //console.log(tab_share[0], nb_check)
          //on demarre la requête qui permet de faire le partage avec une ou plusieurs administration
          $.post("controller/main/ajax/controller_share.php", {share_any:tab_share, id_rubrique:id_rubrique, id_inst:tab_ss},
            function (data, textStatus, jqXHR) {
              //console.log(data.response)
              if (data.response!='error') {
                //console.log('Partage réussi avec '+data.response.length+' institutions');
                //console.log(statut);
                //on teste si le partage ne s'est pas effectués avec toutes les administrations
                if (data.response.length>=1) {
                  $('.loading_page_div').html('');
                  //on teste si le partage s'est effectué correctement avec une institution
                  if (data.response.length==1) {
                    $(".loading_page_div").append('<span class="glyphicon glyphicon-remove"></span><span class="text-success">Le fichier a été partagé avec succès avec une institution!</span>');
                    //on affiche la notification de partage en dessous des cases à cocher
                    $('.rbId').each(function (index, element) {
                      // element == this
                      if ($(this).val()==data.response[0].id_rubrique) {
                        $(this).parent('.detail_rub')
                               .children('ul')
                               .append('\
                                <li class="list-group-item text-muted">\
                            <span class="traite_explo_span">Rubrique partagée avec :</span>\
                            <span>'+data.response.length+' institution</span>\
                               ');
                      }
                      
                    });
                  }
                  //on teste si le partage s'est effectué correctement plus d'une institution mais pas toutes
                  if (data.response.length>1) {
                    $(".loading_page_div").append('<span class="glyphicon glyphicon-remove"></span><span class="text-success">Le fichier a été partagé avec succès avec '+data.response.length+' institutions!</span>');
                    //on affiche la notification de partage en dessous des cases à cocher
                    $('.rbId').each(function (index, element) {
                      // element == this
                      if ($(this).val()==data.response[0].id_rubrique) {
                        $(this).parent('.detail_rub')
                               .children('ul')
                               .append('\
                                <li class="list-group-item text-muted">\
                            <span class="traite_explo_span">Rubrique partagée avec :</span>\
                            <span>'+data.response.length+' institutions</span>\
                               ');
                      }
                    });
                  }
                  //$('.loading_page').fadeOut(2000);
                  $(".glyphicon-remove").on('click', function(){
                    $('.loading_page').fadeOut();
                  });
                  //à faire : changement de la valeur du bouton checkbox par la nouvelle valeur
                  //à faire : coloration de la rubrique lors du partage ; décoloration dans le cas contraire
                  
        
                }
                else if(data.response.length==undefined){
                  let statut;
                  statut = data.response.partage_rubrique;
                  //console.log(statut);
                  if (statut==1) {
                    $('.loading_page_div').html('');
                    $(".loading_page_div").append('<span class="glyphicon glyphicon-remove"></span><span class="text-success">Le fichier a été partagé avec succès avec toutes les institutions!</span>');
                     //on affiche la notification de partage en dessous des cases à cocher
                     $('.rbId').each(function (index, element) {
                      // element == this
                      if ($(this).val()==data.response.id_rubrique) {
                        //on supprime la notification précédente
                        $(this).parent('.detail_rub')
                               .children('ul')
                               .children('.count_shr')
                               .remove();

                        $(this).parent('.detail_rub')
                               .children('ul')
                               .append('\
                                <li class="list-group-item text-muted count_shr">\
                            <span class="traite_explo_span">Rubrique partagée avec :</span>\
                            <span>toutes les institutions</span>\
                               ');
                        $(this).parent('.detail_rub')
                               .children('ul')
                               .children('.detail_action_all')
                               .children('.col-xs-3')
                               .children('.detail_action_allS')
                               .val(1)
                      }
                      $(this).parent('.detail_rub')
                             .children('ul')
                             .children('.detail_action_all')
                             .children('.col-xs-3')
                             .children('.detail_action_allS')
                             .on('click', function() {
                               if ($(this).val()==0) {
                                partage_avance();
                               }
                               else{
                                annule_partage(data.response.id_rubrique);
                                //$(this).val(0);
                               }
                             });
                    });
                    //$('.loading_page').fadeOut(2000);
                    $(".glyphicon-remove").on('click', function(){
                      $('.loading_page').fadeOut();
                    });
                    //à faire : changement de la valeur du bouton checkbox par la nouvelle valeur
                    //à faire : coloration de la rubrique lors du partage ; décoloration dans le cas contraire
                    

  
                  }
                }
              }
              else {
                console.log('Partage non réussi');
              }
            },
            "json"
          );

        });
      }
    },"json"
  );
}
//fonction permettant de partager à toutes les administrations
function all_share(rbId_rubrique) {
  $.post("controller/main/ajax/controller_share.php", {share:'all', id_rubrique:rbId_rubrique},
    function (data, textStatus, jqXHR) {
      if(data.response!='error'){
        let statut;
        statut = data.response.partage_rubrique;
        //console.log(statut);
        if (statut==1) {
          $('.loading_page_div').html('');
          $(".loading_page_div").append('<span class="glyphicon glyphicon-remove"></span><span class="text-success">Le fichier a été partagé avec succès avec toutes les institutions!</span>');
          //$('.loading_page').fadeOut(2000);
          $(".glyphicon-remove").on('click', function(){
            $('.loading_page').fadeOut();
          });
          //à faire : changement de la valeur du bouton checkbox par la nouvelle valeur
          //à faire : coloration de la rubrique lors du partage ; décoloration dans le cas contraire
          

        }
      }
    },
    "json"
  ); 
}
//fonction permettant d'annuler le partage d'une rubrique à tous les établissements
function all_remove_share (rbId_rubrique) {
  $.post("controller/main/ajax/controller_share.php", {share:'all_remove', id_rubrique:rbId_rubrique},
    function (data, textStatus, jqXHR) {
      //console.log(data)
      if(data.response!='error' && data.response!='already share'){
        let statut;
        statut = data.response.partage_rubrique;
        //console.log(statut);
        if (statut==0) {
          $('.loading_page_div').html('');
          $(".loading_page_div").append('<span class="glyphicon glyphicon-remove"></span><span class="text-danger">Le partage du fichier a été annulé avec succès!</span>');
          //$('.loading_page').fadeOut(2000);
          $(".glyphicon-remove").on('click', function(){
            $('.loading_page').fadeOut();
          });
          //à faire : changement de la valeur du bouton checkbox par la nouvelle valeur
          //à faire : coloration de la rubrique lors du partage ; décoloration dans le cas contraire
          
          //on supprime la notification de partage
          $('.rbId').each(function (index, element) {
            // element == this
            if ($(this).val()==data.response.id_rubrique) {
              $(this).parent('.detail_rub')
                     .children('ul')
                     .children('.count_shr')
                     .remove();
              //on change la valeur du statut de partage sur l'interface
              $(this).parent('.detail_rub')
              .children('ul')
              .children('.detail_action_all')
              .children('.col-xs-3')
              .children('.detail_action_allS')
              .val(0)
            }
          });
          
        }
      }
      else if(data.response=='already share'){
        console.log(data.response)
        partage_avance()
      }
    },
    "json"
  );
}
//fonction permettant de gérer la procédure d'annulation de partage de rubriques
function annule_partage(rbId_rubrique) {
  $('.main_row6 .loading_page').remove();
  $('.main_row6').prepend('\
            <div class="loading_page">\
              <div class="text-mute loading_page_div">\
                <span class="glyphicon glyphicon-remove"></span>\
                <h3 class="text-danger">Voulez-vous annuler le partage de la rubrique ?</h3>\
                <button class="btn btn-danger" id="loading_page_div_rmv">Oui je le veux !</button>\
              </div>\
            </div>\
          '); 
          //on ferme la fenêtre d'annulation du partage de la rubrique
          $('.loading_page div .glyphicon-remove').on('click', function(){
            $('.loading_page').fadeOut(function(){
              $(this).remove();
              //nous devons deselectionner le bouton de partage où l'identifiant correspond à rbId_rubrique
              /* $('.rbId').each(function (index, element) {
                //console.log($(element).val())
                if ($(element).val()==rbId_rubrique) {
                  var this_check = $(element).parent('.detail_rub').children('.list-group').children('.detail_action_all').children('.col-xs-3').children('.detail_action_allS');
                  this_check.attr('unchecked');
  
                }
              }); */
            });
          });
          //on annule le partage de la rubrique à tous les établissements
          $('#loading_page_div_rmv').on('click',function() {
            console.log(rbId_rubrique)
            all_remove_share(rbId_rubrique);
          }); 
}

//fonction permettant de partager une rubrique
function partage_avance() {
  $(".detail_action_allS").on('click', function(){
    var rbPartage = $(this).val();
    var rbIduser = $(this).parent('.col-xs-3').children('.rbIduser').val();
    var rbId_rubrique = $(this).parent('.col-xs-3').parent('.detail_action_all').parent('.list-group').parent('.detail_rub').children('.rbId').val();
    //alert('id_rubrique = '+rbId_rubrique+' Statut du partage = '+rbVisible+' id_user= '+rbIduser);
    //on test si la rubrique à déjà été partagé
    if (rbPartage==1) {
      //console.log(rbPartage);
      //on annule la rubrique
      annule_partage(rbId_rubrique);
      //$(this).val(0);       
    }
    else {
      $('.main_row6 .loading_page').remove();
      //affichage des options de partage
      $('.main_row6').prepend('\
        <div class="loading_page">\
          <div class="text-mute loading_page_div">\
            <span class="glyphicon glyphicon-remove"></span>\
            <h3 class="text-info">Veuillez choisir les options de partage :</h3>\
            <div class="loading_step"><span class="glyphicon glyphicon-globe"></span> <span>Partager avec tout le monde</span> <input type="radio" name="shareFor" class="shareForAll"></div>\
            <div class="loading_step"><span class="glyphicon glyphicon-tower"></span> <span>Partager une administration</span> <input type="radio" name="shareFor" class="shareForOne"></div>\
            <div class="loading_step forOneChoice hide">\
              <h3>Ici figurent la liste des établissements avec qui partagés</h3>\
            </div>\
            <button class="btn btn-info">PARTAGER</button>\
          </div>\
        </div>\
      ');
      //affichage des details de partage à une administration
      $('.shareForOne').on('click', function () {
        $('.forOneChoice').removeClass('hide');
        //on affiche les institutions
        showAdministrations(rbId_rubrique);
      });
      //partage d'une rubrique à tous les établissements
      $('.shareForAll').on('click', function () {
        $('.forOneChoice').addClass('hide');
        $('.forOneChoice div').remove();
        $('.loading_page_div button').on('click',function() {
          //on demarre une requette AJAX permettant de partager la rubrique sur toute la plateforme
          all_share(rbId_rubrique);
          
        })
      });
      //on ferme la fenêtre de choix du partage
      $('.loading_page div .glyphicon-remove').on('click', function(){
        $('.loading_page').fadeOut(function(){
          $(this).remove();
          //nous devons deselectionner le bouton de partage où l'identifiant correspond à rbId_rubrique
          $('.rbId').each(function (index, element) {
            //console.log($(element).val())
            if ($(element).val()==rbId_rubrique) {
              var this_check = $(element).parent('.detail_rub').children('.list-group').children('.detail_action_all').children('.col-xs-3').children('.detail_action_allS');
              this_check.attr('unchecked');

            }
          });
        });
      });          
    }
  });
}
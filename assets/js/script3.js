$(document).ready(function() {
  $("#form_rubrique").validate(
  {
   rules : {
     nom_rubrique : {
       required : true,
       minlength : 4
     },
     description_ru :{
       required : true,
       minlength : 10
     }
   },
   messages : {
     nom_rubrique : {
       required : "Veillez fournir le nom de la rubrique",
       minlength :"4 caracteres minimum sont autorises"
     },
     description_ru : {
       required : "Veillez fournir la description",
       minlength :"10 caracteres minimum sont autorises"
     }
   }
  });
});
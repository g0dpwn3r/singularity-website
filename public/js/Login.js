/**
 * Created by satan on 28-5-2018.
 */
$(function()    {
    $("#submit").click(function()   {
       var email = $("#email").val();
       var password = $("#password").val();
       if(email != "" && password != "") {
           $.ajaxSetup({
               headers: {
                   'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
               }
           });

           $.ajax({
               url: "/loginForm",
               type: "POST",
               data: {
                   email: email,
                   password: password
               },
               success: function (data) {
                   if(data == true) {
                       window.location.href = "/home";
                   } else  {
                       $('#notice').css({'color': 'red'});
                       $('#notice').text("wrong username and/or password");
                   }
               },
               error: function (jqXHR, textStatus, errorThrown) {
                    alert(errorThrown);
               }
           });
       }
    });
});
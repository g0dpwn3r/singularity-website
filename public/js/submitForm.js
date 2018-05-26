/**
 * Created by satan on 21-5-2018.
 */
$(function(){
    $("#email").blur(function() {
        var email = $("#email").val();
        $.ajax({
            url: '/checkEmail',
            type: 'POST',
            data: email,
            success: function(data) {
                if(email == data)   {
                    $("#notice").css({"color": "red"});
                    $("#notice").text("Email already exists.");
                }   else    {
                    $("#notice").css({"color": "green"});
                    $("#notice").text("Email available.");
                }
            },
            error: function(xhr, ajaxOptions, thrownError) {
                $("#notice").css({"color": "red"});
                $("#notice").text(thrownError);
            }
        })
    });

    $("#confpassword").blur(function()  {
       if()
    });

    $("#submit").click(function(){
        var email = $("#email").val();
        var password = $("#password").val();
        var confpassword = $("#confpassword").val();
        var firstname = $("#firstname").val();
        var lastname = $("#lastname").val();
        var midlename = $("#midlename").val();
        var appversion = $("#appversion option:selected").text();
        var formData = {email, password, confpassword, firstname, lastname, midlename, appversion};
        $.ajax({
            url: "/registerForm",
            type: "POST",
            data: formData,
            success: function(data) {

            },
            error: function(jqXHR, textStatus, errorThrown) {

            }
        });
    });
});
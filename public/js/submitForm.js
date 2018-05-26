/**
 * Created by satan on 21-5-2018.
 */
$(function(){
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
/**
 * Created by satan on 21-5-2018.
 */
$(function(){
    $("#email").blur(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var email = $("#email").val();
        $.ajax({
            url: '/checkEmail',
            type: 'POST',
            data: {
                email: email
            },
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
        var password = $("#password").val();
        var confpassword = $("#confpassword").val();
        if(password == confpassword)    {
            $("#notice2").css({"color": "green"});
            $("#notice2").text("Passwords match.");
        }   else    {
            $("#notice2").css({"color": "red"});
            $("#notice2").text("Passwords dont match.");
        }
    });

    $("#submit").click(function(){
        var email = $("#email").val();
        var password = $("#password").val();
        var confpassword = $("#confpassword").val();
        var firstname = $("#firstname").val();
        var lastname = $("#lastname").val();
        var midlename = $("#midlename").val();
        var appversion = $("#appversion option:selected").text();
        if(email != "" && password != "" && confpassword != "" && firstname != "" && lastname != "" && midlename != "" && appversion != "")
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: "/registerForm",
                type: "POST",
                data: {
                    email: email,
                    password: password,
                    confpassword: confpassword,
                    firstname: firstname,
                    lastname: lastname,
                    midlename: midlename,
                    appversion: appversion
                },
                success: function(data) {
                    if(data == true) {
                        window.location.href = "/home";
                    } else  {
                        alert('Someting went wrong')
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert(errorThrown);
                }
            });
    });
});
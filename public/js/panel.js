/**
 * Created by satan on 31-5-2018.
 */
$(function() {
    $('#menu').hide();
    $('#userinfo').hide();
    $('#controllpanel').click(function()    {
        $('#menu').slideDown();
        $.ajax({
            url: '/getSerial',
            method: 'get',
            success: function() {
                $('#serialOutput').text(data);
            },
            error: function(jqXHR, textStatus, errorThrown)   {
                alert(errorThrown);
            }
        });
        $('#serial').show();
    });

    $('#seriallink').click(function()   {
        $('#userinfo').hide();
        $('#serial').show();
    });

    $('#userinfolink').click(function() {
       $('#serial').hide();
       $('#userinfo').show();
    });

    $('#logout').click(function()   {
       $.ajax({
           url: '/logout',
           method: 'get',
           success: function()  {
               window.location.href = "/home";
           },
           error: function(jqXHR, textStatus, errorThrown)   {
               alert(errorThrown);
           }
       })
    });
});
// register.js - Improved with better debugging
$(document).ready(function() {

    $('#registerForm').submit(function(e) {
        e.preventDefault();

        const data = {
            username: $('#username').val().trim(),
            email: $('#email').val().trim(),
            password: $('#password').val()
        };

        $.ajax({
            url: 'php/register.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(response) {
                alert(response.message);
                if (response.status === 'success') {
                    window.location.href = 'login.html';
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", xhr.responseText);  // This will show real error
                alert("Registration failed!\n\nCheck Console (F12) for details.\nError: " + error);
            }
        });
    });
});
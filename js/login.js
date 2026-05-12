// login.js - Improved with better error handling
$(document).ready(function() {

    $('#loginForm').submit(function(e) {
        e.preventDefault();

        const data = {
            email: $('#email').val().trim(),
            password: $('#password').val()
        };

        $.ajax({
            url: 'php/login.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(response) {
                if (response.status === 'success') {
                    localStorage.setItem('token', response.data.token);
                    localStorage.setItem('username', response.data.username);
                    alert("Login Successful!");
                    window.location.href = 'profile.html';
                } else {
                    alert(response.message || "Login failed!");
                }
            },
            error: function(xhr) {
                console.error("Login Error:", xhr.responseText);
                alert("Login failed! Please check console (F12) for details.");
            }
        });
    });
});
// js/profile.js - Debug Version
const token = localStorage.getItem('token');

if (!token) {
    alert("Please login first!");
    window.location.href = 'login.html';
}

$(document).ready(function() {

    loadProfile();

    // Update Profile
    $('#profileForm').submit(function(e) {
        e.preventDefault();

        const data = {
            age: $('#age').val(),
            dob: $('#dob').val(),
            contact: $('#contact').val()
        };

        console.log("Sending data:", data);   // Debug

        $.ajax({
            url: `php/profile.php?token=${token}`,
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(response) {
                console.log("Success Response:", response);
                if (response.status === 'success') {
                    alert(response.message || "Profile updated successfully!");
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Update Failed!");
                console.error("Status:", status);
                console.error("Error:", error);
                console.error("Response Text:", xhr.responseText);
                
                alert("Failed to update profile. Check console (F12) for details.");
            }
        });
    });
});

function loadProfile() {
    $.get(`php/profile.php?token=${token}`)
        .done(function(response) {
            console.log("Load Response:", response);
            if (response.status === 'success') {
                $('#username').val(localStorage.getItem('username') || '');
                if (response.data) {
                    $('#age').val(response.data.age || '');
                    $('#dob').val(response.data.dob || '');
                    $('#contact').val(response.data.contact || '');
                }
            } else {
                alert(response.message);
            }
        })
        .fail(function(xhr) {
            console.error("Load Failed:", xhr.responseText);
            alert("Failed to load profile!");
        });
}

function logout() {
    localStorage.clear();
    window.location.href = 'login.html';
}``
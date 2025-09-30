$('#loginBtn').on('click', function() {
  $.ajax({
    url: 'php/login.php',
    method: 'POST',
    data: {
      email: $('#email').val(),
      password: $('#password').val()
    },
    success: function(response) {
      if(response === "success") {
        localStorage.setItem('login', 'true');
        window.location.href = "profile.html";
      } else {
        alert("Login Failed");
      }
    }
  });
});

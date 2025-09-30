$('#registerBtn').on('click', function() {
  $.ajax({
    url: 'php/register.php',
    method: 'POST',
    data: {
      name: $('#name').val(),
      email: $('#email').val(),
      password: $('#password').val(),
      age: $('#age').val(),
      dob: $('#dob').val(),
      contact: $('#contact').val()
    },
    success: function(response) {
      localStorage.setItem('login', 'true');
      window.location.href = "profile.html";
    }
  });
});

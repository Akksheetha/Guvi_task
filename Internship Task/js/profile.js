$(document).ready(function() {
  $.ajax({
    url: 'php/profile.php',
    method: 'POST',
    data: {},
    success: function(data) {
      // fill form with user profile details from data
      let user = JSON.parse(data);
      $('#name').val(user.name);
      $('#age').val(user.age);
      $('#dob').val(user.dob);
      $('#contact').val(user.contact);
    }
  });

  $('#updateBtn').on('click', function() {
    $.ajax({
      url: 'php/profile.php',
      method: 'POST',
      data: {
        name: $('#name').val(),
        age: $('#age').val(),
        dob: $('#dob').val(),
        contact: $('#contact').val()
      },
      success: function(res) {
        alert("Profile Updated!");
      }
    });
  });
});

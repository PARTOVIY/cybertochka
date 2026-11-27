
/*if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|BB|PlayBook|IEMobile|Windows Phone|Kindle|Silk|Opera Mini/i.test(navigator.userAgent)) {
  console.log("Вы используете мобильное устройство (телефон или планшет).")
  if (!/mobile/.test(window.location.pathname) && !/callphone/.test(window.location.pathname)) {
      if (/rules/.test(window.location.pathname)) {
          location.replace(window.location.origin + '/mobile/rules');
      }
      else {
          location.replace(window.location.origin + '/mobile');
      }
  }
}
else {
  console.log("Вы используете ПК.")
  if (/mobile/.test(window.location.pathname)) {
      location.replace(window.location.origin);
  }
}*/


window.onload = function () {
  document.body.classList.add('loaded_hiding');
  document.body.classList.add('loaded');
  $('#loader').show();
}
$('body').ajaxStop(function(){
  document.body.classList.remove('loaded_hiding');
});


var successtoastblock = document.getElementById('successtoast');
var successtoast = new bootstrap.Toast(successtoastblock, { delay: 4000 });
var errortoastblock = document.getElementById('errortoast');
var errortoast = new bootstrap.Toast(errortoastblock, { delay: 4000 });

document.querySelector('#navbarheader a.nav-link[href="' + location.pathname + '"]').classList.add('active');

function auth()
{
  $.ajax({
    method: 'POST',
    url: 'https://cybertochka.ru/api/auth.php',
    dataType: 'json',
    data: {
      login: document.querySelector(".form-control.login").value,
      password: document.querySelector(".form-control.password").value,
    },
  }).done(function(data){
    if(data.approved){
      location.reload();
    }
    else{
      document.querySelector('#modalSignin p.error').innerText = data.message;
      $('#modalSignin p.error').fadeIn(150).delay(3000).fadeOut(150);
    }
  });
}
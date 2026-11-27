var bookinglist = [];
var mapClub;

document.querySelector('.inputsbooking').querySelectorAll('input.form-control').forEach(function(elem){
    elem.addEventListener("change", function(){
      if(elem.classList.contains('duractionbooking')){
        if (elem.value < 1)
          elem.value = 1;
        if (elem.value > 5)
          elem.value = 5;
      }
      if(elem.value.length === 0){
        document.querySelector('button.bookingsubmit').disabled = true;
      }
      else{
        document.querySelector('button.bookingsubmit').disabled = false;
      }
      date = document.querySelector('.datebooking');
      abs = new Date(document.querySelector('.datebooking').value + 'T' + document.querySelector('.timebooking').value + ':00.000');
      document.querySelector('p.datebooking').innerText = abs.toLocaleString().replace(',', '').replace(':00', '');
      abs.setHours(abs.getHours() + Number(document.querySelector('.duractionbooking').value));
      document.querySelector('p.endbooking').innerText = abs.toLocaleString().replace(',', '').replace(':00', '');
      timestring = '';
      if(document.querySelector('.duractionbooking').value == 1){
        timestring = 'час';
      }
      else if(document.querySelector('.duractionbooking').value >= 2 && document.querySelector('.duractionbooking').value <= 4){
        timestring = 'часа';
      }
      else{
        timestring = 'часов';
      }
      document.querySelector('p.duractionbooking').innerText = document.querySelector('.duractionbooking').value + ' ' + timestring;
    });
});

  
  
function bookingselect(element){
    if (document.body.classList.contains('authorized')){
        host = mapClub.hosts.find(e => e.id == element.getAttribute('data-id'));
        /*if(bookinglist.includes(element.getAttribute('data-id'))){
        bookinglist.splice(bookinglist.indexOf(element.getAttribute('data-id')), 1);
        element.classList.remove("placeselect");
        }
        else{
        bookinglist.push(element.getAttribute('data-id'));
        element.classList.add("placeselect");
        }
        if(bookinglist.length != 0){
        document.querySelector('.booking').hidden = false;
        }
        else{
        document.querySelector('.booking').hidden = true;
        }*/
        document.querySelector('.bookingsubmit').setAttribute('data-id', element.getAttribute('data-id'));
        $('.bookingHostGroup').contents().filter(function(){
          return this.nodeType === 3;
        }).remove();
        document.querySelector('.bookingHostGroup').innerHTML += host.group;
        document.querySelector('.bookingHostImage').src = host.image;
        if(host.client_sessions.length != 0){
          document.querySelector('.bookingHostTime').innerText = 'До ' + host.client_sessions[0].finished_at.split(' ')[1].slice(0, -3);
        }
        document.querySelector('.bookingHostPlace').innerText = 'Место: ' + host.position;
        document.querySelector('.historybooking').replaceChildren();
        bookings = host.bookings.sort(function (a, b) {
        if (a.from < b.from) {
          return -1;
        }
        });
        if(bookings.length == 0){
          document.querySelector('.historybooking').innerHTML += '<p class="bookingclear">Нет действующих броней</p>';
        }
        else{
          document.querySelector('.historybooking').innerHTML += '<p>Действующие брони</p>';
        }
        bookings.forEach((el) => {
        from = el.from.split(' ');
        to = el.to.split(' ');
        document.querySelector('.historybooking').innerHTML += '<p>+ ' + from[0] + ' <span style="opacity: .65; font-size: .9rem;">' + from[1] +  '</span> - ' + to[0] + ' <span style="opacity: .65; font-size: .9rem;">' + to[1] +  '</span></p>';
        });
        new bootstrap.Modal('#modalBooking').show();
    }
    else{
        errortoastblock.querySelector('.toast-body').innerHTML = 'Пожалуйста авторизуйтесь!';
        errortoast.show();
    }
}

function booking(element)
{
  document.querySelector('.bookingsubmit').disabled = true;
  document.querySelector('.spinner-booking').hidden = false;
  $.ajax({
    method: 'POST',
    url: 'https://cybertochka.ru/api/booking.php',
    dataType: 'json',
    data: {
      host: element.getAttribute('data-id'),
      from: document.querySelector('.datebooking').value + ' ' + document.querySelector('.timebooking').value + ':00',
      duraction: document.querySelector('.duractionbooking').value,
      comment: document.querySelector('textarea.moreinfo').value,
    },
  }).done(function(data){
    document.querySelector('.spinner-booking').hidden = true;
    document.querySelector('.bookingsubmit').disabled = false;
    if(data.approved){
      $('#modalBooking').modal('hide');
      successtoastblock.querySelector('.toast-body').innerHTML = 'Вы забронировали место! Пожалуйста, не опаздывайте.';
      successtoast.show();
      UpdateMap();
    }
    else{
      document.querySelector('#modalBooking p.error').innerText = data.message;
      $('#modalBooking p.error').fadeIn(150).delay(5000).fadeOut(150);
    }
  });
}

function UpdateMap()
{
  $.ajax({
    method: 'GET',
    url: 'https://cybertochka.ru/hosts.php',
    dataType: 'json',
  }).done(function(map){
    mapClub = map;
    document.querySelector(".mapgrid").replaceChildren();
    for (y = 0; y <= map.size_y; y++) {
      document.querySelector(".mapgrid").innerHTML += '<div class="maprow" />';
      for (x = 2; x <= map.size_x + 2; x++){
        element = map.hosts.find(el => el.coord_x == x && el.coord_y == y);
        if(element != undefined){
          time = '';
          if(element.in_service === true){
            statushost = '<div class="Host_status" id="booking"><span>Обслуживание</span><span>Забронировать</span></div>';
            statush = 'booking';
          }
          else if(element.client_sessions.length === 0){
            statushost = '<div class="Host_status" id="clear"><span>Свободен</span><span>Забронировать</span></div>';
            statush = 'clear';
          }
          else{
            statushost = '<div class="Host_status" id="busy"><span>Занят</span><span>Забронировать</span></div>';
            statush = 'busy';
            time = '<div class="Host_time">До ' + element.client_sessions[0].finished_at.split(' ')[1].slice(0, -3) + '</div>';
          }
          if(element.info == null){
            img = 'images/gamepad.png';
          }
          else{
            img = 'images/monitor.png'
          }
          element.image = img;
          document.querySelectorAll(".mapgrid .maprow")[y].innerHTML += '<button class="host" id="' + statush + '" data-id="' + element.id + '" data-place="' + element.position + '" onclick="bookingselect(this)"><div class="Host_header">' + statushost + time + '</div><div class="Host_alias"><img src="' + img + '" class="device-icon"><span class="Host_group">' + element.group + '</span><span class="place">Место: ' + element.position + '</span></div></button>';
        }
        else{
          document.querySelectorAll(".mapgrid .maprow")[y].innerHTML += '<div class="host_clear"></button>';
        }
      }
    }
  });
}
UpdateMap();
setInterval(UpdateMap, 300000);
const table = document.querySelector('.ratingtable > table tbody');

$.ajax({
    method: 'GET',
    url: 'https://cybertochka.ru/api/rating.php',
    dataType: 'json',
}).done(function(stats){
    stats.data.forEach(user => {
        table.innerHTML += 
        '<tr>' +
            '<td>' + user.nickname + '</td>' +
            '<td>' + user.created_at + '</td>' +
            '<td>' + user.last_client_activity + '</td>' +
            '<td>' + user.total_hours + ' ч.' + '</td>' +
        '</tr>'
    });
});

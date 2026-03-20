function checkAvailability() {
    let date = document.getElementById("date").value;

    fetch("get_availability.php?date=" + date)
    .then(response => response.text())
    .then(data => {
        document.getElementById("status").innerHTML = data;
    });
}
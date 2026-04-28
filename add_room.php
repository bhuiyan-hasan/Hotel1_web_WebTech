<?php
include 'db.php';
// Basic PHP Validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_no = htmlspecialchars($_POST['room_number']); // [cite: 124]
    $price = $_POST['price_bdt'];

    $stmt = $conn->prepare("INSERT INTO rooms (room_number, price_bdt) VALUES (?, ?)");
    $stmt->bind_param("sd", $room_no, $price);
    $stmt->execute();
    echo "Room added successfully!";
}
?>
<script>
function checkRoom(str) {
    if (str.length == 0) return;
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() {
        document.getElementById("txtHint").innerHTML = this.responseText;
    }
    xhttp.open("GET", "check_room_ajax.php?q=" + str);
    xhttp.send();
}
</script>

<input type="text" onkeyup="checkRoom(this.value)" name="room_number" placeholder="Room Number">
<div id="txtHint"></div>
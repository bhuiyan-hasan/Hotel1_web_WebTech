<?php
session_start();
include 'db.php';

// Auth Check: Prevent unauthorized access
if (!isset($_SESSION['admin_user'])) {
    header("Location: login.php");
    exit();
}

// 1. ADMIN NAME MAPPING (For Hasan, Swapnil, Farhan, Habib)
$admin_names = [
    'Hasan'   => 'Hasan (22-46933-1)',
    'Swapnil' => 'Swapnil (22-46944-1)',
    'Farhan'  => 'Farhan (22-46983-1)',
    'Habib'   => 'Habib (22-48365-3)'
];
$current_user = $_SESSION['admin_user'];
$display_name = isset($admin_names[$current_user]) ? $admin_names[$current_user] : "Admin User";

$message = "";

// 2. PHP VALIDATION & CRUD: CREATE (Add Room)
if (isset($_POST['add_room'])) {
    // Basic PHP Validation/Security
    $room_no = htmlspecialchars($_POST['room_number']);
    $type = $_POST['type'];
    $price = $_POST['price'];

    if (!empty($room_no) && !empty($price)) {
        // Prepared Statement (Basic Web Security)
        $stmt = $conn->prepare("INSERT INTO rooms (room_number, type, price) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $room_no, $type, $price);
        
        if ($stmt->execute()) {
            $message = "Room $room_no added successfully!";
        } else {
            $message = "Error: Room might already exist.";
        }
        $stmt->close();
    }
}

// 3. CRUD: DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM rooms WHERE room_id = $id");
    header("Location: dashboard.php");
}

// Fetch all rooms for the table
$result = $conn->query("SELECT * FROM rooms ORDER BY room_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotel -Dhaka</title>
    
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .logout-btn { color: #e74c3c; text-decoration: none; font-weight: bold; float: right; }
        
        form { background: #ecf0f1; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
        input, select { padding: 10px; margin: 5px; border: 1px solid #bdc3c7; border-radius: 4px; }
        .btn-add { background: #27ae60; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #3498db; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .btn-del { color: #c0392b; text-decoration: none; font-weight: bold; }
        #availHint { display: block; margin-top: 5px; font-size: 0.9em; }
    </style>

    <script>
        // JS Validation: Ensure price is not negative
        function validateForm() {
            let price = document.getElementsByName("price")[0].value;
            if (price <= 0) {
                alert("Price must be a positive number (BDT).");
                return false;
            }
            return true;
        }

        // AJAX/JSON: Check room availability without refresh
        function checkRoomAvailability(roomNo) {
            if (roomNo.length == 0) {
                document.getElementById("availHint").innerHTML = "";
                return;
            }
            const xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    const response = JSON.parse(this.responseText);
                    const hint = document.getElementById("availHint");
                    hint.innerHTML = response.msg;
                    hint.style.color = (response.status === "taken") ? "red" : "green";
                }
            };
            xmlhttp.open("GET", "check_room.php?room_no=" + roomNo, true);
            xmlhttp.send();
        }
    </script>
</head>
<body>

<div class="navbar">
    <a href="index.php">← Back to Home</a>
</div>

<div class="container">
    <a href="login.php" class="logout-btn">Logout</a>
    
    <h2>Welcome Admin!</h2>
    
    <p style="color: blue; font-weight: bold;"><?php echo $message; ?></p>

    <form method="POST" onsubmit="return validateForm()">
        <h3>Add New Room</h3>
        <input type="text" name="room_number" placeholder="Room Number (e.g., 101)" onkeyup="checkRoomAvailability(this.value)" required>
        <select name="type">
            <option value="Single">Single</option>
            <option value="Double">Double</option>
            <option value="Suite">Suite</option>
        </select>
        <input type="number" name="price" placeholder="Price in BDT" required>
        <button type="submit" name="add_room" class="btn-add">Add Room</button>
        <span id="availHint"></span>
    </form>

    <h3>Current Room Inventory</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Room No</th>
                <th>Type</th>
                <th>Price (BDT)</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['room_id'] ?></td>
                <td><?= htmlspecialchars($row['room_number']) ?></td>
                <td><?= $row['type'] ?></td>
                <td><?= number_format($row['price'], 2) ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <a href="dashboard.php?delete=<?= $row['room_id'] ?>" 
                       class="btn-del" 
                       onclick="return confirm('Delete this room?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>



</body>
</html>
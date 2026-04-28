<?php
// [cite: 62, 112, 172, 276]
include 'db.php'; 

// Check if the room number was sent via GET
if (isset($_GET['room_no'])) {
    $room = $_GET['room_no'];

    // [cite: 17, 18, 135] - Using Prepared Statements for Security
    $stmt = $conn->prepare("SELECT room_id FROM rooms WHERE room_number = ?");
    $stmt->bind_param("s", $room);
    $stmt->execute();
    $result = $stmt->get_result();

    // [cite: 252] - Check if records exist
    if ($result->num_rows > 0) {
        // - Return JSON data
        echo json_encode([
            "status" => "taken",
            "msg" => "⚠️ Room number $room is already in the database."
        ]);
    } else {
        echo json_encode([
            "status" => "available",
            "msg" => "✅ Room number $room is available."
        ]);
    }
    
    $stmt->close(); // [cite: 27, 139]
}
?>
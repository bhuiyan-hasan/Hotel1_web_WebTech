<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $fname = htmlspecialchars($_POST['fname']);
    $lname = htmlspecialchars($_POST['lname']);
    $phone = htmlspecialchars($_POST['phone']);
    $room_no = $_POST['room_no'];
    $pay_type = $_POST['pay_type'];
    $method = $_POST['method'];
    $rent = $_POST['rent'];
    
    $paid = ($pay_type == "Full") ? $rent : ($rent * 0.2);

    // 1. Insert User Info into Bookings
    $stmt = $conn->prepare("INSERT INTO bookings (first_name, last_name, phone, room_number, payment_type, amount_paid, method) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssds", $fname, $lname, $phone, $room_no, $pay_type, $paid, $method);
    
    if($stmt->execute()){
        // 2. Automatically update room status to 'Booked'
        $conn->query("UPDATE rooms SET status='Booked' WHERE room_number='$room_no'");
        
        echo "<script>alert('Booking Successful! Room $room_no is now yours.'); window.location='index.php';</script>";
    } else {
        echo "Error in booking.";
    }
}
?>
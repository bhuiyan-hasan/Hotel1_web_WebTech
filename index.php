<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kuratoli International Hotel</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f9f9f9; scroll-behavior: smooth; }
        
        /* Navigation */
        .navbar { 
            background: #2c3e50; 
            color: white; 
            padding: 20px; 
            display: flex; 
            justify-content: center; /* Centers the hotel name */
            align-items: center; 
            position: relative;
        }

        .hotel-name {
            font-weight: bold; 
            font-size: 80px; /* Adjusted from 80px to fit better on screens */
            text-align: center;
        }

        /* Three-line (Hamburger) Menu */
        .menu-container { 
            position: absolute; 
            right: 30px; 
            cursor: pointer; 
            z-index: 101;
        }

        .hamburger {
            width: 30px;
            height: 3px;
            background-color: white;
            margin: 6px 0;
            transition: 0.5s;
            display: block;
        }

        .dropdown { 
            display: none; 
            position: absolute; 
            right: 0; 
            top: 40px;
            background: white; 
            color: black; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.5); 
            min-width: 180px;
            border-radius: 4px;
        }

        .dropdown a { 
            display: block; 
            padding: 12px 20px; 
            text-decoration: none; 
            color: #333; 
            border-bottom: 1px solid #eee;
        }

        .dropdown a:hover { background: #f1f1f1; }
        
        /* Show dropdown on hover */
        .menu-container:hover .dropdown { display: block; }
        
        /* Header Image */
        .hero { width: 100%; height: 1024px; object-fit: cover; display: block; }
        
        /* Room Cards */
        .container { padding: 40px 20px; display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .room-card { background: white; border-radius: 8px; width: 300px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); overflow: hidden; }
        .room-info { padding: 15px; }
        input, select { margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; padding: 8px; }
        .btn-book { background: #27ae60; color: white; padding: 12px; border: none; width: 100%; cursor: pointer; font-weight: bold; border-radius: 4px; }
        .btn-book:hover { background: #219150; }
        
        /* Footer/Contact Section */
        footer { background: #34495e; color: white; padding: 40px 20px; text-align: center; margin-top: 50px; }
        footer h2 { margin-bottom: 15px; color: #ecf0f1; }
    </style>
</head>
<body>

<div class="navbar">
    <div class="hotel-name">Kuratoli International Hotel</div>
    
    <div class="menu-container">
        <div class="hamburger"></div>
        <div class="hamburger"></div>
        <div class="hamburger"></div>
        
        <div class="dropdown">
            <a href="gallery.php">Gallery</a>
            <a href="advantages.php">Hotel Advantages</a>
            <a href="#contact-info">Contact</a> <a href="login.php">Admin Login</a>
        </div>
    </div>
</div>

<img src="AIUB1.png" class="hero" alt="Hotel View">

<div class="container">
    <?php
    $rooms = $conn->query("SELECT * FROM rooms WHERE status='Available'");
    if($rooms->num_rows > 0):
        while($r = $rooms->fetch_assoc()):
    ?>
    <div class="room-card">
        <div class="room-info">
            <h3>Room <?= htmlspecialchars($r['room_number']) ?></h3>
            <p>Type: <?= htmlspecialchars($r['type']) ?></p>
            <p><b>Price: <?= number_format($r['price'], 2) ?> BDT</b></p>
            <p><small>Advantages: Free WiFi, AC, Room Service, Breakfast included.</small></p>
            
            <form action="process_booking.php" method="POST">
                <input type="hidden" name="room_no" value="<?= $r['room_number'] ?>">
                <input type="hidden" name="rent" value="<?= $r['price'] ?>">
                
                <input type="text" name="fname" placeholder="First Name" required style="width:90%">
                <input type="text" name="lname" placeholder="Last Name" required style="width:90%">
                <input type="text" name="phone" placeholder="Phone Number" required style="width:90%">
                
                <p>Payment Type:</p>
                <select name="pay_type" onchange="updateAmount(this, <?= $r['room_id'] ?>)" required style="width:96%">
                    <option value="">Select...</option>
                    <option value="Full">Full Payment</option>
                    <option value="Partial">Partial 20% (<?= number_format($r['price']*0.2, 2) ?>)</option>
                </select>
                
                <div id="method_<?= $r['room_id'] ?>" style="display:none; margin-top:10px; background: #f1f1f1; padding: 10px; border-radius: 4px;">
                    <strong>Select Method:</strong><br>
                    <input type="radio" name="method" value="Card" required> Card
                    <input type="radio" name="method" value="bKash"> bKash
                </div>
                
                <button type="submit" class="btn-book">Book Now</button>
            </form>
        </div>
    </div>
    <?php 
        endwhile; 
    else:
        echo "<h3>No rooms available at the moment.</h3>";
    endif;
    ?>
</div>

<script>
function updateAmount(select, id) {
    var methodDiv = document.getElementById('method_' + id);
    if(select.value != "") {
        methodDiv.style.display = "block";
    } else {
        methodDiv.style.display = "none";
    }
}
</script>

<footer id="contact-info">
    <h2>Contact Information</h2>
    <p>Email: kuratoliHotel@gmail.com</p>
    <p>Phone: +880123456789</p>
    <p>Address: 408/1 (Old KA 66/1), Kuratoli, Khilkhet, Dhaka 1229, Bangladesh</p>
</footer>

</body>
</html>
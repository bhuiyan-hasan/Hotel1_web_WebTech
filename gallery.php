<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotel Gallery - Kuratoli Hotel International</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #1a1a1a; color: white; }
        
        /* Header Styling */
        .hotel-header { text-align: center; padding: 30px 0; background: #2c3e50; box-shadow: 0 4px 10px rgba(0,0,0,0.5); }
        .hotel-header h1 { margin: 0; font-size: 2.5em; letter-spacing: 2px; }
        .back-link { position: absolute; left: 20px; top: 35px; color: #3498db; text-decoration: none; font-weight: bold; }

        /* Slideshow Container */
        .slideshow-container { max-width: 1000px; position: relative; margin: 40px auto; border: 5px solid #fff; border-radius: 10px; overflow: hidden; }
        .mySlides { display: none; }
        .fade { animation-name: fade; animation-duration: 1.5s; }
        @keyframes fade { from {opacity: .4} to {opacity: 1} }

        .slide-img { width: 100%; height: 500px; object-fit: cover; }

        /* Caption Text */
        .text { color: #f2f2f2; font-size: 18px; padding: 15px; position: absolute; bottom: 0; width: 100%; text-align: center; background: rgba(0,0,0,0.6); }

        /* Address Footer */
        .address-footer { text-align: center; padding: 30px; background: #2c3e50; margin-top: 40px; border-top: 3px solid #3498db; }
        .address-footer p { margin: 5px 0; font-size: 1.1em; color: #bdc3c7; }
    </style>
</head>
<body>

<div class="hotel-header">
    <a href="index.php" class="back-link">← Home</a>
    <h1>Kuratoli Hotel International</h1>
</div>

<div class="slideshow-container">

    <div class="mySlides fade">
        <img src="AIUB1.png" class="slide-img">
        <div class="text">Main Building Entrance</div>
    </div>

    <div class="mySlides fade">
        <img src="AIUB2.jpg" class="slide-img" style="filter: hue-rotate(90deg);">
        <div class="text">Luxury Suite Interior</div>
    </div>

    <div class="mySlides fade">
        <img src="gymnasium-aiub.webp" class="slide-img" style="filter: grayscale(50%);">
        <div class="text">Modern Gymnasium</div>
    </div>

</div>

<div class="address-footer">
    <p><strong>Address:</strong> 408/1 (Old KA 66/1), Kuratoli, Khilkhet, Dhaka 1229, Bangladesh</p>
    <p><strong>Phone:</strong> +888800001 | <strong>Email:</strong> kuratoliHotel1@gmail.com</p>
</div>

<script>
    let slideIndex = 0;
    showSlides();

    function showSlides() {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";  
        }
        slideIndex++;
        if (slideIndex > slides.length) {slideIndex = 1}    
        slides[slideIndex-1].style.display = "block";  
        setTimeout(showSlides, 3000); // Change image every 3 seconds
    }
</script>

</body>
</html>
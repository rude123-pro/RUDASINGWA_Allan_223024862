<?php 
include('db.php'); 
include('header.php'); 
?>

<div class="container">
    
    <div style="text-align: center; padding: 20px;">
        <h2 style="color: #002366; font-size: 2.5em; margin-bottom: 10px;">Experience the Essence of Luxury</h2>
        <p style="font-size: 1.2em; color: #555;">Welcome to <strong>CLASSIC HOTEL & SUITES</strong>, where every stay is a masterpiece.</p>
    </div>

    <hr style="border: 0; height: 1px; background: #D4AF37; margin: 30px 0;">

    <div style="display: flex; flex-wrap: wrap; gap: 20px; align-items: center;">
        <div style="flex: 1; min-width: 300px;">
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800" 
                 alt="Hotel Lobby" 
                 style="width: 100%; border-radius: 10px; border-left: 8px solid #002366; box-shadow: 5px 5px 15px rgba(0,0,0,0.2);">
        </div>
        
        <div style="flex: 1; min-width: 300px;">
            <h3 style="color: #002366;">Our World-Class Hospitality</h3>
            <p>At <strong>CLASSIC</strong>, we pride ourselves on providing exceptional service. From our gourmet dining curated by our top chefs to our luxurious suites, we ensure your comfort is our priority.</p>
            
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 10px;">⭐ <strong>Premium Dining:</strong> Explore our diverse menu.</li>
                <li style="margin-bottom: 10px;">⭐ <strong>Luxury Suites:</strong> Modern rooms with a classic touch.</li>
                <li style="margin-bottom: 10px;">⭐ <strong>24/7 Service:</strong> Our team is always here for you.</li>
            </ul>

            <div style="margin-top: 25px;">
                <a href="menu.php" class="btn" style="text-decoration: none; display: inline-block; width: auto; padding: 12px 25px;">Explore Our Menu</a>
                <a href="order.php" class="btn" style="text-decoration: none; display: inline-block; width: auto; padding: 12px 25px; background: #002366; color: white;">Book/Order Now</a>
            </div>
        </div>
    </div>

    <div style="margin-top: 50px; background: #f9f9f9; padding: 20px; border-radius: 8px; text-align: center; border: 1px dashed #D4AF37;">
        <p style="font-style: italic; color: #666;">
            "We aim to redefine hospitality in the heart of the city." <br>
            <strong>— Allan, Lead Developer & CEO</strong>
        </p>
    </div>

</div>

<?php 
// Include the footer (Copyright info)
include('footer.php'); 
?>
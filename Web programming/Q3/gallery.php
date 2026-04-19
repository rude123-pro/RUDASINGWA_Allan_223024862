<?php include('header.php'); ?>

<div class="container">
    <h2 style="color: var(--navy); border-bottom: 3px solid var(--gold); padding-bottom: 10px;">Food & Drink Gallery</h2>
    <p><em>Note: Click on any image below to place an order.</em></p>

    <div class="gallery" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
        
        <div class="gallery-item">
            <a href="order.php">
                <img src="photos/Grilled fish.jpg"Grilled Fish">
                <p style="text-align:center; font-weight:bold; color:var(--navy);">Grilled Fish</p>
            </a>
        </div>

        <div class="gallery-item">
            <a href="order.php">
                <img src="photos/Classic cocktails.jpg" alt="Cocktail">
                <p style="text-align:center; font-weight:bold; color:var(--navy);">Classic Cocktail</p>
            </a>
        </div>

        <div class="gallery-item">
            <a href="order.php">
                <img src="photos/Fresh juice.jpg" alt="Fresh Juice">
                <p style="text-align:center; font-weight:bold; color:var(--navy);">Fresh Juice</p>
            </a>
        </div>

        <div class="gallery-item">
            <a href="order.php">
                <img src="photos/beef stick.jpg" alt="Steak">
                <p style="text-align:center; font-weight:bold; color:var(--navy);">Beef Steak</p>
            </a>
        </div>

        <div class="gallery-item">
            <a href="order.php">
                <img src="photos/Luxury wine.jpg" alt="Wine">
                <p style="text-align:center; font-weight:bold; color:var(--navy);">Luxury Wine</p>
            </a>
        </div>

    </div>
</div>

<?php include('footer.php'); ?>
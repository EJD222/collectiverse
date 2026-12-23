    <!-- Visual Content on New Server -->
    <div class="header-wrapper wrapper full-width">
        <!-- Header -->
        <header role="banner">
            <div class="row">
                <div class="header__links"></div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
                <div class="header__bar full-width row">
                    <a class="header__logo col--3" href="index.php">
                        <span>
                            <img src="assets\img\collectiverse-logo.png" alt="COLLECTIVERSE">
                        </span>
                    </a>
                    <div class="header__nav col--9 row">
                        <nav class="col--8">
                            <ul class="main-nav horizontal-list full-width">
                                <li><a href="index.php">Home</a></li>
                                <li><a href="shop.php">Shop</a></li>
                                <li><a href="about-us.php">About Us</a></li>
                                <li><a href="contact-us.php">Contact Us</a></li>
                            </ul>
                        </nav>
                        <div class="header__basket col--3">
                            <a href="basket.php">
                                <img class="header__basket img" src="assets\img\basket.png" alt="Basket">
                                <span>Basket</span>
                                <span class="header__basket--items" id="BasketItems">0</span>
                                <script>
                                    // Show the real basket count, taken from the PHP session
                                    fetch('cart-count.php', { cache: 'no-store' })
                                        .then(function(response) { return response.json(); })
                                        .then(function(data) { document.getElementById('BasketItems').innerText = data.count; });
                                </script>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- /Header -->
    </div>
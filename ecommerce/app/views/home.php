<?php $page_title = "Hexashop - Accueil"; ?>

<!DOCTYPE html>

<html lang="fr">

<head> <meta charset="utf-8"> <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"> <meta name="description" content="Bienvenue chez Hexashop, votre boutique de mode en ligne."> <meta name="author" content="Hexashop">

<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

<title><?= htmlspecialchars($page_title) ?></title>


<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/font-awesome.css">
<link rel="stylesheet" href="assets/css/templatemo-hexashop.css">
<link rel="stylesheet" href="assets/css/owl-carousel.css">
<link rel="stylesheet" href="assets/css/lightbox.css">


</head>

<body>

<!-- PRELOADER -->

<div id="preloader"> <div class="jumper"> <div></div> <div></div> <div></div> </div> </div>

<!-- HEADER -->

<header class="header-area header-sticky"> <div class="container"> <div class="row"> <div class="col-12"> <nav class="main-nav">

                <a href="home.php" class="logo">
                    <img src="assets/images/logo.png" alt="Hexashop">
                </a>

                <ul class="nav">
                    <li class="scroll-to-section"><a href="#top" class="active">Home</a></li>
                    <li class="scroll-to-section"><a href="#men">Men's</a></li>
                    <li class="scroll-to-section"><a href="#women">Women's</a></li>
                    <li class="scroll-to-section"><a href="#kids">Kid's</a></li>

                    <li class="submenu">
                        <a href="javascript:;">Pages</a>
                        <ul>
                            <li><a href="about.php">About Us</a></li>
                            <li><a href="products.php">Products</a></li>
                            <li><a href="single-product.php">Single Product</a></li>
                            <li><a href="contact.php">Contact Us</a></li>
                        </ul>
                    </li>

                    <li class="scroll-to-section"><a href="#explore">Explore</a></li>
                </ul>

                <a class="menu-trigger">
                    <span>Menu</span>
                </a>

            </nav>
        </div>
    </div>
</div>


</header>

<!-- MAIN BANNER -->

<div class="main-banner" id="top"> <div class="container-fluid"> <div class="row">

        <div class="col-lg-6">
            <div class="left-content">
                <div class="thumb">

                    <div class="inner-content">
                        <h4>We Are Hexashop</h4>
                        <span>Awesome, clean &amp; creative Ecommerce Website</span>
                        <div class="main-border-button">
                            <a href="products.php">Purchase Now!</a>
                        </div>
                    </div>

                    <img src="assets/images/left-banner-image.jpg" alt="Hexashop">
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="right-content">
                <div class="row">

                    <div class="col-lg-6">
                        <div class="right-first-image">
                            <div class="thumb">
                                <div class="inner-content">
                                    <h4>Women</h4>
                                    <span>Best Clothes For Women</span>
                                </div>

                                <div class="hover-content">
                                    <div class="inner">
                                        <h4>Women</h4>
                                        <p>Discover our latest fashion collection for women.</p>
                                        <div class="main-border-button">
                                            <a href="products.php">Discover More</a>
                                        </div>
                                    </div>
                                </div>

                                <img src="assets/images/baner-right-image-01.jpg" alt="Women">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="right-first-image">
                            <div class="thumb">
                                <div class="inner-content">
                                    <h4>Men</h4>
                                    <span>Best Clothes For Men</span>
                                </div>

                                <div class="hover-content">
                                    <div class="inner">
                                        <h4>Men</h4>
                                        <p>Discover our latest fashion collection for men.</p>
                                        <div class="main-border-button">
                                            <a href="products.php">Discover More</a>
                                        </div>
                                    </div>
                                </div>

                                <img src="assets/images/baner-right-image-02.jpg" alt="Men">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="right-first-image">
                            <div class="thumb">
                                <div class="inner-content">
                                    <h4>Kids</h4>
                                    <span>Best Clothes For Kids</span>
                                </div>

                                <div class="hover-content">
                                    <div class="inner">
                                        <h4>Kids</h4>
                                        <p>Discover our latest fashion collection for kids.</p>
                                        <div class="main-border-button">
                                            <a href="products.php">Discover More</a>
                                        </div>
                                    </div>
                                </div>

                                <img src="assets/images/baner-right-image-03.jpg" alt="Kids">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="right-first-image">
                            <div class="thumb">
                                <div class="inner-content">
                                    <h4>Accessories</h4>
                                    <span>Best Trend Accessories</span>
                                </div>

                                <div class="hover-content">
                                    <div class="inner">
                                        <h4>Accessories</h4>
                                        <p>Discover our latest fashion accessories.</p>
                                        <div class="main-border-button">
                                            <a href="products.php">Discover More</a>
                                        </div>
                                    </div>
                                </div>

                                <img src="assets/images/baner-right-image-04.jpg" alt="Accessories">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>


</div>

<!-- MEN SECTION -->

<section class="section" id="men"> <div class="container"> <div class="row"> <div class="col-lg-6"> <div class="section-heading"> <h2>Men's Latest</h2> <span>Details to details is what makes Hexashop different.</span> </div> </div> </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="men-item-carousel">
                <div class="owl-men-item owl-carousel">

                    <?php
                    $menProducts = [
                        ['men-01.jpg', 'Classic Spring', '$120.00'],
                        ['men-02.jpg', 'Air Force 1 X', '$90.00'],
                        ['men-03.jpg', 'Love Nana 20', '$150.00'],
                        ['men-01.jpg', 'Classic Spring', '$120.00']
                    ];

                    foreach ($menProducts as $product):
                    ?>

                    <div class="item">
                        <div class="thumb">
                            <div class="hover-content">
                                <ul>
                                    <li><a href="single-product.php"><i class="fa fa-eye"></i></a></li>
                                    <li><a href="single-product.php"><i class="fa fa-star"></i></a></li>
                                    <li><a href="single-product.php"><i class="fa fa-shopping-cart"></i></a></li>
                                </ul>
                            </div>
                            <img src="assets/images/<?= htmlspecialchars($product[0]) ?>" alt="">
                        </div>

                        <div class="down-content">
                            <h4><?= htmlspecialchars($product[1]) ?></h4>
                            <span><?= htmlspecialchars($product[2]) ?></span>
                            <ul class="stars">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <li><i class="fa fa-star"></i></li>
                                <?php endfor; ?>
                            </ul>
                        </div>
                    </div>

                    <?php endforeach; ?>

                </div>
            </div>
        </div>
    </div>
</div>


</section>

<!-- WOMEN SECTION -->

<section class="section" id="women"> <div class="container"> <div class="row"> <div class="col-lg-6"> <div class="section-heading"> <h2>Women's Latest</h2> <span>Discover our latest women's fashion collection.</span> </div> </div> </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="women-item-carousel">
                <div class="owl-women-item owl-carousel">

                    <?php
                    $womenProducts = [
                        ['women-01.jpg', 'New Green Jacket', '$75.00'],
                        ['women-02.jpg', 'Classic Dress', '$45.00'],
                        ['women-03.jpg', 'Spring Collection', '$130.00'],
                        ['women-01.jpg', 'Classic Spring', '$120.00']
                    ];

                    foreach ($womenProducts as $product):
                    ?>

                    <div class="item">
                        <div class="thumb">
                            <div class="hover-content">
                                <ul>
                                    <li><a href="single-product.php"><i class="fa fa-eye"></i></a></li>
                                    <li><a href="single-product.php"><i class="fa fa-star"></i></a></li>
                                    <li><a href="single-product.php"><i class="fa fa-shopping-cart"></i></a></li>
                                </ul>
                            </div>
                            <img src="assets/images/<?= htmlspecialchars($product[0]) ?>" alt="">
                        </div>

                        <div class="down-content">
                            <h4><?= htmlspecialchars($product[1]) ?></h4>
                            <span><?= htmlspecialchars($product[2]) ?></span>
                            <ul class="stars">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <li><i class="fa fa-star"></i></li>
                                <?php endfor; ?>
                            </ul>
                        </div>
                    </div>

                    <?php endforeach; ?>

                </div>
            </div>
        </div>
    </div>
</div>


</section>

<!-- KIDS SECTION -->

<section class="section" id="kids"> <div class="container"> <div class="row"> <div class="col-lg-6"> <div class="section-heading"> <h2>Kid's Latest</h2> <span>Discover our latest collection for kids.</span> </div> </div> </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="kid-item-carousel">
                <div class="owl-kid-item owl-carousel">

                    <?php
                    $kidsProducts = [
                        ['kid-01.jpg', 'School Collection', '$80.00'],
                        ['kid-02.jpg', 'Summer Cap', '$12.00'],
                        ['kid-03.jpg', 'Classic Kid', '$30.00'],
                        ['kid-01.jpg', 'Classic Spring', '$120.00']
                    ];

                    foreach ($kidsProducts as $product):
                    ?>

                    <div class="item">
                        <div class="thumb">
                            <div class="hover-content">
                                <ul>
                                    <li><a href="single-product.php"><i class="fa fa-eye"></i></a></li>
                                    <li><a href="single-product.php"><i class="fa fa-star"></i></a></li>
                                    <li><a href="single-product.php"><i class="fa fa-shopping-cart"></i></a></li>
                                </ul>
                            </div>
                            <img src="assets/images/<?= htmlspecialchars($product[0]) ?>" alt="">
                        </div>

                        <div class="down-content">
                            <h4><?= htmlspecialchars($product[1]) ?></h4>
                            <span><?= htmlspecialchars($product[2]) ?></span>
                            <ul class="stars">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <li><i class="fa fa-star"></i></li>
                                <?php endfor; ?>
                            </ul>
                        </div>
                    </div>

                    <?php endforeach; ?>

                </div>
            </div>
        </div>
    </div>
</div>


</section>

<!-- EXPLORE SECTION -->

<section class="section" id="explore"> <div class="container"> <div class="row">

        <div class="col-lg-6">
            <div class="left-content">
                <h2>Explore Our Products</h2>

                <span>
                    You are welcome to explore our different collections
                    of clothing and accessories for men, women and kids.
                </span>

                <div class="quote">
                    <i class="fa fa-quote-left"></i>
                    <p>Fashion is a way to express your personality.</p>
                </div>

                <p>
                    Discover our latest products and enjoy an exceptional
                    shopping experience with Hexashop.
                </p>

                <div class="main-border-button">
                    <a href="products.php">Discover More</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="right-content">
                <div class="row">

                    <div class="col-lg-6">
                        <div class="leather">
                            <h4>Leather Bags</h4>
                            <span>Latest Collection</span>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="first-image">
                            <img src="assets/images/explore-image-01.jpg" alt="">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="second-image">
                            <img src="assets/images/explore-image-02.jpg" alt="">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="types">
                            <h4>Different Types</h4>
                            <span>Various Products Available</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>


</section>

<!-- SOCIAL MEDIA -->

<section class="section" id="social"> <div class="container"> <div class="row"> <div class="col-lg-12"> <div class="section-heading"> <h2>Social Media</h2> <span>Follow us to discover our latest fashion trends.</span> </div> </div> </div>

    <div class="row images">

        <?php
        $socialImages = [
            'instagram-01.jpg',
            'instagram-02.jpg',
            'instagram-03.jpg',
            'instagram-04.jpg',
            'instagram-05.jpg',
            'instagram-06.jpg'
        ];

        $socialLabels = ['Fashion', 'New', 'Brand', 'Makeup', 'Leather', 'Bag'];

        foreach ($socialImages as $key => $image):
        ?>

        <div class="col-2">
            <div class="thumb">
                <div class="icon">
                    <a href="https://instagram.com" target="_blank">
                        <h6><?= htmlspecialchars($socialLabels[$key]) ?></h6>
                        <i class="fa fa-instagram"></i>
                    </a>
                </div>
                <img src="assets/images/<?= htmlspecialchars($image) ?>" alt="">
            </div>
        </div>

        <?php endforeach; ?>

    </div>
</div>


</section>

<!-- SUBSCRIBE -->

<div class="subscribe"> <div class="container"> <div class="row">

        <div class="col-lg-8">
            <div class="section-heading">
                <h2>Subscribe To Our Newsletter</h2>
                <span>Subscribe to receive our latest news and exclusive offers.</span>
            </div>

            <form id="subscribe" action="" method="post">
                <div class="row">

                    <div class="col-lg-5">
                        <fieldset>
                            <input name="name" type="text" placeholder="Your Name" required>
                        </fieldset>
                    </div>

                    <div class="col-lg-5">
                        <fieldset>
                            <input name="email" type="email" placeholder="Your Email Address" required>
                        </fieldset>
                    </div>

                    <div class="col-lg-2">
                        <fieldset>
                            <button type="submit" id="form-submit" class="main-dark-button">
                                <i class="fa fa-paper-plane"></i>
                            </button>
                        </fieldset>
                    </div>

                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="row">

                <div class="col-6">
                    <ul>
                        <li>Store Location:<br><span>Antananarivo, Madagascar</span></li>
                        <li>Phone:<br><span>+261 00 000 00</span></li>
                        <li>Office Location:<br><span>Madagascar</span></li>
                    </ul>
                </div>

                <div class="col-6">
                    <ul>
                        <li>Work Hours:<br><span>07:30 AM - 9:30 PM Daily</span></li>
                        <li>Email:<br><span>contact@hexashop.com</span></li>
                        <li>Social Media:<br>
                            <span>
                                <a href="#">Facebook</a>,
                                <a href="#">Instagram</a>
                            </span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

    </div>
</div>


</div>

<!-- FOOTER -->

<footer> <div class="container"> <div class="row">

        <div class="col-lg-3">
            <div class="first-item">

                <div class="logo">
                    <img src="assets/images/white-logo.png" alt="Hexashop">
                </div>

                <ul>
                    <li><a href="#">Antananarivo, Madagascar</a></li>
                    <li><a href="mailto:contact@hexashop.com">contact@hexashop.com</a></li>
                    <li><a href="#">+261 00 000 00</a></li>
                </ul>

            </div>
        </div>

        <div class="col-lg-3">
            <h4>Shopping &amp; Categories</h4>
            <ul>
                <li><a href="#men">Men's Shopping</a></li>
                <li><a href="#women">Women's Shopping</a></li>
                <li><a href="#kids">Kid's Shopping</a></li>
            </ul>
        </div>

        <div class="col-lg-3">
            <h4>Useful Links</h4>
            <ul>
                <li><a href="home.php">Homepage</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </div>

        <div class="col-lg-3">
            <h4>Help &amp; Information</h4>
            <ul>
                <li><a href="#">Help</a></li>
                <li><a href="#">FAQ's</a></li>
                <li><a href="#">Shipping</a></li>
                <li><a href="#">Tracking ID</a></li>
            </ul>
        </div>

        <div class="col-lg-12">
            <div class="under-footer">

                <p>
                    Copyright &copy; <?= date('Y') ?> Hexashop Co., Ltd.
                    All Rights Reserved.
                </p>

                <ul>
                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                    <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                    <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                </ul>

            </div>
        </div>

    </div>
</div>


</footer>

<!-- JAVASCRIPT -->

<script src="assets/js/jquery-2.1.0.min.js"></script>

<script src="assets/js/popper.js"></script>

<script src="assets/js/bootstrap.min.js"></script>

<!-- PLUGINS -->

<script src="assets/js/owl-carousel.js"></script>

<script src="assets/js/accordions.js"></script>

<script src="assets/js/datepicker.js"></script>

<script src="assets/js/scrollreveal.min.js"></script>

<script src="assets/js/waypoints.min.js"></script>

<script src="assets/js/jquery.counterup.min.js"></script>

<script src="assets/js/imgfix.min.js"></script>

<script src="assets/js/slick.js"></script>

<script src="assets/js/lightbox.js"></script>

<script src="assets/js/isotope.js"></script>

<!-- GLOBAL INIT -->

<script src="assets/js/custom.js"></script>

<script> $(function() { var selectedClass = ""; $("p").click(function() { selectedClass = $(this).attr("data-rel"); $("#portfolio").fadeTo(50, 0.1); $("#portfolio div").not("." + selectedClass).fadeOut(); setTimeout(function() { $("." + selectedClass).fadeIn(); $("#portfolio").fadeTo(50, 1); }, 500); }); }); </script>

</body> </html>
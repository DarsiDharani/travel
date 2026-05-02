<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>

    <!--swiper css link -->
    <link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>


    <!--font awesome cdn link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
   

    <!-- custom css file link-->
    <link rel="stylesheet" href="style.css">
</head>
    <section class="header">
        <a href="home.php" class="logo">Travel</a>
        <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="package.php">Packages</a>
            <a href="book.php">Book</a>
            <button class="btn1" id="signin-btn">Sign In</button>
            <button class="btn1" id="signup-btn">Sign Up</button>
        </nav>
        <div id="menu-btn" class="fas fa-bars"></div>
    </section>
    <!-- Header section ends -->

    <!-- Sign-in form -->
    <div class="form-overlay" id="signin-form">
        <div class="form-container">
            <span class="close-btn" id="close-signin">&times;</span>
            <form method="post" action="sign.php">
                <h3 align="center">Sign In</h3>
                <label for="signin-email">Email:</label>
                <input type="email" id="signin-email" name="email" placeholder="Enter your email">
                <label for="signin-password">Password:</label>
                <input type="password" id="signin-password" name="password" placeholder="Enter your password">
                <input type="submit" name="submit" class="subt" value="Submit">
            </form>
        </div>
    </div>

    <!-- Sign-up form -->
    <div class="form-overlay" id="signup-form">
        <div class="form-container">
            <span class="close-btn" id="close-signup">&times;</span>
            <form method="post" action="sign.php">
                <h3 align="center">Sign Up</h3>
                <label for="signup-email">Email:</label>
                <input type="email" id="signup-email" name="email" placeholder="Enter your email">
                <label for="signup-name">Name:</label>
                <input type="text" id="signup-name" name="name" placeholder="Enter your name">
                <label for="signup-password">Password:</label>
                <input type="password" id="signup-password" name="password" placeholder="Enter your password">
                <input type="submit" name="submit" class="subt" value="Submit">
            </form>
        </div>
    </div>

    <!--header section ends -->
    <!--home section starts-->
    <section class="home">
        <div class="swiper home-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide slide" style="background:url(images/img-10.jpg) no-repeat;background-size:cover">
                    <div class="content">
                        <span>explore,discover,travel</span>
                        <h3>travel around the world</h3>
                        <a href="package.php" class="btn">discover more</a>
                    </div>
                </div>
                <div class="swiper-slide slide" style="background:url(images/slide-2.jpg) no-repeat;background-size:cover ">
                    <div class="content">
                        <span>explore,discover,travel</span>
                        <h3>discover new places</h3>
                        <a href="package.php" class="btn">discover more</a>
                    </div>
                </div>
                <div class="swiper-slide slide" style="background:url(images/img-6.jpg) no-repeat;background-size:cover ">
                    <div class="content">
                        <span>explore,discover,travel</span>
                        <h3>make your travel worth</h3>
                        <a href="package.php" class="btn">discover more</a>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <!--home section starts-->


    <!--services section starts -->
    <section class="services">
        <h1 class="heading-title">our services</h1>
        <div class="box-container">
            <div class="box">
                <img src="images/icon-1.jpg">
                <h3>adventure</h3>
            </div>
            <div class="box">
                <img src="images/icon2.jpg">
                <h3>tour guide</h3>
            </div>
            <div class="box">
                <img src="images/icon3.jpg">
                <h3>trekking</h3>
            </div>
            <div class="box">
                <img src="images/icon4.jpg">
                <h3>camp fire</h3>
            </div>
            <div class="box">
                <img src="images/icon-5.jpg">
                <h3>off road</h3>
            </div>
            <div class="box">
                <img src="images/icon-6.jpg">
                <h3>camping</h3>
            </div>
        </div>

    </section>

    <!--services section ends -->

    <!-- home about section starts-->

    <section class="home-about">
        <div class="image">
            <img src="images/about-img.jpg">
        </div>
        <div class="content">
            <h3>about us</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore iste ex ad omnis commodi iusto 
                voluptatum facere, molestiae asperiores ea cum esse expedita nisi enim dicta atque quam eligendi voluptate!</p>
                <a href="about.php" class="btn">read more</a>
        </div>
    </section>

    <!-- home about section starts-->

    <!--home packages section starts-->

    <section class="home-packages">
        <h1 class="heading-t">our packages</h1>
        <div class="box-container">
            <div class="box">
                <div class="image">
                    <img src="images/img-1.jpg">
                </div>
                <div class="content">
                    <h3>adventure &tour</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sequi illo nulla!</p>
                    <a href="book.php" class="btn">book now</a>
                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="images/img-2.jpg">
                </div>
                <div class="content">
                    <h3>adventure &tour</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sequi illo nulla!</p>
                    <a href="book.php" class="btn">book now</a>
                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="images/img-3.jpg">
                </div>
                <div class="content">
                    <h3>adventure &tour</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sequi illo nulla!</p>
                    <a href="book.php" class="btn">book now</a>
                </div>
            </div>
        </div>
        <div class="load-more"><a href="package.php" class="btn">load more</a></div>
    </section>


     <!--home packages section ends-->
    
     <!--home offer section starts-->

        <section class="home-offer">
            <div class="content">
                <h3>upto 50% off</h3>
                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Reiciendis deleniti voluptates ab earum a enim, magni, consectetur velit expedita delectus rem ullam necessitatibus! 
                    Voluptatum corrupti tenetur laborum, officiis sed officia.</p>
                <a href="book.php" class="btn">book now</a>
            </div>
        </section>

     <!--home offer section ends-->


  
    <!-- footer section starts-->
    <section class="footer">
        <div class="box-container">
            <div class="box">
                <h3>quick links</h3>
                <a href="home.php"><i class="fas fa-angle-right"></i>Home</a>
                <a href="about.php"><i class="fas fa-angle-right"></i>About</a>
                <a href="packages.php"><i class="fas fa-angle-right"></i>packages</a>
                <a href="book.php"><i class="fas fa-angle-right"></i>book</a>
            </div>
            <div class="box">
                <h3>extra links</h3>
                <a href="#"><i class="fas fa-angle-right"></i>ask questions</a>
                <a href="#"><i class="fas fa-angle-right"></i>About us</a>
                <a href="#"><i class="fas fa-angle-right"></i>privacy policy</a>
                <a href="#"><i class="fas fa-angle-right"></i>terms of use</a>
            </div>
            <div class="box">
                <h3>contack info</h3>
                <a href="#"><i class="fas fa-phone"></i>+123-456-7890</a>
                <a href="#"><i class="fas fa-phone"></i>+111 22 333</a>
                <a href="#"><i class="fas fa-envelope"></i>dharanidarisi@gmail.com</a>
                <a href="#"><i class="fas fa-map"></i>mumbai,India -400104</a>
            </div>
            <div class="box">
                <h3>Follow us</h3>
                <a href="#"><i class="fab fa-facebook"></i> facebook</a>
                <a href="#"><i class="fab fa-twitter"></i> twitter</a>
                <a href="#"><i class="fab fa-instagram"></i> instagram</a>
                <a href="#"><i class="fab fa-linkedin"></i> linkedin</a>
            </div>
        </div>
        <div class="credit">created by <span>dharanidarisi</span> |all rights reserved!</div>
    </section>
<!--swiper js link-->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!-- custom js file link-->
<script src="script.js"></script>
</body>
</html>
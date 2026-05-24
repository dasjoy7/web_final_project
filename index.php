<?php
require_once 'config.php';
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="top-bar py-2 text-white">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <i class="fa-solid fa-phone me-2"></i> +880 12345678
            </div>
            <div class="d-flex gap-3">
                <a href="#" class="text-white"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="text-white"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="text-white"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="#" class="text-white"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" class="text-white"><i class="fa-solid fa-blog"></i></a>
            </div>
        </div>
    </div>

    <header class="bg-white py-3 border-bottom">
    <div class="container">
        <div class="row align-items-center gy-3">
            
            <div class="col-6 col-md-2">
                <div class="rounded-circle bg-secondary-subtle" style="width: 55px; height: 55px;"></div>
            </div>
            
            <div class="col-12 col-md-6 order-3 order-md-2">
                <div class="position-relative">
                    <input type="text" class="form-control rounded-pill border-0 search-input ps-4 pe-5 py-2.5" placeholder="Search Books">
                    <span class="position-absolute end-0 top-50 translate-middle-y me-4 text-muted">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                </div>
            </div>

            <div class="col-6 col-md-4 order-2 order-md-3 text-end header-utils">
                <a href="account.php" class="text-decoration-none text-uppercase fw-bold me-3">
                    <i class="fa-regular fa-user me-1"></i> Account
                </a>
                <a href="cart.php" class="text-decoration-none text-uppercase fw-bold me-3">
                    <i class="fa-solid fa-basket-shopping me-1"></i> Cart
                </a>
                <a href="#" class="text-decoration-none text-uppercase fw-bold">
                    <i class="fa-regular fa-heart me-1"></i> Wishlist
                </a>

                <!-- Theme toggle -->
                <button id="themeToggle" class="btn btn-sm btn-outline-secondary ms-2 me-2" title="Toggle light / dark mode" aria-label="Toggle theme">
                    <i id="themeIcon" class="fa-solid fa-moon"></i>
                </button>

                <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                    <a href="logout.php" class="text-decoration-none text-danger ms-3 align-middle" title="Sign Out" onclick="return confirm('Are you sure you want to log out?');" style="transition: 0.2s;">
                        <i class="fa-solid fa-right-from-bracket fs-5"></i>
                    </a>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</header>

    <div class="navbar-wrapper">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-2">
        <div class="container">
            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#bookstoreNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-center" id="bookstoreNav">
                <ul class="navbar-nav gap-lg-3 text-center">
                    <li class="nav-item">
                        <a class="nav-link active-nav fw-bold text-uppercase" href="#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-uppercase" href="#categories">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-uppercase" href="#new-releases">New Release</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-uppercase" href="#blogs">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-uppercase" href="#footer">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>

    <section class="hero-section py-5" id="hero">
        <div class="container">
            <div class="row align-items-center gy-5">
                
                <div class="col-12 col-md-6 order-2 order-md-1">
                    <h1 class="hero-title mb-3">Ipsum Dolor Si</h1>
                    <p class="hero-text mb-4">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eu feugiat amet, libero ipsum enim pharetra hac. Urna commodo, lacus ut magna velit eleifend. Amet, quis urna, a eu.
                    </p>
                    <button class="btn btn-hero-outline text-uppercase mb-5" id="readMoreBtn">
                        Read More <i class="fa-solid fa-arrow-right ms-2 align-middle"></i>
                    </button>

                    <div class="d-flex align-items-center gap-2 dot-container justify-content-start">
                        <span class="dot-indicator active" data-slide="0"></span>
                        <span class="dot-indicator" data-slide="1"></span>
                        <span class="dot-indicator" data-slide="2"></span>
                        <span class="dot-indicator" data-slide="3"></span>
                    </div>
                </div>

                <div class="col-12 col-md-6 order-1 order-md-2 text-center">
                    <img src="assets/home.png" alt="Book Collage Display" class="img-fluid unique-collage-img">
                </div>

            </div>
        </div>
    </section>



    <section class="categories-section py-5" id="categories">
        <div class="container">
            
            <div class="row align-items-end gy-3 mb-5">
                <div class="col-12 col-md-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="orange-line"></span>
                        <span class="category-badge-text text-uppercase">Categories</span>
                    </div>
                    <h2>Explore our Top Categories</h2>
                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-nav-circle" aria-label="Previous categories">
                            <i class="fa-solid fa-arrow-left"></i>
                        </button>
                        <button class="btn btn-nav-circle active-btn" aria-label="Next categories">
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
                <div class="col-12 col-md-7">
                    <p class="categories-desc mb-0">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eu feugiat amet, libero ipsum enim pharetra hac. Urna commodo, lacus ut magna velit eleifend. Amet, quis urna, a eu.Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eu feugiat amet, libero ipsum lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eu feugiat amet, libero ipsum..
                    </p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <?php
                try {
                    $stmt = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC LIMIT 3");
                    $cats = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (Exception $e) {
                    $cats = [];
                }

                if (empty($cats)):
                ?>
                <div class="col-12">
                    <p class="text-muted">No categories available yet.</p>
                </div>
                <?php else:
                    foreach ($cats as $cat): ?>
                <div class="col-12 col-md-4">
                    <div class="card category-card text-center">
                        <img src="<?php echo !empty($cat['image_path']) ? htmlspecialchars($cat['image_path']) : 'assets/catagory/1.png'; ?>" alt="<?php echo htmlspecialchars($cat['name']); ?>" class="card-img-top mb-3">
                        <div class="card-body p-0">
                            <h3 class="mb-2"><?php echo htmlspecialchars($cat['name']); ?></h3>
                            <p class="mx-auto px-2"><?php echo nl2br(htmlspecialchars($cat['description'])); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; endif; ?>

            </div>

            <div class="text-center">
                <a href="categories.php" class="btn btn-view-more text-uppercase">View More <i class="fa-solid fa-arrow-right ms-2 align-middle"></i></a>
            </div>

        </div>
    </section>



    <section class="ebook-section border-top">
        <div class="container-fluid p-0">
            <div class="row g-0 align-items-center">
                
                <div class="col-12 col-md-6 py-5">
                    <div style="max-width: 580px; margin-left: auto; padding: 0 2rem;" class="mx-md-auto ps-lg-5">
                        
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="orange-line"></span>
                            <span class="category-badge-text text-uppercase">Ebook</span>
                        </div>
                        
                        <h2 class="mb-4">Access, Read, Practice & Engage with Digital Content (eBook)</h2>
                        
                        <p class="ebook-text mb-4">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eu feugiat amet, libero ipsum enim pharetra hac. Urna commodo, lacus ut magna velit eleifend. Amet, quis urna, a eu.Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </p>
                        
                        <form action="#" method="POST" class="cta-form-container d-flex">
                            <input type="email" class="form-control cta-input rounded-0 py-3" placeholder="Enter Your Email Address" required>
                            <button type="submit" class="btn btn-cta-submit rounded-0">Login</button>
                        </form>

                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <img src="assets/lady.png" alt="Person holding a stack of digital content books" class="img-fluid ebook-img">
                </div>

            </div>
        </div>
    </section>


    <section class="new-release-section py-5" id="new-releases">
        <div class="container">
            
            <div class="text-center mb-5">
                <span class="sub-title-text text-uppercase d-block mb-1">Some Quality Items</span>
                <h2>New Release Books</h2>
            </div>

            <div class="scroll-container-row g-4" id="newReleaseTrack">
                <?php
                try {
                    $stmt = $pdo->query("SELECT b.*, c.name AS category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id ORDER BY b.created_at DESC LIMIT 8");
                    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (Exception $e) {
                    $books = [];
                }

                if (empty($books)):
                ?>
                <div class="col-12">
                    <p class="text-muted">No books available yet.</p>
                </div>
                <?php else:
                    foreach ($books as $book): ?>
                <div class="scroll-item-col px-2">
                    <div class="book-card">
                        <div class="book-img-container">
                            <img src="<?php echo !empty($book['image_path']) ? htmlspecialchars($book['image_path']) : 'assets/books/1.png'; ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                            <div class="add-cart-overlay">
                                <form method="post" action="add_to_cart.php">
                                    <input type="hidden" name="book_id" value="<?php echo (int)$book['id']; ?>">
                                    <button type="submit" class="btn btn-add-cart">Add To Cart</button>
                                </form>
                            </div>
                        </div>
                        <h3 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h3>
                        <p class="book-author"><?php echo htmlspecialchars($book['author']); ?></p>
                        <div class="book-price">$ <?php echo number_format($book['price'],2); ?></div>
                    </div>
                </div>
                <?php endforeach; endif; ?>

            </div>

            <div class="row align-items-center mt-4 gy-3">
                <div class="col-12 col-md-4 offset-md-4 text-center">
                    <div class="d-flex align-items-center gap-2 justify-content-center item-dot-container">
                        <span class="dot-indicator active" data-page="0"></span>
                        <span class="dot-indicator" data-page="1"></span>
                    </div>
                </div>
                <div class="col-12 col-md-4 text-center text-md-end">
                    <a href="books.php" class="text-decoration-none text-uppercase link-view-all small">
                        View All Products <i class="fa-solid fa-arrow-right ms-1 align-middle"></i>
                    </a>
                </div>
            </div>

        </div>
    </section>


    <section class="featured-section py-5 border-top">
        <div class="container py-4">
            <div class="row align-items-center gy-5">
                
                <div class="col-12 col-md-6 text-center">
                    <img src="assets/featured.png" alt="Featured Book - Birds Gonna Be Happy Cover Art" class="img-fluid featured-book-shadow" style="max-height: 480px;">
                </div>

                <div class="col-12 col-md-6">
                    <h2 class="featured-label mb-0">Featured Book</h2>
                    
                    <div class="orange-divider"></div>
                    
                    <span class="featured-author d-block mb-2">By Timbur Hood</span>
                    <h3 class="featured-title mb-3">Birds Gonna Be Happy</h3>
                    
                    <p class="featured-desc mb-4">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eu feugiat amet, libero ipsum enim pharetra hac. Urna commodo, lacus ut magna velit eleifend.
                    </p>
                    
                    <div class="featured-price mb-4">$ 45.00</div>
                    
                    <button class="btn btn-featured-more text-uppercase">
                        View More <i class="fa-solid fa-arrow-right ms-2 align-middle"></i>
                    </button>
                </div>

            </div>
        </div>
    </section>



    <section class="deal-section py-5">
        <div class="container">
            <div class="deal-container-card">
                <div class="row align-items-center gy-5">
                    
                    <div class="col-12 col-md-6 order-2 order-md-1">
                        
                        <h2 class="mb-3">All books are 50% off now!<br>Don't miss such a deal!</h2>
                        
                        <p class="deal-desc mb-4">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eu feugiat amet, libero ipsum enim pharetra hac.
                        </p>
                        
                        <div class="d-flex align-items-center gap-4 mb-5 countdown-row justify-content-start">
                            <div class="countdown-block">
                                <div class="countdown-digits" id="dealDays">768</div>
                                <div class="countdown-label">Days</div>
                            </div>
                            <div class="countdown-block">
                                <div class="countdown-digits" id="dealHours">01</div>
                                <div class="countdown-label">Hour</div>
                            </div>
                            <div class="countdown-block">
                                <div class="countdown-digits" id="dealMints">27</div>
                                <div class="countdown-label">Mint</div>
                            </div>
                            <div class="countdown-block">
                                <div class="countdown-digits" id="dealSecs">55</div>
                                <div class="countdown-label">Sec</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 justify-content-start deal-dot-container">
                            <span class="dot-indicator active" data-slide="0"></span>
                            <span class="dot-indicator" data-slide="1"></span>
                            <span class="dot-indicator" data-slide="2"></span>
                            <span class="dot-indicator" data-slide="3"></span>
                        </div>

                    </div>

                    <div class="col-12 col-md-6 order-1 order-md-2 text-center">
                        <img src="assets/slope.png" alt="Stacked book pile promotion collection display banner" class="img-fluid deal-book-stack-img">
                    </div>

                </div>
            </div>
        </div>
    </section>



    <section class="newsletter-section py-5 border-top">
        <div class="container py-4">
            <div class="row align-items-center gy-4">
                
                <div class="col-12 col-md-5">
                    <h2 class="newsletter-title mb-0">Subscribe To<br>Our Newsletter</h2>
                </div>

                <div class="col-12 col-md-7">
                    <p class="newsletter-desc mb-4">
                        Sed eu feugiat amet, libero ipsum enim pharetra hac dolor sit amet, consectetur. Elit adipiscing enim pharetra hac.
                    </p>
                    
                    <form action="#" method="POST" class="newsletter-form">
                        <input type="email" class="form-control newsletter-input" placeholder="Enter Your Email Addresss Here" required>
                        <button type="submit" class="btn btn-newsletter-send">
                            Send <i class="fa-solid fa-paper-plane ms-1 align-middle"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>


    <section id="blogs" class="blog-section py-5">
        <div class="container py-4">
            
            <h2 class="text-center section-title mb-5">Read our many blogs</h2>
            
            <div class="row g-4">
                <?php
                try {
                    $stmt = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC LIMIT 4");
                    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (Exception $e) {
                    $blogs = [];
                }

                if (empty($blogs)):
                ?>
                <div class="col-12">
                    <p class="text-muted">No blog posts yet.</p>
                </div>
                <?php else:
                    foreach ($blogs as $b): ?>
                <div class="col-12 col-md-6">
                    <div class="blog-card">
                        <img src="<?php echo !empty($b['image_path'])?htmlspecialchars($b['image_path']):'assets/blogs/1.png'; ?>" alt="<?php echo htmlspecialchars($b['title']); ?>" class="img-fluid blog-img">
                        <div class="blog-overlay">
                            <h3 class="blog-title mb-2"><?php echo htmlspecialchars($b['title']); ?></h3>
                            <p class="blog-excerpt mb-0"><?php echo nl2br(htmlspecialchars(substr($b['content'],0,140))); ?>...</p>
                        </div>
                        <div class="read-more-container">
                            <a href="blog_details.php?id=<?php echo (int)$b['id']; ?>" class="btn read-more-btn">Read more</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; endif; ?>

            </div>
        </div>
    </section>


    <footer class="main-footer pt-5 pb-4 border-top" id="footer">
        <div class="container">
            <div class="row gy-5 mb-5">
                
                <div class="col-12 col-md-4">
                    <img src="assets/logo.png" alt="Company branding placeholder profile logo" class="img-fluid mb-3" style="max-height: 50px;">
                    <p class="footer-brand-text mb-4">
                        Nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                    </p>
                    <div class="d-flex align-items-center gap-3 footer-social-row justify-content-start">
                        <a href="#" class="footer-social-link"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="footer-social-link"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" class="footer-social-link"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="footer-social-link"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3 offset-md-1">
                    <h4 class="footer-heading mb-4">Company</h4>
                    <div class="d-flex flex-column gap-3 footer-links-list">
                        <a href="#" class="text-decoration-none">Home</a>
                        <a href="#" class="text-decoration-none">About Us</a>
                        <a href="#" class="text-decoration-none">Books</a>
                        <a href="#" class="text-decoration-none">Ebooks</a>
                        <a href="#" class="text-decoration-none">New Release</a>
                        <a href="#" class="text-decoration-none">Contact Us</a>
                        <a href="#" class="text-decoration-none">Blog</a>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4">
                    <h4 class="footer-heading mb-4">Latest News</h4>
                    <div class="d-flex flex-column gap-4">
                        
                        <a href="#" class="text-decoration-none news-feed-item">
                            <img src="assets/news1.png" alt="Discussion workflow review workspace thumbnail" class="news-thumb-img">
                            <div>
                                <h5 class="news-feed-title mb-1">Nostrud exercitation</h5>
                                <p class="news-feed-desc mb-1">Nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                                <span class="news-feed-date"><i class="fa-regular fa-calendar me-1"></i> 15 April 2022</span>
                            </div>
                        </a>

                        <a href="#" class="text-decoration-none news-feed-item">
                            <img src="assets/news2.png" alt="Collaborative whiteboard strategy thumbnail" class="news-thumb-img">
                            <div>
                                <h5 class="news-feed-title mb-1">Nostrud exercitation</h5>
                                <p class="news-feed-desc mb-1">Nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                                <span class="news-feed-date"><i class="fa-regular fa-calendar me-1"></i> 15 April 2022</span>
                            </div>
                        </a>

                    </div>
                </div>

            </div>

            <hr class="text-muted opacity-20 my-4">

            <div class="row align-items-center gy-3 footer-bottom-ribbon text-center text-md-start small">
                <div class="col-12 col-md-6">
                    &copy; 2022 Arihant. All Rights Reserved.
                </div>
                <div class="col-12 col-md-6 text-md-end footer-legal-links">
                    <a href="#" class="text-decoration-none">Privacy</a>
                    <span class="mx-2 text-muted">|</span>
                    <a href="#" class="text-decoration-none">Terms of Service</a>
                </div>
            </div>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photobooth - Our Services</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="img/logo.png" alt="Logo" width="40" height="40" class="me-2 rounded-circle border border-light">
                <span class="fw-bold">Snap & Joy Photobooth</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home Page</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link active" href="services.php">Our Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1 py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-dark">Our Packages</h1>
                <p class="lead text-muted">Choose the perfect photobooth package for your special moment</p>
            </div>
            
            <div class="row g-4 justify-content-center">
                <!-- Package 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm transition-transform">
                        <div class="card-header bg-secondary text-white text-center py-3">
                            <h4 class="my-0 fw-normal">Basic Snap</h4>
                        </div>
                        <div class="card-body bg-white text-center d-flex flex-column">
                            <h1 class="card-title pricing-card-title h3">Rp 1.500.000<small class="text-muted fw-light">/2 hours</small></h1>
                            <ul class="list-unstyled mt-3 mb-4 text-start">
                                <li class="py-2 border-bottom text-muted">✔️ Unlimited Prints (2x6)</li>
                                <li class="py-2 border-bottom text-muted">✔️ Standard Backdrop</li>
                                <li class="py-2 border-bottom text-muted">✔️ Fun Props Set</li>
                                <li class="py-2 text-muted">✔️ Online Gallery</li>
                            </ul>
                            <button type="button" class="w-100 btn btn-lg btn-outline-dark mt-auto">Choose Basic</button>
                        </div>
                    </div>
                </div>
                <!-- Package 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-warning shadow border-2">
                        <div class="card-header bg-warning text-dark text-center py-3 position-relative">
                            <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-dark text-warning border border-warning px-3 py-2 shadow-sm">Most Popular</span>
                            <h4 class="my-0 fw-bold mt-2">Premium Joy</h4>
                        </div>
                        <div class="card-body bg-white text-center d-flex flex-column">
                            <h1 class="card-title pricing-card-title h3">Rp 2.500.000<small class="text-muted fw-light">/4 hours</small></h1>
                            <ul class="list-unstyled mt-3 mb-4 text-start">
                                <li class="py-2 border-bottom text-dark fw-medium">✔️ Unlimited Premium Prints (4x6)</li>
                                <li class="py-2 border-bottom text-dark fw-medium">✔️ Custom Premium Backdrop</li>
                                <li class="py-2 border-bottom text-dark fw-medium">✔️ Themed High-End Props</li>
                                <li class="py-2 border-bottom text-dark fw-medium">✔️ Boomerang & GIF Creation</li>
                                <li class="py-2 text-dark fw-medium">✔️ Scrapbook Station</li>
                            </ul>
                            <button type="button" class="w-100 btn btn-lg btn-warning text-dark fw-bold mt-auto shadow-sm">Choose Premium</button>
                        </div>
                    </div>
                </div>
                <!-- Package 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header bg-dark text-warning text-center py-3">
                            <h4 class="my-0 fw-normal">Wedding VIP</h4>
                        </div>
                        <div class="card-body bg-white text-center d-flex flex-column">
                            <h1 class="card-title pricing-card-title h3">Rp 4.000.000<small class="text-muted fw-light">/6 hours</small></h1>
                            <ul class="list-unstyled mt-3 mb-4 text-start">
                                <li class="py-2 border-bottom text-muted">✔️ Everything in Premium</li>
                                <li class="py-2 border-bottom text-muted">✔️ 360 Video Booth Included</li>
                                <li class="py-2 border-bottom text-muted">✔️ Custom Photo Template Design</li>
                                <li class="py-2 border-bottom text-muted">✔️ Instant Social Media Sharing Kiosk</li>
                                <li class="py-2 text-muted">✔️ Idle Time (1 hour free)</li>
                            </ul>
                            <button type="button" class="w-100 btn btn-lg btn-outline-dark mt-auto">Choose VIP</button>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-auto">
        <div class="container">
            <p class="mb-0">&copy; 2026 Snap & Joy Photobooth. All Rights Reserved.</p>
            <small class="text-white-50">Laravel Assignment Templates</small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
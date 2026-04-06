<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photobooth - Contact Us</title>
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
                    <li class="nav-item"><a class="nav-link" href="services.php">Our Services</a></li>
                    <li class="nav-item"><a class="nav-link active" href="contact.php">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1 py-5">
        <div class="container">
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-lg">
                        <div class="card-header bg-dark text-warning border-bottom border-warning border-3 text-center py-4">
                            <h2 class="mb-0 fw-bold">Get In Touch</h2>
                            <p class="mb-0 text-white-50">Have a question or want to book? Send us a message!</p>
                        </div>
                        <div class="card-body p-4 p-md-5 bg-white">
                            <!-- Needs to be converted to Laravel form by students -->
                            <form action="#" method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control focus-ring" id="nameInput" placeholder="John Doe" required>
                                            <label for="nameInput">Full Name</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="email" class="form-control focus-ring" id="emailInput" placeholder="name@example.com" required>
                                            <label for="emailInput">Email Address</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <select class="form-select focus-ring" id="packageSelect" aria-label="Select Package">
                                                <option selected disabled>Select a package (Optional)</option>
                                                <option value="1">Basic Snap</option>
                                                <option value="2">Premium Joy</option>
                                                <option value="3">Wedding VIP</option>
                                            </select>
                                            <label for="packageSelect">Interested Package</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-4">
                                            <textarea class="form-control focus-ring" placeholder="Leave a message here" id="messageInput" style="height: 150px" required></textarea>
                                            <label for="messageInput">Your Message & Event Details</label>
                                        </div>
                                    </div>
                                    <div class="col-12 text-center">
                                        <button type="submit" class="btn btn-warning text-dark fw-bold btn-lg w-100 rounded-pill shadow-sm">Send Message</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Info Blocks below form via simple fade-in -->
            <div class="row g-4 mt-5 text-center">
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded shadow-sm border-top border-warning border-3 h-100">
                        <h5 class="fw-bold text-dark mb-2">Email Us</h5>
                        <p class="text-muted mb-0">halo@snapandjoy.co.id</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded shadow-sm border-top border-warning border-3 h-100">
                        <h5 class="fw-bold text-dark mb-2">Call/WhatsApp</h5>
                        <p class="text-muted mb-0">+62 812-3456-7890</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded shadow-sm border-top border-warning border-3 h-100">
                        <h5 class="fw-bold text-dark mb-2">Address</h5>
                        <p class="text-muted mb-0">Jl. Tunjungan No. 1, Surabaya, Jawa Timur</p>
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
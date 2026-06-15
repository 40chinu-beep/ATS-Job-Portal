<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <title>ATS Job Application System</title>
</head>
<body>

    <?php include 'footer.php'; ?>
    <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="images/ATS Logo.png" width="80" alt="Logo">
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="jobs.html">Find Jobs</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Employers</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Working Sectors</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Resources</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <a href="#" class="btn btn-primary px-4 rounded-pill btn-primary-gradient border-0">Login</a>
                    <a href="#" class="btn btn-primary px-4 rounded-pill btn-primary-gradient border-0">Post Job</a>
                    <a href="#" class="btn btn-danger px-4 rounded-pill border-0">Contact Us</a>
                </div>

                <div class="modal fade" id="navSearchModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
                            <div class="modal-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold m-0 text-dark">Find Your Dream Job</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="search-box-modal p-2 border rounded-pill bg-white d-flex align-items-center justify-content-between">
                                    <div class="d-flex w-100 align-items-center g-2">
                                        <input type="text" class="form-control border-0 bg-transparent px-3" placeholder="Job title, keywords...">
                                        <div class="vr mx-2 text-muted d-none d-md-block" style="height: 30px;"></div>
                                        <input type="text" class="form-control border-0 bg-transparent px-3 d-none d-md-block" placeholder="Location or Remote">
                                    </div>
                                    <button class="btn btn-primary-gradient border-0 text-white fw-bold rounded-pill px-4 py-2 shadow-sm ms-2">
                                        Search
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero-section d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="badge bg-white text-primary mb-3 shadow-sm px-3 py-2 border border-light rounded-pill">
                       <p class="m-0 fw-bold small">Welcome To ATS</p> 
                    </span>
                    <h1 class="display-3 fw-bold tracking-tight">
                        Find The Right Job.
                        <span class="text-primary-gradient d-block">Build Your Future.</span>
                    </h1>
                    <p class="lead text-muted mt-4">
                        Discover thousands of job opportunities from top companies and grow your career.
                    </p>
                    
                    <div class="search-box mt-5">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <div class="input-group px-2">
                                    <input type="text" class="form-control border-0 bg-transparent" placeholder="Job title, keywords...">
                                </div>
                            </div>
                            <div class="col-md-4 border-start-md">
                                <div class="input-group px-2">
                                    <input type="text" class="form-control border-0 bg-transparent" placeholder="Location or Remote">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-primary-gradient btn-lg w-100 border-0 text-white fw-bold rounded-pill shadow-sm">
                                    Search Jobs
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <img src="images/hero.jpeg" class="img-fluid hero-image animate-float" alt="Hero">
                </div>
            </div>
        </div>
    </section>

    <section class="clients-section">
        <div class="container text-center">
            <h2 class="section-main-title mb-3">When Big Brands Bet on Us, They Know We Deliver</h2>
            <p class="section-desc mx-auto mb-5 text-muted">
                From startups seeking their first sales team to industry giants managing nationwide operations, our clients trust us because we understand people, process, and performance. Brands like Ola, Zepto, SBI, Justdial, and D-Mart continue to rely on us.
            </p>
            <div class="row justify-content-center align-items-center g-4 mt-4 brand-row">
                <div class="col-6 col-md-2"><img src="images/cms.png" class="img-fluid brand-img" alt="CMS"></div>
                <div class="col-6 col-md-2"><img src="images/delhivery.png" class="img-fluid brand-img" alt="Delhivery"></div>
                <div class="col-6 col-md-2"><img src="images/flipkart.png" class="img-fluid brand-img" alt="Flipkart"></div>
                <div class="col-6 col-md-2"><img src="images/justdial.png" class="img-fluid brand-img" alt="Justdial"></div>
                <div class="col-6 col-md-2"><img src="images/paytm.png" class="img-fluid brand-img" alt="Paytm"></div>
            </div>
        </div>
    </section>

    <section class="categories-section">
        <div class="container text-center">
            <h2 class="section-title">Browse Jobs By Category</h2>
            <p class="section-subtitle">Explore top job categories and find the perfect role for you.</p>

            <div class="category-grid">
                <div class="category-card">
                    <div class="icon-wrapper dev-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                    </div>
                    <h3 class="category-name">Development</h3>
                    <span class="job-count">12,540 Jobs</span>
                </div>
                <div class="category-card">
                    <div class="icon-wrapper mkt-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5h8a2 2 0 0 1 2 2 v10a2 2 0 0 1-2 2h-8"></path><path d="M3 7V5a2 2 0 0 1 2-2h2"></path><path d="M3 11h4"></path><path d="M3 15h4"></path><path d="M3 19h2a2 2 0 0 0 2-2v-2"></path></svg>
                    </div>
                    <h3 class="category-name">Marketing</h3>
                    <span class="job-count">8,230 Jobs</span>
                </div>
                <div class="category-card">
                    <div class="icon-wrapper sales-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    </div>
                    <h3 class="category-name">Sales</h3>
                    <span class="job-count">6,870 Jobs</span>
                </div>
                <div class="category-card">
                    <div class="icon-wrapper hr-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                    <h3 class="category-name">Human Resource</h3>
                    <span class="job-count">4,530 Jobs</span>
                </div>
                <div class="category-card">
                    <div class="icon-wrapper design-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                    </div>
                    <h3 class="category-name">Design</h3>
                    <span class="job-count">3,980 Jobs</span>
                </div>
                <div class="category-card">
                    <div class="icon-wrapper support-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
                    </div>
                    <h3 class="category-name">Customer Support</h3>
                    <span class="job-count">5,270 Jobs</span>
                </div>
            </div>

            <a href="#" class="view-all-btn mt-2">
                View All Categories 
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>
    </section>

    <section class="stats-section py-5">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-6 col-md-3">
                    <div class="stats-card">
                        <h2>50K+</h2>
                        <p class="mb-0">Job Opportunities</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stats-card">
                        <h2>10K+</h2>
                        <p class="mb-0">Employers</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stats-card">
                        <h2>100K+</h2>
                        <p class="mb-0">Candidates</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stats-card">
                        <h2>98%</h2>
                        <p class="mb-0">Success Rate</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="why-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Why Choose ATS?</h2>
                <p class="text-muted">We provide custom recruitment frameworks that fit your operational needs.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="why-card">
                        <div class="why-icon">✓</div>
                        <h4>Domain Experts</h4>
                        <p class="text-muted card-p">
                            Our team includes specialists for each hiring vertical—Sales, Delivery, Retail, BFSI, Telecalling, and more.
                        </p>
                        <a href="#" class="why-link">Hire Smarter, Not Broader &rarr;</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="why-card active">
                        <div class="why-icon text-white">✓</div>
                        <h4>PAN-India Recruiters</h4>
                        <p class="card-p">
                            Local recruiters with local insights, ensuring relevant hires for every region and city.
                        </p>
                        <a href="#" class="why-link text-white">We Know Your Market &rarr;</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="why-card">
                        <div class="why-icon">⚡</div>
                        <h4>Speed & Precision</h4>
                        <p class="text-muted card-p">
                            We don't just hire fast—we hire right. Our team balances speed with accuracy using filters honed over 8+ years.
                        </p>
                        <a href="#" class="why-link">Quality Hires, Delivered Fast &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="main-footer">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <img src="images/ATS Logo.png" class="footer-logo" alt="Logo">
                    <p class="footer-text text-secondary mt-3">
                        ATS Recruitment Solutions helps businesses build high-performing teams through scalable and efficient hiring solutions.
                    </p>
                </div>
                <div class="col-lg-3">
                    <h4>Contact Information</h4>
                    <ul class="footer-list">
                        <li>📍 Jaipur, Rajasthan</li>
                        <li>📞 +91 9876543210</li>
                        <li>✉ info@atsrecruitment.com</li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h4>Company</h4>
                    <ul class="footer-list">
                        <li>About Us</li>
                        <li>Our Clients</li>
                        <li>Working Sectors</li>
                        <li>Resources</li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h4>Quick Links</h4>
                    <ul class="footer-list">
                        <li>Home</li>
                        <li>Contact</li>
                        <li>Privacy Policy</li>
                        <li>Terms & Conditions</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="footer-bottom">
                <p>&copy; 2026 ATS Recruitment Solutions. All Rights Reserved.</p>
                <div class="social-icons">
                    <span>📘</span>
                    <span>📷</span>
                    <span>💼</span>
                    <span>▶</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
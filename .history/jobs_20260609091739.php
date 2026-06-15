<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css"> <title>Find Jobs | ATS Job Application System</title>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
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
                    <a href="#" class="btn btn-outline-primary px-4 rounded-pill border-0">Login</a>
                    <a href="#" class="btn btn-primary px-4 rounded-pill btn-primary-gradient border-0">Post Job</a>
                    <a href="#" class="btn btn-danger px-4 rounded-pill border-0">Contact Us</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="py-5 bg-white border-bottom">
        <div class="container">
            <div class="row justify-content-center text-center mb-4">
                <div class="col-lg-8">
                    <h1 class="fw-bold display-5 mb-2 text-dark">Explore Available <span class="text-primary-gradient">Jobs</span></h1>
                    <p class="text-muted">Apply to the latest openings verified by our recruitment experts across India.</p>
                </div>
            </div>
            <div class="search-box mx-auto" style="max-width: 900px;">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <input type="text" class="form-control border-0 bg-transparent px-3" placeholder="Job title, skills, or company...">
                    </div>
                    <div class="col-md-4 border-start-md">
                        <input type="text" class="form-control border-0 bg-transparent px-3" placeholder="City or Remote">
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary-gradient btn-lg w-100 border-0 text-white fw-bold rounded-pill shadow-sm py-2">
                            Search
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <div class="row g-4">
            
            <aside class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 100px; border-radius: 20px;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0 text-dark">Filters</h5>
                        <a href="#" class="text-decoration-none small text-primary fw-semibold">Clear All</a>
                    </div>
                    
                    <div class="mb-4">
                        <label class="fw-bold text-secondary small text-uppercase tracking-wider mb-2 d-block">Job Type</label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="ft" checked>
                            <label class="form-check-input-label text-muted" for="ft">Full-Time</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="pt">
                            <label class="form-check-input-label text-muted" for="pt">Part-Time</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="wf">
                            <label class="form-check-input-label text-muted" for="wf">Remote / WFH</label>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25">

                    <div class="mb-4">
                        <label class="fw-bold text-secondary small text-uppercase tracking-wider mb-2 d-block">Experience</label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="exp1">
                            <label class="form-check-input-label text-muted" for="exp1">Freshers (0-1 Year)</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="exp2">
                            <label class="form-check-input-label text-muted" for="exp2">Intermediate (1-3 Years)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="exp3">
                            <label class="form-check-input-label text-muted" for="exp3">Senior (3+ Years)</label>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25">

                    <div>
                        <label class="fw-bold text-secondary small text-uppercase tracking-wider mb-2 d-block">Monthly Salary</label>
                        <select class="form-select border-light bg-light rounded-3 text-muted">
                            <option selected>Any Salary</option>
                            <option>₹15,000 - ₹25,000</option>
                            <option>₹25,000 - ₹50,000</option>
                            <option>₹50,000+</option>
                        </select>
                    </div>
                </div>
            </aside>

            <section class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <p class="text-muted m-0">Showing <b>3</b> premium job results</p>
                    <select class="form-select border-0 bg-transparent text-muted fw-semibold w-auto shadow-none">
                        <option>Sort by: Latest</option>
                        <option>Sort by: High Salary</option>
                    </select>
                </div>

                <div class="card job-list-card border-0 shadow-sm p-4 mb-3 position-relative">
                    <span class="badge bg-success-subtle text-success position-absolute top-0 end-0 m-4 rounded-pill px-3 py-2">Active</span>
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-light p-3 rounded-3 text-center fw-bold text-primary" style="width: 60px; height: 60px; font-size: 20px;">
                            Z
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Business Development Executive</h5>
                            <p class="text-primary fw-medium mb-2 small">Zepto Operations</p>
                            
                            <div class="d-flex flex-wrap gap-3 text-muted small mb-3">
                                <span>📍 Jaipur, Rajasthan</span>
                                <span>💼 Full-Time</span>
                                <span>💰 ₹25,000 - ₹35,000 /mo</span>
                            </div>
                            
                            <p class="text-muted small line-clamp-2">
                                Looking for highly motivated candidates to manage local merchant operations and drive strategic sales targets in the Rajasthan vertical.
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <span class="text-muted tiny-date">Posted 2 days ago</span>
                                <button class="btn btn-primary-gradient border-0 text-white px-4 rounded-pill py-2 btn-sm fw-semibold">Apply Now</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card job-list-card border-0 shadow-sm p-4 mb-3 position-relative">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-light p-3 rounded-3 text-center fw-bold text-danger" style="width: 60px; height: 60px; font-size: 20px;">
                            D
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Logistics Fleet Manager</h5>
                            <p class="text-primary fw-medium mb-2 small">Delhivery</p>
                            
                            <div class="d-flex flex-wrap gap-3 text-muted small mb-3">
                                <span>📍 Mumbai, MH (Remote Friendly)</span>
                                <span>💼 Full-Time</span>
                                <span>💰 ₹40,000 - ₹55,000 /mo</span>
                            </div>
                            
                            <p class="text-muted small line-clamp-2">
                                Handle ground fleet tracking, rider dispatch networks, and supply chain operations optimization. Experience with excel and analytical dashboard tools is required.
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <span class="text-muted tiny-date">Posted 1 week ago</span>
                                <button class="btn btn-primary-gradient border-0 text-white px-4 rounded-pill py-2 btn-sm fw-semibold">Apply Now</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card job-list-card border-0 shadow-sm p-4 mb-3 position-relative">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-light p-3 rounded-3 text-center fw-bold text-warning" style="width: 60px; height: 60px; font-size: 20px;">
                            P
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Senior Telecalling Specialist</h5>
                            <p class="text-primary fw-medium mb-2 small">Paytm Services</p>
                            
                            <div class="d-flex flex-wrap gap-3 text-muted small mb-3">
                                <span>📍 Jaipur, Rajasthan</span>
                                <span>💼 Part-Time</span>
                                <span>💰 ₹15,000 - ₹20,000 /mo</span>
                            </div>
                            
                            <p class="text-muted small line-clamp-2">
                                Perfect for candidates possessing brilliant communication skills in Hindi & English to assist merchant onboarding queries and system updates.
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <span class="text-muted tiny-date">Posted 3 hours ago</span>
                                <button class="btn btn-primary-gradient border-0 text-white px-4 rounded-pill py-2 btn-sm fw-semibold">Apply Now</button>
                            </div>
                        </div>
                    </div>
                </div>

            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
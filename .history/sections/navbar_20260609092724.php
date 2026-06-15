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
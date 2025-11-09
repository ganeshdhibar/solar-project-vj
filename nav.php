<!-- Enhanced Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <div class="d-flex align-items-center">
                <div class="logo-icon bg-primary rounded-circle me-3">
                    <i class="fas fa-bolt text-white"></i>
                </div>
                <div>
                    <span class="fw-bold text-dark fs-3">VJ Infratech</span>
                    <small class="d-block text-muted" style="margin-top: -5px;">Sustainable Solutions</small>
                </div>
            </div>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <?php
                // Get current page filename
                $current_page = basename($_SERVER['PHP_SELF']);
                
                // Define navigation items
                $nav_items = [
                    'index.php' => 'Home',
                    'about.php' => 'About Us',
                    'services.php' => 'Services',
                    'projects.php' => 'Projects',
                    'careers.php' => 'Careers',
                    'blog.php' => 'Insights',
                    'contact.php' => 'Contact'
                ];
                
                // Generate navigation items
                foreach ($nav_items as $page => $title) {
                    $is_active = ($current_page == $page) ? 'active' : '';
                    $is_dropdown = ($page == 'services.php') ? true : false;
                    
                    if ($is_dropdown) {
                        echo '
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle ' . $is_active . '" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown">
                                ' . $title . '
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="services.php#solar">Solar Energy Solutions</a></li>
                                <li><a class="dropdown-item" href="services.php#construction">Construction & Infrastructure</a></li>
                                <li><a class="dropdown-item" href="services.php#consulting">IT Service & Consultancy</a></li>
                            </ul>
                        </li>';
                    } else {
                        echo '
                        <li class="nav-item">
                            <a class="nav-link ' . $is_active . '" href="' . $page . '">' . $title . '</a>
                        </li>';
                    }
                }
                ?>
            </ul>
            
            <div class="navbar-actions">
                <a href="contact.php" class="btn btn-outline-primary me-2">Get Quote</a>
                <a href="admin/login.php" class="btn btn-primary">
                    <i class="fas fa-lock me-2"></i>Client Login
                </a>
            </div>
        </div>
    </div>
</nav>
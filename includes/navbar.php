        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-dark">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto"> 
                
                <li class="nav-item">
                    <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                        <i class="fas fa-search"></i>
                    </a>
                    <div class="navbar-search-block">
                        <form class="form-inline" action="media" method="get" autocomplete="off">
                            <input type="hidden" name="page" value="t100">
                            <div class="input-group input-group-sm">
                                <input name="q" class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search" required>
                                <div class="input-group-append">
                                    <button class="btn btn-navbar" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </li>
                
                <!-- Shortcut -->
                <li class="nav-item">
                    <a class="nav-link" href="media?page=t101" role="button" target="_blank">
                        <i class="fa-regular fa-map"></i>
                    </a>
                </li>
                
                <!-- DARK MODE -->
                <nav class="nav-item">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <button id="theme-toggle" class="btn btn-outline-dark btn-xs">
                                <i id="theme-icon" class="fas fa-moon"></i> Dark Mode
                            </button>
                        </li>
                    </ul>
                </nav>
                
                <!-- telegram -->
                <li class="nav-item">
                    <a class="nav-link" href="media?page=a002" role="button" target="_blank">
                        <i class="fa-brands fa-telegram text-info fa-xl"></i>
                    </a>
                </li>

                <!-- bahasa bar kanan atas -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="flag-icon flag-icon-id"></i>
                    </a>
                        <div class="dropdown-menu dropdown-menu-right p-0">
                            <a href="#" class="dropdown-item active">
                                <i class="flag-icon flag-icon-id mr-2"></i> Bahasa
                            </a>
                            <a href="#" class="dropdown-item">
                                <i class="flag-icon flag-icon-us mr-2"></i> English
                            </a>
                            <a href="#" class="dropdown-item">
                                <i class="flag-icon flag-icon-cn mr-2"></i> Chinese
                            </a>
                        </div>
                </li>

                <!-- Full screen -->
                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                
                <!--- Impersonating -->
                <li class="nav-item">
                    <select class="form-control form-control-sm" id="companySelector">
                        <option value="VUK">VUK</option>
                        <option value="VUB">VUB</option>
                        <option value="VRJ">VR-JO</option>
                    </select>
                </li>
                
                
            </ul>
        </nav>
        <!-- /.navbar -->


<!-- Header Start -->
<header class="main-header">
    <div class="header-sticky">
        <nav class="container">
            <div class="navbar navbar-expand-lg">
                <!-- Logo Start -->
                <a class="navbar-brand" href="/">
                    <img src="{{ asset('website/images/logo2.png')}}" alt="Logo">
                </a>
                <!-- Logo End -->
                <!-- Main Menu Start -->
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item"><a class="nav-link" href="/">Home</a> </li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('about') }}">About Us</a>
                            <li class="nav-item submenu"><a class="nav-link" href="#">Our Services</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link"
                                            href="{{ url('architectural-advisory') }}">Architectural & Advisory</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ url('property-development') }}">Property
                                            Development</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ url('lifestyle-services') }}">Lifestyle Services 
                                        </a></li>
                                </ul>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('gallery') }}">Our Gallery</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('contact-us') }}">Contact Us</a></li>
                        </ul>
                    </div>
                    <!-- Header Btn Start -->
                    
                    <!-- Header Btn End -->
                </div>
                <!-- Main Menu End -->
                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
<!-- Header End -->
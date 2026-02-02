{{-- <header class="main-header-two">
            <div class="section-shape-1" style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>
            <nav class="main-menu main-menu-two">
                <div class="main-menu-two__wrapper">
                    <div class="main-menu-two__wrapper-inner">
                        <div class="main-menu-two__left">
                            <div class="main-menu-two__logo">
                                <a href="{{ route('index') }}">
                                    <img src="{{ asset('assets/images/resources/logo-1.png') }}" alt="">
                                </a>
                            </div>
                        </div>
                        <div class="main-menu-two__right">
                            <div class="main-menu-two__main-menu-box">
                                <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
                                <x-menuList />
                            </div>
                            <div class="main-menu-two__search-and-nav-sidebar-icon">
                                <a href="#" class="main-menu-two__search search-toggler"><span
                                        class="icon-search-interface-symbol"></span></a>
                                <div class="main-menu-two__nav-sidebar-icon">
                                    <a class="navSidebar-button" href="#">
                                        <span class="icon-text"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </header> --}}


<header class="main-header-two">
    <div class="section-shape-1" style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});">
    </div>
    <nav class="main-menu main-menu-two">
        <div class="main-menu-two__wrapper">
            <div class="main-menu-two__wrapper-inner">
                <div class="main-menu-two__left">
                    <div class="main-menu-two__logo">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/images/resources/retina-logo2.png') }}" alt="Logo">
                        </a>
                    </div>
                </div>
                <div class="main-menu-two__right">
                    <div class="main-menu-two__main-menu-box">
                        <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>

                        <ul class="main-menu__list">
                            <li>
                                <a href="{{ route('home') }}">Home</a>
                            </li>

                            <li>
                                <a href="{{ route('about') }}">About</a>
                            </li>

                            <li class="dropdown">
                                <a href="#">Products</a>
                                <ul>
                                    <li><a href="{{ route('product', 'albaster') }}">Alabaster</a></li>
                                    <li><a href="{{ route('product', 'marble') }}">Marble</a></li>
                                    <li><a href="{{ route('product','sparkle') }}">Sparkle</a></li>
                                    <li><a href="{{ route('product','transcluent') }}">Transcluent</a></li>
                                    <li><a href="{{ route('product','mossaic') }}">Mossaic</a></li>

                                    <li><a href="{{ route('product','plain-surface') }}">Plain Surface</a></li>

                                </ul>
                            </li>

                            <li>
                                <a href="{{ route('blog-details') }}">Blog</a>
                            </li>

                            <li>
                                <a href="{{ route('inquiry') }}">Inquiry</a>
                            </li>

                            <li>
                                <a href="{{ route('contact') }}">Contact</a>
                            </li>


                        </ul>
                    </div>

                    <div class="main-menu-two__search-and-nav-sidebar-icon">
                        <a href="#" class="main-menu-two__search search-toggler">
                            <span class="icon-search-interface-symbol"></span>
                        </a>
                        <div class="main-menu-two__nav-sidebar-icon">
                            <a class="navSidebar-button" href="#">
                                <span class="icon-text"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>

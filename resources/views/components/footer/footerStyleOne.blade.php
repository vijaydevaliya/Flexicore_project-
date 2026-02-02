<footer class="site-footer">
    <div class="site-footer__shape-1 float-bob-x">
        <img src="{{ asset('assets/images/shapes/site-footer-shape-1.png') }}" alt="">
    </div>
    <div class="site-footer__shape-2 float-bob-y">
        <img src="{{ asset('assets/images/shapes/site-footer-shape-2.png') }}" alt="">
    </div> 
{{-- 
    <div class="site-footer__marquee">
        <ul class="marquee_mode">
            <li>Interior Design</li>
            <li>Luxury Homes</li>
            <li>Flexicore Solutions</li>
            <li>Modern Interiors</li>
        </ul>
    </div> --}}

    <div class="container">
        <div class="site-footer__top">
            <div class="row">
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                    <div class="footer-widget__column footer-widget__about">
                        <div class="footer-widget__logo">
                            <a href="{{ route('home') }}"><img src="{{ asset('assets/images/resources/retina-logo2.png') }}" alt="Flexicore Interior"></a>
                        </div>
                        <p class="footer-widget__about-text">Flexicore Interior delivers innovative interior solutions with premium materials and expert craftsmanship. Transform your spaces with our modern designs.</p>
                        <div class="site-footer__social">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-3 col-md-3 wow fadeInUp" data-wow-delay="200ms">
                    <div class="footer-widget__column footer-widget__usefull-link">
                        <div class="footer-widget__title-box">
                            <h3 class="footer-widget__title">Menu</h3>
                        </div>
                        <div class="footer-widget__link-box">
                            <ul class="footer-widget__link list-unstyled">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('about') }}">About</a></li>
                                <li><a href="{{ route('product') }}">Products</a></li>
                                <li><a href="{{ route('blog-details') }}">Blog</a></li>
                                <li><a href="{{ route('contact') }}">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-3 wow fadeInUp" data-wow-delay="300ms">
                    <div class="footer-widget__column footer-widget__services">
                        <div class="footer-widget__title-box">
                            <h3 class="footer-widget__title">Categories</h3>
                        </div>
                        <ul class="footer-widget__link list-unstyled">
                            <li><a href="{{ route('product','alabaster') }}">Alabaster</a></li>
                            <li><a href="{{ route('product','marble') }}">Marble</a></li>
                            <li><a href="{{ route('product','sparkle') }}">Sparkle</a></li>
                            <li><a href="{{ route('product','transcluent') }}">Transcluent</a></li>
                            <li><a href="{{ route('product','mossaic') }}">Mossaic</a></li>
                            <li><a href="{{ route('product','plain-surface') }}">Plain-Surface</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="400ms">
    <div class="footer-widget__column footer-widget__instagram">
        <div class="footer-widget__title-box">
            <h3 class="footer-widget__title">Instagram</h3>
        </div>
        <ul class="footer-widget__instagram-list list-unstyled clearfix">
            <li>
                <div class="footer-widget__instagram-img">
                    <img src="{{ asset('assets/images/resources/2 (1).jpg') }}" alt="Instagram Image">
                    <a href="https://www.instagram.com/your_username/" target="_blank" rel="noopener">
                        <span class="fab fa-instagram"></span>
                    </a>
                </div>
            </li>
            <li>
                <div class="footer-widget__instagram-img">
                    <img src="{{ asset('assets/images/resources/3.jpg') }}" alt="Instagram Image">
                    <a href="https://www.instagram.com/your_username/" target="_blank" rel="noopener">
                        <span class="fab fa-instagram"></span>
                    </a>
                </div>
            </li>
            <li>
                <div class="footer-widget__instagram-img">
                    <img src="{{ asset('assets/images/resources/gallery-img3-1.jpg') }}" alt="Instagram Image">
                    <a href="https://www.instagram.com/your_username/" target="_blank" rel="noopener">
                        <span class="fab fa-instagram"></span>
                    </a>
                </div>
            </li>
            <li>
                <div class="footer-widget__instagram-img">
                    <img src="{{ asset('assets/images/resources/gallery-img3-12.jpg') }}" alt="Instagram Image">
                    <a href="https://www.instagram.com/your_username/" target="_blank" rel="noopener">
                        <span class="fab fa-instagram"></span>
                    </a>
                </div>
            </li>
            <li>
                <div class="footer-widget__instagram-img">
                    <img src="{{ asset('assets/images/resources/gallery-img3-6.jpg') }}" alt="Instagram Image">
                    <a href="https://www.instagram.com/your_username/" target="_blank" rel="noopener">
                        <span class="fab fa-instagram"></span>
                    </a>
                </div>
            </li>
            <li>
                <div class="footer-widget__instagram-img">
                    <img src="{{ asset('assets/images/resources/5.webp') }}" alt="Instagram Image">
                    <a href="https://www.instagram.com/your_username/" target="_blank" rel="noopener">
                        <span class="fab fa-instagram"></span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</div>
            </div>
        </div>
    </div>

    <div class="site-footer__bottom">
        <div class="container">
            <div class="site-footer__bottom-inner">
                <p class="site-footer__bottom-text">© {{ date('Y') }} Copyright <a href="{{ route('home') }}">Flexicore Interior.</a> | All rights reserved</p>
                <ul class="list-unstyled site-footer__bottom-menu">
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Use</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
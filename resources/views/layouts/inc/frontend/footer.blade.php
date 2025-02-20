<footer>
    <div>
        <div class="footer-area py-5" style="background-color: {{$theme->background_color}}; color:{{$theme->text_color}};">
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <h4 class="footer-heading">{{ $appSetting->website_name ?? 'MegaMart' }}</h4>
                        <div class="footer-underline mb-3" ></div>
                        <p>
                            At MegaMart, we’re a trusted e-commerce platform, providing a wide range of high-quality products. Our mission is to make online shopping seamless, enjoyable, and accessible for all.
                        </p>
                    </div>
                    <div class="col-md-2">
                        <h4 class="footer-heading">Quick Links</h4>
                        <div class="footer-underline mb-3" ></div>
                        <div class="mb-2"><a href="{{ url('/') }}" class="text-white">Home</a></div>
                        <div class="mb-2"><a href="{{ url('/about-us') }}" class="text-white">About Us</a></div>
                        <div class="mb-2"><a href="{{ url('/contact-us') }}" class="text-white">Contact Us</a></div>
                    </div>
                    <div class="col-md-2">
                        <h4 class="footer-heading">Shop Now</h4>
                        <div class="footer-underline mb-3"></div>
                        <div class="mb-2"><a href="{{ url('/collection') }}" class="text-white">Collections</a></div>
                        <div class="mb-2"><a href="{{ url('/new-arrivals') }}" class="text-white">New Arrivals</a></div>
                        <div class="mb-2"><a href="{{ url('/collection/electronics') }}" class="text-white">Electronics</a></div>

                        <div class="mb-2"><a href="{{ url('/cart') }}" class="text-white">Cart</a></div>
                        <div class="mb-2"><a href="{{ url('/wishlist') }}" class="text-white">Wishlist</a></div>

                    </div>
                    <div class="col-md-2">
                        <h4 class="footer-heading">Category</h4>
                        <div class="footer-underline mb-3" ></div>

                        @php
                        $categories = \App\Models\Category::all();
                        @endphp

                        @foreach($categories as $category)
                        <div class="mb-2"><a href="{{ url('/collection/' . $category->slug) }}" class="text-white">{{ $category->name }}</a></div>
                        @endforeach
                    </div>
                    <div class="col-md-3">
                        <h4 class="footer-heading">Reach Us</h4>
                        <div class="footer-underline mb-3"></div>
                        <div class="mb-2">
                            <p>
                                <i class="fa fa-map-marker"></i>
                                {{ $appSetting->address ?? '#444, some main road, some area, some street, Bangalore, India - 560077' }}
                            </p>
                        </div>
                        <div class="mb-2">
                            <a href="tel:{{ $appSetting->phone1 ?? '9510XXXXXX' }}" class="text-white">
                                <i class="fa fa-phone"></i>
                                {{ $appSetting->phone1 ?? '9510XXXXXX' }}
                            </a><br>
                            <a href="tel:{{ $appSetting->phone2 ?? '9904XXXXXX' }}" class="text-white">
                                <i class="fa fa-phone"></i>
                                {{ $appSetting->phone2 ?? '9904XXXXXX' }}
                            </a>
                        </div>
                        <div class="mb-2">
                            <a href="mailto:{{ $appSetting->email1 ?? 'mayurchavda122006@gmail.com' }}" class="text-white">
                                <i class="fa fa-envelope"></i>
                                {{ $appSetting->email1 ?? 'mayurchavda122006@gmail.com' }}
                            </a><br>
                            <a href="mailto:{{ $appSetting->email2 ?? 'mchavda433@rku.ac.in' }}" class="text-white">
                                <i class="fa fa-envelope"></i>
                                {{ $appSetting->email2 ?? 'mchavda433@rku.ac.in' }}
                            </a>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright-area py-3" style="background-color: {{$theme->background_color}}; color:{{$theme->text_color}};">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <p class="mb-0">&copy; 2025 - {{ $appSetting->website_name ?? 'MegaMart' }} - Ecommerce. All rights reserved.</p>
                    </div>
                    <div class="col-md-4">
                        <div class="social-media">
                            Get Connected:
                            @if ($appSetting->facebook)
                            <a href="{{ $appSetting->facebook }}" target="_blank" class="text-white me-2"><i class="fa fa-facebook"></i></a>
                            @endif
                            @if ($appSetting->twitter)
                            <a href="{{ $appSetting->twitter }}" target="_blank" class="text-white me-2"><i class="fa fa-twitter"></i></a>
                            @endif
                            @if ($appSetting->instagram)
                            <a href="{{ $appSetting->instagram }}" target="_blank" class="text-white me-2"><i class="fa fa-instagram"></i></a>
                            @endif
                            @if ($appSetting->youtube)
                            <a href="{{ $appSetting->youtube }}" target="_blank" class="text-white me-2"><i class="fa fa-youtube"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

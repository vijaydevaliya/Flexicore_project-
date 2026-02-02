<footer id="colophon" class="footer-container footer-area">
    <div data-elementor-type="wp-post" data-elementor-id="10865" class="elementor elementor-10865">
        <div class="elementor-element elementor-element-7458c49e e-flex e-con-boxed e-con e-parent e-lazyloaded" data-id="7458c49e" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="e-con-inner">
                <div class="elementor-element elementor-element-675a4366 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="675a4366" data-element_type="widget" data-widget_type="divider.default">
                    <div class="elementor-widget-container">
                        <div class="elementor-divider">
                            <span class="elementor-divider-separator">
                            </span>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-74da0fb e-con-full e-flex e-con e-child" data-id="74da0fb" data-element_type="container">
                    <div class="elementor-element elementor-element-10c860c3 elementor-widget elementor-widget-image" data-id="10c860c3" data-element_type="widget" data-widget_type="image.default">
                        <div class="elementor-widget-container">
                            <img src="{{ asset('assets/logo/logo.png') }}" alt="logo" title="FLEXICORE" class="normal-logo">
                         </div>
                    </div>
                    <div style="color:#808080">
                        <p>Flexicore Solid Surface is a homogeneous surface comprised of a Resin filled with Alumina-Trihydrate and other specialized material, which offers functional beauty and design potential.</p>
                    </div>
                    <div class="elementor-element elementor-element-4637b65 elementor-hidden-desktop elementor-hidden-laptop elementor-widget elementor-widget-ts-social-icons" data-id="4637b65" data-element_type="widget" data-widget_type="ts-social-icons.default">
                        <div class="elementor-widget-container">
                                <div class="ts-social-icons-elementor-widget social-icons title-vertical">

                                    <div class="list-items">
                                        @php
                                        // Fetch social links from DB, adjust according to your model
                                        $social = \App\Models\Setting::first();
                                        @endphp

                                        @if(!empty($social->facebook))
                                        <span>
                                            <a href="{{ $social->facebook }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-facebook elementor-repeater-item-b1016e0 elementor-animation-">
                                                <i class="icomoon-icon icon-brand-facebook"></i>
                                            </a>
                                        </span>
                                        @endif

                                        @if(!empty($social->instagram))
                                        <span>
                                            <a href="{{ $social->instagram }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-instagram elementor-repeater-item-b72ecce elementor-animation-">
                                                <i class="icomoon-icon icon-brand-instagram"></i>
                                            </a>
                                        </span>
                                        @endif

                                        @if(!empty($social->twitter))
                                        <span>
                                            <a href="{{ $social->twitter }}"
                                                target="_blank"
                                                class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-x elementor-repeater-item-91a9db2 elementor-animation-">
                                                <i class="icomoon-icon icon-brand-x"></i>
                                            </a>
                                        </span>
                                        @endif

                                        @if(!empty($social->linkedin))
                                        <span>
                                            <a href="{{ $social->linkedin }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-linkedin elementor-repeater-item-85241a1 elementor-animation-">
                                                <i class="icomoon-icon icon-brand-linkedin"></i>
                                            </a>
                                        </span>
                                        @endif

                                        @if(!empty($social->youtube))
                                        <span>
                                            <a href="{{ $social->youtube }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-youtube elementor-repeater-item-7eca95a elementor-animation-">
                                                <i class="icomoon-icon icon-brand-youtube"></i>
                                            </a>
                                        </span>
                                        @endif

                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-31ae281 e-con-full e-flex e-con e-child" data-id="31ae281" data-element_type="container" >
                    <div class="elementor-element elementor-element-d9950d2 e-con-full e-flex e-con e-child" data-id="d9950d2" data-element_type="container">
                        <div class="elementor-element elementor-element-10cc2dcc elementor-widget elementor-widget-heading" data-id="10cc2dcc" data-element_type="widget" data-widget_type="heading.default">
                            <div class="elementor-widget-container" >
                                <div class="elementor-heading-title elementor-size-default">Menu</div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-6102b169 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="6102b169" data-element_type="widget" data-widget_type="icon-list.default">
                            <div class="elementor-widget-container">
                                <ul class="elementor-icon-list-items">
                                    <li class="elementor-icon-list-item">
                                        <a href="/home">

                                            <span class="elementor-icon-list-text">Home</span>
                                        </a>
                                    </li>
                                    <li class="elementor-icon-list-item">
                                        <a href="/about-us">

                                            <span class="elementor-icon-list-text">About</span>
                                        </a>
                                    </li>
                                    <li class="elementor-icon-list-item">
                                        <a href="/collection/product">

                                            <span class="elementor-icon-list-text">Product</span>
                                        </a>
                                    </li>
                                    <li class="elementor-icon-list-item">
                                        <a href="/contact">

                                            <span class="elementor-icon-list-text">Contact-Us</span>
                                        </a>
                                    </li>
                                    <li class="elementor-icon-list-item">
                                        <a href="/blogs">

                                            <span class="elementor-icon-list-text">Blog</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-89370c6 e-con-full e-flex e-con e-child" data-id="89370c6" data-element_type="container">
                        <div class="elementor-element elementor-element-701c2db elementor-widget elementor-widget-heading" data-id="701c2db" data-element_type="widget" data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-heading-title elementor-size-default">Categories</div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-fb8f33d elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="fb8f33d" data-element_type="widget" data-widget_type="icon-list.default">
                            <div class="elementor-widget-container">
                                <ul class="elementor-icon-list-items">
                                    @foreach($categories as $category)
                                    <li class="elementor-icon-list-item">
                                        <a href="{{ url('/collection/'.$category->slug) }}">
                                            <span class="elementor-icon-list-text">{{ $category->name }}</span>
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                     <div class="elementor-element elementor-element-94d79f2 e-con-full e-flex e-con e-child" data-id="94d79f2" data-element_type="container">
                        <div class="elementor-element elementor-element-30a5393 elementor-hidden-mobile elementor-widget elementor-widget-heading" data-id="30a5393" data-element_type="widget" data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-heading-title elementor-size-default">Contact</div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-211ffaf2 elementor-mobile-align-center elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="211ffaf2" data-element_type="widget" data-widget_type="icon-list.default">
                            <div class="elementor-widget-container">
                                <ul class="elementor-icon-list-items">
                                    <li class="elementor-icon-list-item">
                                        <a href="tel:9662496622">

                                            <span class="elementor-icon-list-icon">
                                                <i aria-hidden="true" class="icomoon-icon icon-phone"></i> </span>
                                            <span class="elementor-icon-list-text">
                                                +91 9662496622
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-463c4c0 elementor-mobile-align-center elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="463c4c0" data-element_type="widget" data-widget_type="icon-list.default">
                            <div class="elementor-widget-container">
                                <ul class="elementor-icon-list-items">
                                    <li class="elementor-icon-list-item">
                                        <a href="mailto:flexicore@yahoo.com">

                                            <span class="elementor-icon-list-icon">
                                                <i aria-hidden="true" class="icomoon-icon icon-email"></i> </span>
                                            <span class="elementor-icon-list-text">
                                                flexicore@yahoo.com
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-514be2f9 elementor-widget elementor-widget-text-editor" data-id="514be2f9" data-element_type="widget" data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                <p>VERAVAL (SHAPAR) <br>
                                    Rajkot, 360024<br>
                                    GUJARAT, INDIA.</p>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-11d914c elementor-hidden-desktop elementor-hidden-laptop elementor-hidden-tablet_extra elementor-hidden-tablet elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="11d914c" data-element_type="widget" data-widget_type="divider.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-divider">
                                    <span class="elementor-divider-separator">
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-68e84ae e-con-full elementor-hidden-tablet_extra elementor-hidden-tablet elementor-hidden-mobile e-flex e-con e-child" data-id="68e84ae" data-element_type="container">
                        <div class="elementor-element elementor-element-5b9983b elementor-hidden-tablet_extra elementor-hidden-tablet elementor-hidden-mobile elementor-widget elementor-widget-heading" data-id="5b9983b" data-element_type="widget" data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-heading-title elementor-size-default">Follow us</div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-3d9ec106 elementor-widget elementor-widget-ts-social-icons" data-id="3d9ec106" data-element_type="widget" data-widget_type="ts-social-icons.default">
                            <div class="elementor-widget-container">
                                <div class="ts-social-icons-elementor-widget social-icons title-vertical">

                                    <div class="list-items">
                                        @php
                                        // Fetch social links from DB, adjust according to your model
                                        $social = \App\Models\Setting::first();
                                        @endphp

                                        @if(!empty($social->facebook))
                                        <span>
                                            <a href="{{ $social->facebook }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-facebook elementor-repeater-item-b1016e0 elementor-animation-">
                                                <i class="icomoon-icon icon-brand-facebook"></i>
                                            </a>
                                        </span>
                                        @endif

                                        @if(!empty($social->instagram))
                                        <span>
                                            <a href="{{ $social->instagram }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-instagram elementor-repeater-item-b72ecce elementor-animation-">
                                                <i class="icomoon-icon icon-brand-instagram"></i>
                                            </a>
                                        </span>
                                        @endif

                                        @if(!empty($social->twitter))
                                        <span>
                                            <a href="{{ $social->twitter }}"
                                                target="_blank"
                                                class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-x elementor-repeater-item-91a9db2 elementor-animation-">
                                                <i class="icomoon-icon icon-brand-x"></i>
                                            </a>
                                        </span>
                                        @endif

                                        @if(!empty($social->linkedin))
                                        <span>
                                            <a href="{{ $social->linkedin }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-linkedin elementor-repeater-item-85241a1 elementor-animation-">
                                                <i class="icomoon-icon icon-brand-linkedin"></i>
                                            </a>
                                        </span>
                                        @endif

                                        @if(!empty($social->youtube))
                                        <span>
                                            <a href="{{ $social->youtube }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-youtube elementor-repeater-item-7eca95a elementor-animation-">
                                                <i class="icomoon-icon icon-brand-youtube"></i>
                                            </a>
                                        </span>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-4845363 e-con-full e-flex e-con e-child" data-id="4845363" data-element_type="container"
                    {{-- style="margin-left: -10%;" --}}
                    >
                        <div class="elementor-element elementor-element-7e1ca87 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="7e1ca87" data-element_type="widget" data-widget_type="icon-list.default">
                            <div class="elementor-widget-container">
                               <div class="elementor-widget-container">
                                    <div class="elementor-custom-embed">
                                        <iframe loading="lazy"
                                            style="width:150%;height:auto; border-radius:10px;"
                                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d59122.87841034681!2d70.75069769492576!3d22.157223075775274!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3958359f6684fe6b%3A0xf590914470ce3372!2sShapar%2C%20Gujarat%2C%20India!5e0!3m2!1sen!2sus!4v1762509037001!5m2!1sen!2sus"
                                            title="Shapar"
                                            aria-label="Shapar"></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-1c95255e e-con-full e-flex e-con e-child" data-id="1c95255e" data-element_type="container">
                    <div class="elementor-element elementor-element-2b3e68a elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="2b3e68a" data-element_type="widget" data-widget_type="divider.default">
                        <div class="elementor-widget-container">
                            <div class="elementor-divider">
                                <span class="elementor-divider-separator">
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-ba45a25 e-con-full e-flex e-con e-child" data-id="ba45a25" data-element_type="container">
                        <div class="elementor-element elementor-element-3f21320c elementor-widget elementor-widget-text-editor" data-id="3f21320c" data-element_type="widget" data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                <p>Copyright ©Flexicore. All Rights Reserved</p>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-5c772080 elementor-icon-list--layout-inline elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="5c772080" data-element_type="widget" data-widget_type="icon-list.default">
                            <div class="elementor-widget-container">
                                <ul class="elementor-icon-list-items elementor-inline-items">
                                    <li class="elementor-icon-list-item elementor-inline-item">
                                        <span class="elementor-icon-list-text" style="color:#808080;">
                                            Designed & Developed By
                                            <a target="_blank" style="color: #169C5C"
                                            href="https://fuertedevelopers.in/">
                                               Fuerte Developers.
                                            </a>
                                        </span>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>


@extends('layouts.layoutCommon')
@section('title', 'Flexicore')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/page-header.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/error-page.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/google-map.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/united-kingdom.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/ajax-form.js') }}"></script>
@endpush
@section('content')
    <x-strickyHeaderTwo />
    <x-page-header title="Contact" subtitle="Contact" />

<body>
   
   
        <!-- Page slider -->

        <div class="page-container show_breadcrumb_v1 no-sidebar"> 

                             <div class="elementor-element elementor-element-65a8f4a e-flex e-con-boxed e-con e-parent e-lazyloaded"
                                data-id="65a8f4a" data-element_type="container">
                                <div class="e-con-inner">
                                    <div class="elementor-element elementor-element-fd7fd07 e-con-full elementor-hidden-mobile elementor-hidden-tablet e-flex e-con e-child"
                                        data-id="fd7fd07" data-element_type="container">
                                        <div class="elementor-element elementor-element-629d9bf elementor-widget elementor-widget-image"
                                            data-id="629d9bf" data-element_type="widget" data-widget_type="image.default">
                                            <div class="elementor-widget-container">
                                                <img loading="lazy" decoding="async" width="570" height="150"
                                                    src="{{ asset('assets/logo/logo.png') }}"
                                                    class="attachment-full size-full wp-image-10455" alt=""
                                                    sizes="(max-width: 570px) 100vw, 570px"> </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-5fd9e38 e-con-full e-flex e-con e-child"
                                        data-id="5fd9e38" data-element_type="container">
                                        <div class="elementor-element elementor-element-10277e4 elementor-widget-tablet_extra__width-inherit elementor-widget elementor-widget-heading"
                                            data-id="10277e4" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h6 class="elementor-heading-title elementor-size-default">
                                                    Visit us</h6>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-e2fda87 elementor-widget elementor-widget-heading"
                                            data-id="e2fda87" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h6 class="elementor-heading-title elementor-size-default">
                                                    VERAVAL(SHAPAR) <br>
                                                    Rajkot, 360024 <br>
                                                    GUJARAT, INDIA.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-ce35583 e-con-full e-flex e-con e-child"
                                        data-id="ce35583" data-element_type="container">
                                        <div class="elementor-element elementor-element-5fe8621 elementor-widget-tablet_extra__width-inherit elementor-widget elementor-widget-heading"
                                            data-id="5fe8621" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h6 class="elementor-heading-title elementor-size-default">Contact</h6>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-60f2efa elementor-widget elementor-widget-text-editor animated tada"
                                            data-id="60f2efa" data-element_type="widget"
                                            data-settings="{&quot;_animation&quot;:&quot;tada&quot;}"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                <p>
                                                    <a style="color: #0d0d0d;font-size:55%;" href="tel:+91 9662496622">
                                                    +91 9662496622</a>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-880f4aa elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                                            data-id="880f4aa" data-element_type="widget"
                                            data-widget_type="icon-list.default">
                                            <div class="elementor-widget-container">
                                                <ul class="elementor-icon-list-items">
                                                    <li class="elementor-icon-list-item">
                                                        <span class="elementor-icon-list-icon">
                                                            <i aria-hidden="true" class="icomoon-icon icon-email"></i>
                                                        </span>
                                                        <span class="elementor-icon-list-text">
                                                        <a href="mailto:flexicore@yahoo.com" title="">flexicore@yahoo.com</a>
                                                        </span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-b91aa34 e-con-full e-flex e-con e-child"
                                        data-id="b91aa34" data-element_type="container">
                                        <div class="elementor-element elementor-element-7b7e43c elementor-widget-tablet_extra__width-inherit elementor-widget elementor-widget-heading"
                                            data-id="7b7e43c" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h6 class="elementor-heading-title elementor-size-default">Follow us</h6>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-164d579 elementor-widget elementor-widget-ts-social-icons"
                                            data-id="164d579" data-element_type="widget"
                                            data-widget_type="ts-social-icons.default">
                                            <div class="elementor-widget-container">
                                                <div class="ts-social-icons-elementor-widget social-icons title-vertical">
                                                    @php
                                                    use App\Models\Setting;
                                                    $setting = Setting::first();
                                                    @endphp

                                                    @if ($setting && ($setting->facebook || $setting->instagram || $setting->twitter || $setting->linkedin ||
                                                    $setting->youtube))
                                                    <div class="list-items">
                                                        @if (!empty($setting->facebook))
                                                        <span>
                                                            <a href="{{ $setting->facebook }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-facebook elementor-repeater-item-b1016e0 elementor-animation-">
                                                                <i class="icomoon-icon icon-brand-facebook"></i>
                                                            </a>
                                                        </span>
                                                        @endif

                                                        @if (!empty($setting->instagram))
                                                        <span>
                                                            <a href="{{ $setting->instagram }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-instagram elementor-repeater-item-b72ecce elementor-animation-">
                                                                <i class="icomoon-icon icon-brand-instagram"></i>
                                                            </a>
                                                        </span>
                                                        @endif

                                                        @if (!empty($setting->twitter))
                                                        <span>
                                                            <a href="{{ $setting->twitter }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-x elementor-repeater-item-91a9db2 elementor-animation-">
                                                                <i class="icomoon-icon icon-brand-x"></i>
                                                            </a>
                                                        </span>
                                                        @endif

                                                        @if (!empty($setting->linkedin))
                                                        <span>
                                                            <a href="{{ $setting->linkedin }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-linkedin elementor-repeater-item-85241a1 elementor-animation-">
                                                                <i class="icomoon-icon icon-brand-linkedin"></i>
                                                            </a>
                                                        </span>
                                                        @endif

                                                        @if (!empty($setting->youtube))
                                                        <span>
                                                            <a href="{{ $setting->youtube }}" target="_blank" class="elementor-icon elementor-social-icon elementor-social-icon-icon-brand-youtube elementor-repeater-item-7eca95a elementor-animation-">
                                                                <i class="icomoon-icon icon-brand-youtube"></i>
                                                            </a>
                                                        </span>
                                                        @endif
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- map -->
                            <div class="elementor-element elementor-element-0022073 e-con-full e-flex e-con e-parent e-lazyloaded"
                                data-id="0022073" data-element_type="container">
                                <div class="elementor-element elementor-element-0b029e3 elementor-widget elementor-widget-google_maps"
                                    data-id="0b029e3" data-element_type="widget" data-widget_type="google_maps.default">
                                    <div class="elementor-widget-container">
                                        <div class="elementor-custom-embed">
                                            <iframe loading="lazy"
                                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d59122.87841034681!2d70.75069769492576!3d22.157223075775274!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3958359f6684fe6b%3A0xf590914470ce3372!2sShapar%2C%20Gujarat%2C%20India!5e0!3m2!1sen!2sus!4v1762509037001!5m2!1sen!2sus"
                                                title="Shapar"
                                                aria-label="shapar"></iframe>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <!-- local stores -->
                             <div class="elementor-element elementor-element-bf24df3 e-flex e-con-boxed e-con e-parent"
                                data-id="bf24df3" data-element_type="container">
                                <div class="e-con-inner">
                                    <div class="elementor-element elementor-element-d21e6ee elementor-widget elementor-widget-heading"
                                        data-id="d21e6ee" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <h3 class="elementor-heading-title elementor-size-default">LOOKING FOR OUR LOCAL
                                                STORE?</h3>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                             <div class="elementor-element elementor-element-99bb7f7 e-flex e-con-boxed e-con e-parent"
                                data-id="99bb7f7" data-element_type="container">
                                <div class="e-con-inner">
                                    <div class="elementor-element elementor-element-0520777 e-con-full e-flex elementor-invisible e-con e-child"
                                        data-id="0520777" data-element_type="container"
                                        data-settings="{&quot;animation&quot;:&quot;fadeIn&quot;,&quot;animation_delay&quot;:100}">
                                        <div class="elementor-element elementor-element-2f61757 elementor-widget elementor-widget-heading"
                                            data-id="2f61757" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h6 class="elementor-heading-title elementor-size-default">2972
                                                    WESTHEIMER<br>
                                                    RD. SANTA ANA,<br>
                                                    ILLINOIS 85486</h6>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-206bd53 elementor-widget elementor-widget-heading"
                                            data-id="206bd53" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-heading-title elementor-size-default">Monday - Friday:
                                                    9:00-20:00<br>
                                                    Saturady: 11:00 - 15:00</div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-e66e1bd elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                            data-id="e66e1bd" data-element_type="widget" data-widget_type="divider.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-divider">
                                                    <span class="elementor-divider-separator">
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-9c2120b e-con-full e-flex e-con e-child"
                                            data-id="9c2120b" data-element_type="container">
                                            <div class="elementor-element elementor-element-3a9a8a8 elementor-widget elementor-widget-text-editor"
                                                data-id="3a9a8a8" data-element_type="widget"
                                                data-widget_type="text-editor.default">
                                                <div class="elementor-widget-container">
                                                    <a style="color:#0D0D0D" href="tel:0020 500 - 0900 - 000">0020 500 –
                                                        0900 – 000</a> </div>
                                            </div>
                                            <div class="elementor-element elementor-element-aa53301 elementor-widget elementor-widget-text-editor"
                                                data-id="aa53301" data-element_type="widget"
                                                data-widget_type="text-editor.default">
                                                <div class="elementor-widget-container">
                                                    <span style="text-decoration: underline;"><a
                                                            style="color: #0d0d0d; text-decoration: underline;"
                                                            href="mailto:info@company.com">INFO@COMPANY.COM</a></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-f4de24c e-con-full e-flex elementor-invisible e-con e-child"
                                        data-id="f4de24c" data-element_type="container"
                                        data-settings="{&quot;animation&quot;:&quot;fadeIn&quot;,&quot;animation_delay&quot;:200}">
                                        <div class="elementor-element elementor-element-51a2b73 elementor-widget elementor-widget-heading"
                                            data-id="51a2b73" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h6 class="elementor-heading-title elementor-size-default">6391 ELGIN<br>
                                                    ST. CELINA,<br>
                                                    DELAWARE 10299</h6>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-d6647d7 elementor-widget elementor-widget-heading"
                                            data-id="d6647d7" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-heading-title elementor-size-default">Monday - Friday:
                                                    9:00-20:00<br>
                                                    Saturady: 11:00 - 15:00</div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-6006a9c elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                            data-id="6006a9c" data-element_type="widget" data-widget_type="divider.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-divider">
                                                    <span class="elementor-divider-separator">
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-c7f3e8e e-con-full e-flex e-con e-child"
                                            data-id="c7f3e8e" data-element_type="container">
                                            <div class="elementor-element elementor-element-36ed112 elementor-widget elementor-widget-text-editor"
                                                data-id="36ed112" data-element_type="widget"
                                                data-widget_type="text-editor.default">
                                                <div class="elementor-widget-container">
                                                    <a style="color: #0d0d0d;" href="tel:(406) 555-0120">(406) 555-0120</a>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-fc6adec elementor-widget elementor-widget-text-editor"
                                                data-id="fc6adec" data-element_type="widget"
                                                data-widget_type="text-editor.default">
                                                <div class="elementor-widget-container">
                                                    <p><span style="text-decoration: underline;"><a
                                                                style="color: #0d0d0d; text-decoration: underline;"
                                                                href="mailto:info@company.com">INFO@COMPANY.COM</a></span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-16be548 e-con-full e-flex elementor-invisible e-con e-child"
                                        data-id="16be548" data-element_type="container"
                                        data-settings="{&quot;animation&quot;:&quot;fadeIn&quot;,&quot;animation_delay&quot;:300}">
                                        <div class="elementor-element elementor-element-b11a2d1 elementor-widget elementor-widget-heading"
                                            data-id="b11a2d1" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h6 class="elementor-heading-title elementor-size-default">1901
                                                    THORNRIDGE<br>
                                                    CIR. SHILOH,<br>
                                                    HAWAII 81063</h6>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-002bb13 elementor-widget elementor-widget-heading"
                                            data-id="002bb13" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-heading-title elementor-size-default">Monday - Friday:
                                                    9:00-20:00<br>
                                                    Saturady: 11:00 - 15:00</div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-628729a elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                            data-id="628729a" data-element_type="widget" data-widget_type="divider.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-divider">
                                                    <span class="elementor-divider-separator">
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-fea1813 e-con-full e-flex e-con e-child"
                                            data-id="fea1813" data-element_type="container">
                                            <div class="elementor-element elementor-element-5f2b7f8 elementor-widget elementor-widget-text-editor"
                                                data-id="5f2b7f8" data-element_type="widget"
                                                data-widget_type="text-editor.default">
                                                <div class="elementor-widget-container">
                                                    <a style="color: #0d0d0d;" href="tel:(480) 555-0103">(480) 555-0103</a>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-5de8e39 elementor-widget elementor-widget-text-editor"
                                                data-id="5de8e39" data-element_type="widget"
                                                data-widget_type="text-editor.default">
                                                <div class="elementor-widget-container">
                                                    <p><span style="text-decoration: underline;"><a
                                                                style="color: #0d0d0d; text-decoration: underline;"
                                                                href="mailto:info@company.com">INFO@COMPANY.COM</a></span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-9c6681a e-con-full e-flex elementor-invisible e-con e-child"
                                        data-id="9c6681a" data-element_type="container"
                                        data-settings="{&quot;animation&quot;:&quot;fadeIn&quot;,&quot;animation_delay&quot;:400}">
                                        <div class="elementor-element elementor-element-a12ab4b elementor-widget elementor-widget-heading"
                                            data-id="a12ab4b" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h6 class="elementor-heading-title elementor-size-default">4140 PARKER<br>
                                                    RD. ALLENTOWN,<br>
                                                    NEW MEXICO 31134</h6>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-59d6013 elementor-widget elementor-widget-heading"
                                            data-id="59d6013" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-heading-title elementor-size-default">Monday - Friday:
                                                    9:00-20:00<br>
                                                    Saturady: 11:00 - 15:00</div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-77aaaf1 elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                            data-id="77aaaf1" data-element_type="widget" data-widget_type="divider.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-divider">
                                                    <span class="elementor-divider-separator">
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-cf520dc e-con-full e-flex e-con e-child"
                                            data-id="cf520dc" data-element_type="container">
                                            <div class="elementor-element elementor-element-5f9e89c elementor-widget elementor-widget-text-editor"
                                                data-id="5f9e89c" data-element_type="widget"
                                                data-widget_type="text-editor.default">
                                                <div class="elementor-widget-container">
                                                    <a style="color: #0d0d0d;" href="tel:(+800) 1234 5678 90">(+800) 1234
                                                        5678 90</a> </div>
                                            </div>
                                            <div class="elementor-element elementor-element-b707399 elementor-widget elementor-widget-text-editor"
                                                data-id="b707399" data-element_type="widget"
                                                data-widget_type="text-editor.default">
                                                <div class="elementor-widget-container">
                                                    <p><span style="text-decoration: underline;"><a
                                                                style="color: #0d0d0d; text-decoration: underline;"
                                                                href="mailto:info@company.com">INFO@COMPANY.COM</a></span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-9f5a553 e-con-full e-flex elementor-invisible e-con e-child"
                                        data-id="9f5a553" data-element_type="container"
                                        data-settings="{&quot;animation&quot;:&quot;fadeIn&quot;,&quot;animation_delay&quot;:500}">
                                        <div class="elementor-element elementor-element-c2086cf elementor-widget elementor-widget-heading"
                                            data-id="c2086cf" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h6 class="elementor-heading-title elementor-size-default">2222 - MACUCO<br>
                                                    RD. SANTOS,<br>
                                                    BRAZIL 11015</h6>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-003961c elementor-widget elementor-widget-heading"
                                            data-id="003961c" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-heading-title elementor-size-default">Monday - Friday:
                                                    9:00-20:00<br>
                                                    Saturady: 11:00 - 15:00</div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-369213e elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                            data-id="369213e" data-element_type="widget" data-widget_type="divider.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-divider">
                                                    <span class="elementor-divider-separator">
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-10ecf44 e-con-full e-flex e-con e-child"
                                            data-id="10ecf44" data-element_type="container">
                                            <div class="elementor-element elementor-element-80acaf4 elementor-widget elementor-widget-text-editor"
                                                data-id="80acaf4" data-element_type="widget"
                                                data-widget_type="text-editor.default">
                                                <div class="elementor-widget-container">
                                                    <a style="color:#0D0D0D" href="tel:0020 500 - 0900 - 000">0020 500 –
                                                        0900 – 000</a> </div>
                                            </div>
                                            <div class="elementor-element elementor-element-f760d4f elementor-widget elementor-widget-text-editor"
                                                data-id="f760d4f" data-element_type="widget"
                                                data-widget_type="text-editor.default">
                                                <div class="elementor-widget-container">
                                                    <p><span style="text-decoration: underline;"><a
                                                                style="color: #0d0d0d; text-decoration: underline;"
                                                                href="mailto:info@company.com">INFO@COMPANY.COM</a></span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> 

                            <div class="elementor-element elementor-element-8857a13 e-flex e-con-boxed e-con e-parent" data-id="8857a13" data-element_type="container" data-settings='{"background_background":"classic"}'>
                                <div class="e-con-inner">
                                    <div class="elementor-element elementor-element-99c3501 e-con-full e-flex e-con e-child" data-id="99c3501" data-element_type="container">
                                        <div class="elementor-element elementor-element-144aee0 elementor-widget elementor-widget-heading" data-id="144aee0" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h3 class="elementor-heading-title elementor-size-default">
                                                    FOLLOW US ON INSTAGRAM
                                                    <a href="https://www.instagram.com/flexicore_/"  target="_blank">@flexicore</a>
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-0002da9 elementor-widget elementor-widget-wp-widget-ts_instagram" data-id="0002da9" data-element_type="widget" data-widget_type="wp-widget-ts_instagram.default">
                                            <div class="elementor-widget-container">
                                                <div class="ts-instagram-wrapper items columns-7 ts-slider loading" data-nav="0" data-autoplay="0" data-columns="7">
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/9.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/9.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/2.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/2.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/3.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/3.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/4.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/4.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/5.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/5.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/6.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/6.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/7.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/7.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/8.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/8.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/1.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/1.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </article>
                </div> 
            </div> 

            <!-- Right Sidebar -->

        </div> 

    </div> 
     

</body>

@endsection

@section('styles')
<style>
    /* Custom input styling */
    .custom-input {
        background-color: #333;
        /* Dark background for input */
        border: 1px solid #444;
        /* Light border for contrast */
        color: white;
        /* White text */
        padding: 12px 15px;
        /* More padding for input fields */
        border-radius: 8px;
        /* Rounded corners for inputs */
        width: 100%;
        /* Ensure input takes full available width */
    }

    .custom-input:focus {
        border-color: #f39c12;
        /* Yellow border on focus */
        background-color: #2c2c2c;
        /* Slightly darker background when focused */
        box-shadow: 0 0 5px rgba(243, 156, 18, 0.6);
        /* Glow effect around the input */
    }

    .custom-input::placeholder {
        color: #bbb;
        /* Lighter color for placeholder text */
    }

    /* Full-width form for large screens */
    .col-12.col-lg-10 {
        max-width: 100%;
        /* Form takes full width of screen */
    }

    /* For mobile, make sure to add spacing */
    @media (max-width: 767px) {
        .custom-input {
            padding: 10px 15px;
            /* Smaller padding on mobile */
        }
    }

    #map {
        height: 300px;
        /* Adjust the height of the map */
    }
</style>
@endsection

@section('script')

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const swiper = new Swiper(".swiper", {
            slidesPerView: 5
            , spaceBetween: 20
            , loop: true
            , autoplay: {
                delay: 3500
                , disableOnInteraction: false
            , }
            , navigation: {
                nextEl: ".swiper-button-next"
                , prevEl: ".swiper-button-prev"
            , }
            , pagination: {
                el: ".swiper-pagination"
                , clickable: true
            , }
            , breakpoints: {
                320: {
                    slidesPerView: 1
                }
                , 576: {
                    slidesPerView: 2
                }
                , 768: {
                    slidesPerView: 3
                }
                , 992: {
                    slidesPerView: 4
                }
                , 1200: {
                    slidesPerView: 5
                }
            , }
        , });
    });

</script>

@endsection

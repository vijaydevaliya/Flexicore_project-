<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="--scrollbarwidth:13px;">


<head>
<style>

/* Custom grid wrapper */
.cat-grid-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

/* Default 6 columns on large screens */
.cat-grid-item {
    width: 16.66%;
    padding: 10px;
}

/* Medium devices → 3 columns */
@media (max-width: 1199px) {
    .cat-grid-item {
        width: 33.33%;
    }
}

/* Small devices → 2 columns */
@media (max-width: 768px) {
    .cat-grid-item {
        width: 50%;
    }
}

/* Extra small → still 2 columns */
@media (max-width: 576px) {
    .cat-grid-item {
        width: 50%;
    }
}

/* CIRCLE IMAGE (PERFECT ROUND) */
.cat-circle-img {
    width: 140px;
    height: 140px;
    border-radius: 50%;      /* Makes image a perfect circle */
    object-fit: cover;       /* Crops nicely */
    display: block;
    margin: 0 auto;
}

/* Category title */
.cat-title {
    margin-top: 10px;
    font-size: 16px;
    font-weight: 500;
    font-family: Cormorant Garamond, serif;
    text-transform: uppercase;
}

</style>

    <style>
        /* Simple dropdown style */
        /* Dropdown container */
        .simple-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            background: #fff;
            border: 1px solid #e5e5e5;
            list-style: none;
            padding: 8px 0;
            margin: 0;
            min-width: 180px;
            display: none;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Dropdown item styling */
        .simple-dropdown .dropdown-item {
            padding: 8px 16px;
        }

        .simple-dropdown .dropdown-item a {
            text-decoration: none;
            color: #333;
            display: block;
            font-size: 15px;
        }

        .simple-dropdown .dropdown-item:hover a {
            background: #f5f5f5;
        }

        /* Show dropdown on hover */
        .menu-item:hover>.simple-dropdown {
            display: block;
        }

        /* Icon arrow style */
        .dropdown-arrow {
            font-size: 12px;
            margin-left: 6px;
            transition: transform 0.3s ease;
        }

        /* Rotate icon upward when hovered */
        .menu-item:hover>a .dropdown-arrow {
            transform: rotate(180deg);
        }
    </style>

	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1" />
	<link rel="profile" href="//gmpg.org/xfn/11" />
    <link rel="icon" href="{{ asset('assets/logo/cropped-favicon-serif-32x32.png') }}" type="image/x-icon">
    <title>@yield('title') | {{ config('app.name', 'Laravel') }}</title>
    <meta name='robots' content='noindex, nofollow' />
	<style>
		img:is([sizes="auto" i], [sizes^="auto," i]) {
			contain-intrinsic-size: 3000px 1500px
		}
	</style>
	<link rel='dns-prefetch' href='//fonts.googleapis.com' />
	<link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <!--slider sr7 css-->
    <link rel="stylesheet" href="{{ asset('assets/plugins/revslider/public/css/sr7.btns.css') }}"
    media="all" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/revslider/public/css/sr7.lp.css') }}"
    media="all" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/revslider/public/css/sr7.media.css') }}"
    media="all" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/revslider/public/css/sr7.nav.css') }}"
    media="all" />

    <link rel="stylesheet" href="{{ asset('assets/plugins/revslider/public/css/t7.css') }}"
    media="all" />
    <link rel="stylesheet"
	    href="{{ asset('assets/plugins/revslider/public/css/fonts/revicons/css/revicons.css') }}"
		media="all" />


    {{-- about-us --}}
    {{-- <link rel="stylesheet"
	href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/24bd0.css"
		media="all" /> --}}
        <link rel="stylesheet"
	    href="{{ asset('assets/cache/minify/24bd0.css') }}"
		media="all" />
        <link rel="stylesheet"
	    href="{{ asset('assets/css/responsive.css') }}"
		media="all" />
    {{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/b1cb5.css"
		media="all" /> --}}
        <link rel="stylesheet"
        href="{{ asset('assets/cache/minify/b1cb5.css') }}"
		media="all" />

        {{-- contact-us --}}
        {{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/dfde9.css"
        media="all" /> --}}
        <link rel="stylesheet"
        href="{{ asset('assets/cache/minify/dfde9.css') }}"
        media="all" />

        {{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/ff92d.css"
        media="all" /> --}}
        <link rel="stylesheet"
         href="{{ asset('assets/cache/minify/ff92d.css') }}"
         aria-describedby=""media="all" />

         {{-- contact-us --}}
        {{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/abad8.css"
        media="all" /> --}}
        <link rel="stylesheet"
        href="{{ asset('assets/cache/minify/abad8.css') }}"
        media="all" />
        {{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/d96e2.css"
        media="all" /> --}}
        <link rel="stylesheet"
        href="{{ asset('assets/cache/minify/d96e2.css') }}"
        media="all" />

        {{-- blog detail --}}
        {{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/8ec74.css"
        media="all" /> --}}
        <link rel="stylesheet"
        href="{{ asset('assets/cache/minify/8ec74.css') }}"
        media="all" />


	<style id='classic-theme-styles-inline-css' type='text/css'>
		/*! This file is auto-generated */
		.wp-block-button__link {
			color: #fff;
			background-color: #32373c;
			border-radius: 9999px;
			box-shadow: none;
			text-decoration: none;
			padding: calc(.667em + 2px) calc(1.333em + 2px);
			font-size: 1.125em
		}

		.wp-block-file__button {
			background: #32373c;
			color: #fff;
			text-decoration: none
		}
	</style>
	<style id='global-styles-inline-css' type='text/css'>
		:root {
			--wp--preset--aspect-ratio--square: 1;
			--wp--preset--aspect-ratio--4-3: 4/3;
			--wp--preset--aspect-ratio--3-4: 3/4;
			--wp--preset--aspect-ratio--3-2: 3/2;
			--wp--preset--aspect-ratio--2-3: 2/3;
			--wp--preset--aspect-ratio--16-9: 16/9;
			--wp--preset--aspect-ratio--9-16: 9/16;
			--wp--preset--color--black: #000000;
			--wp--preset--color--cyan-bluish-gray: #abb8c3;
			--wp--preset--color--white: #ffffff;
			--wp--preset--color--pale-pink: #f78da7;
			--wp--preset--color--vivid-red: #cf2e2e;
			--wp--preset--color--luminous-vivid-orange: #ff6900;
			--wp--preset--color--luminous-vivid-amber: #fcb900;
			--wp--preset--color--light-green-cyan: #7bdcb5;
			--wp--preset--color--vivid-green-cyan: #00d084;
			--wp--preset--color--pale-cyan-blue: #8ed1fc;
			--wp--preset--color--vivid-cyan-blue: #0693e3;
			--wp--preset--color--vivid-purple: #9b51e0;
			--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg, rgba(6, 147, 227, 1) 0%, rgb(155, 81, 224) 100%);
			--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg, rgb(122, 220, 180) 0%, rgb(0, 208, 130) 100%);
			--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg, rgba(252, 185, 0, 1) 0%, rgba(255, 105, 0, 1) 100%);
			--wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg, rgba(255, 105, 0, 1) 0%, rgb(207, 46, 46) 100%);
			--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg, rgb(238, 238, 238) 0%, rgb(169, 184, 195) 100%);
			--wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg, rgb(74, 234, 220) 0%, rgb(151, 120, 209) 20%, rgb(207, 42, 186) 40%, rgb(238, 44, 130) 60%, rgb(251, 105, 98) 80%, rgb(254, 248, 76) 100%);
			--wp--preset--gradient--blush-light-purple: linear-gradient(135deg, rgb(255, 206, 236) 0%, rgb(152, 150, 240) 100%);
			--wp--preset--gradient--blush-bordeaux: linear-gradient(135deg, rgb(254, 205, 165) 0%, rgb(254, 45, 45) 50%, rgb(107, 0, 62) 100%);
			--wp--preset--gradient--luminous-dusk: linear-gradient(135deg, rgb(255, 203, 112) 0%, rgb(199, 81, 192) 50%, rgb(65, 88, 208) 100%);
			--wp--preset--gradient--pale-ocean: linear-gradient(135deg, rgb(255, 245, 203) 0%, rgb(182, 227, 212) 50%, rgb(51, 167, 181) 100%);
			--wp--preset--gradient--electric-grass: linear-gradient(135deg, rgb(202, 248, 128) 0%, rgb(113, 206, 126) 100%);
			--wp--preset--gradient--midnight: linear-gradient(135deg, rgb(2, 3, 129) 0%, rgb(40, 116, 252) 100%);
			--wp--preset--font-size--small: 13px;
			--wp--preset--font-size--medium: 20px;
			--wp--preset--font-size--large: 36px;
			--wp--preset--font-size--x-large: 42px;
			--wp--preset--spacing--20: 0.44rem;
			--wp--preset--spacing--30: 0.67rem;
			--wp--preset--spacing--40: 1rem;
			--wp--preset--spacing--50: 1.5rem;
			--wp--preset--spacing--60: 2.25rem;
			--wp--preset--spacing--70: 3.38rem;
			--wp--preset--spacing--80: 5.06rem;
			--wp--preset--shadow--natural: 6px 6px 9px rgba(0, 0, 0, 0.2);
			--wp--preset--shadow--deep: 12px 12px 50px rgba(0, 0, 0, 0.4);
			--wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0, 0, 0.2);
			--wp--preset--shadow--outlined: 6px 6px 0px -3px rgba(255, 255, 255, 1), 6px 6px rgba(0, 0, 0, 1);
			--wp--preset--shadow--crisp: 6px 6px 0px rgba(0, 0, 0, 1);
		}

		:where(.is-layout-flex) {
			gap: 0.5em;
		}

		:where(.is-layout-grid) {
			gap: 0.5em;
		}

		body .is-layout-flex {
			display: flex;
		}

		.is-layout-flex {
			flex-wrap: wrap;
			align-items: center;
		}

		.is-layout-flex> :is(*, div) {
			margin: 0;
		}

		body .is-layout-grid {
			display: grid;
		}

		.is-layout-grid> :is(*, div) {
			margin: 0;
		}

		:where(.wp-block-columns.is-layout-flex) {
			gap: 2em;
		}

		:where(.wp-block-columns.is-layout-grid) {
			gap: 2em;
		}

		:where(.wp-block-post-template.is-layout-flex) {
			gap: 1.25em;
		}

		:where(.wp-block-post-template.is-layout-grid) {
			gap: 1.25em;
		}

		.has-black-color {
			color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-color {
			color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-color {
			color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-color {
			color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-color {
			color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-color {
			color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-color {
			color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-color {
			color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-color {
			color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-color {
			color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-color {
			color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-color {
			color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-black-background-color {
			background-color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-background-color {
			background-color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-background-color {
			background-color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-background-color {
			background-color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-background-color {
			background-color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-background-color {
			background-color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-background-color {
			background-color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-background-color {
			background-color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-background-color {
			background-color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-background-color {
			background-color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-background-color {
			background-color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-background-color {
			background-color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-black-border-color {
			border-color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-border-color {
			border-color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-border-color {
			border-color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-border-color {
			border-color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-border-color {
			border-color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-border-color {
			border-color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-border-color {
			border-color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-border-color {
			border-color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-border-color {
			border-color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-border-color {
			border-color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-border-color {
			border-color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-border-color {
			border-color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-vivid-cyan-blue-to-vivid-purple-gradient-background {
			background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;
		}

		.has-light-green-cyan-to-vivid-green-cyan-gradient-background {
			background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;
		}

		.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background {
			background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-orange-to-vivid-red-gradient-background {
			background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;
		}

		.has-very-light-gray-to-cyan-bluish-gray-gradient-background {
			background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;
		}

		.has-cool-to-warm-spectrum-gradient-background {
			background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;
		}

		.has-blush-light-purple-gradient-background {
			background: var(--wp--preset--gradient--blush-light-purple) !important;
		}

		.has-blush-bordeaux-gradient-background {
			background: var(--wp--preset--gradient--blush-bordeaux) !important;
		}

		.has-luminous-dusk-gradient-background {
			background: var(--wp--preset--gradient--luminous-dusk) !important;
		}

		.has-pale-ocean-gradient-background {
			background: var(--wp--preset--gradient--pale-ocean) !important;
		}

		.has-electric-grass-gradient-background {
			background: var(--wp--preset--gradient--electric-grass) !important;
		}

		.has-midnight-gradient-background {
			background: var(--wp--preset--gradient--midnight) !important;
		}

		.has-small-font-size {
			font-size: var(--wp--preset--font-size--small) !important;
		}

		.has-medium-font-size {
			font-size: var(--wp--preset--font-size--medium) !important;
		}

		.has-large-font-size {
			font-size: var(--wp--preset--font-size--large) !important;
		}

		.has-x-large-font-size {
			font-size: var(--wp--preset--font-size--x-large) !important;
		}

		:where(.wp-block-post-template.is-layout-flex) {
			gap: 1.25em;
		}

		:where(.wp-block-post-template.is-layout-grid) {
			gap: 1.25em;
		}

		:where(.wp-block-columns.is-layout-flex) {
			gap: 2em;
		}

		:where(.wp-block-columns.is-layout-grid) {
			gap: 2em;
		}

		:root :where(.wp-block-pullquote) {
			font-size: 1.5em;
			line-height: 1.6;
		}
	</style>

	{{-- <link rel="stylesheet"
    href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/e060e.css"
		media="all" /> --}}
        <link rel="stylesheet"
    href="{{ asset('assets/cache/minify/e060e.css') }}"
		media="all" />

	<style id='woocommerce-inline-inline-css' type='text/css'>
		.woocommerce form .form-row .required {
			visibility: visible;
		}
	</style>

	{{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/e5bc5.css"
		media="all" /> --}}
    <link rel="stylesheet"
    href="{{ asset('assets/cache/minify/e5bc5.css') }}"
		media="all" />

	<link rel="preload" as="style"
		href="https://fonts.googleapis.com/css?family=Plus%20Jakarta%20Sans:200,300,400,500,600,700,800,200italic,300italic,400italic,500italic,600italic,700italic,800italic%7CCormorant%20Garamond:300,400,500,600,700,300italic,400italic,500italic,600italic,700italic&#038;display=swap&#038;ver=1753069298" />
	<link rel="stylesheet"
		href="https://fonts.googleapis.com/css?family=Plus%20Jakarta%20Sans:200,300,400,500,600,700,800,200italic,300italic,400italic,500italic,600italic,700italic,800italic%7CCormorant%20Garamond:300,400,500,600,700,300italic,400italic,500italic,600italic,700italic&#038;display=swap&#038;ver=1753069298"
		media="print" onload="this.media='all'"><noscript>
		<link rel="stylesheet"
			href="https://fonts.googleapis.com/css?family=Plus%20Jakarta%20Sans:200,300,400,500,600,700,800,200italic,300italic,400italic,500italic,600italic,700italic,800italic%7CCormorant%20Garamond:300,400,500,600,700,300italic,400italic,500italic,600italic,700italic&#038;display=swap&#038;ver=1753069298" />
	</noscript>

	{{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/b7d8c.css"
		media="all" /> --}}
        <link rel="stylesheet"
    href="{{ asset('assets/cache/minify/b7d8c.css') }}"
		media="all" />

	<style id='cozycorner-responsive-inline-css' type='text/css'>
		:root {
			--ts-logo-width: 190px;
			--ts-body-padding: 0px;
			--ts-content-padding: 15px;
			--ts-font-family: Plus Jakarta Sans;
			--ts-font-style: normal;
			--ts-font-weight: 400;
			--ts-letter-spacing: 0px;
			--ts-body-font-size: 15px;
			--ts-line-height: 22px;
			--ts-heading-font-family: Cormorant Garamond;
			--ts-heading-font-style: normal;
			--ts-heading-font-weight: 500;
			--ts-heading-letter-spacing: 0px;
			--ts-h1-font-size: 80px;
			--ts-h1-line-height: 80px;
			--ts-h2-font-size: 40px;
			--ts-h2-line-height: 40px;
			--ts-h3-font-size: 30px;
			--ts-h3-line-height: 30px;
			--ts-h4-font-size: 25px;
			--ts-h4-line-height: 26px;
			--ts-h5-font-size: 20px;
			--ts-h5-line-height: 20px;
			--ts-h6-font-size: 18px;
			--ts-h6-line-height: 18px;
			--ts-product-font-family: Cormorant Garamond;
			--ts-product-font-style: normal;
			--ts-product-font-weight: 500;
			--ts-product-letter-spacing: 0px;
			--ts-product-font-size: 16px;
			--ts-product-line-height: 18px;
			--ts-product-price-font-family: Plus Jakarta Sans;
			--ts-product-price-font-style: normal;
			--ts-product-price-font-weight: 400;
			--ts-product-price-font-size: 13px;
			--ts-product-price-line-height: 16px;
			--ts-single-product-font-size: 60px;
			--ts-single-product-line-height: 60px;
			--ts-btn-font-family: Cormorant Garamond;
			--ts-btn-font-style: normal;
			--ts-btn-font-weight: 500;
			--ts-btn-letter-spacing: 0px;
			--ts-btn-font-size: 15px;
			--ts-btn-line-height: 20px;
			--ts-blogs-font-size: 15px;
			--ts-menu-font-family: Cormorant Garamond;
			--ts-menu-font-weight: 500;
			--ts-menu-font-size: 20px;
			--ts-menu-letter-spacing: 0px;
			--ts-menu-2-font-family: Cormorant Garamond;
			--ts-menu-2-font-weight: 500;
			--ts-menu-2-font-size: 18px;
			--ts-menu-2-letter-spacing: 0px;
			--ts-mb-menu-font-family: Cormorant Garamond;
			--ts-mb-menu-font-weight: 500;
			--ts-mb-menu-font-size: 16px;
			--ts-mb-menu-line-height: 20px;
			--ts-body-bg: #ffffff;
			--ts-primary-color: #C6A37B;
			--ts-text-in-primary-color: #ffffff;
			--ts-text-color: #000000;
			--ts-heading-color: #000000;
			--ts-gray-color: #848484;
			--ts-blogs-text-color: #6A645D;
			--ts-related-post-bg: #F7F2ED;
			--ts-highlight: #BB0925;
			--ts-dropdown-color: #000000;
			--ts-dropdown-hover-color: #C6A37B;
			--ts-dropdown-bg: #ffffff;
			--ts-dropdown-border: #000000;
			--ts-link-color: #DE1010;
			--ts-link-hover-color: #C6A37B;
			--ts-border: #E5E5E5;
			--ts-input-color: #000000;
			--ts-input-background-color: #ffffff;
			--ts-input-border: #d9d9d9;
			--ts-btn-color: #ffffff;
			--ts-btn-bg: #C6A37B;
			--ts-btn-border: #C6A37B;
			--ts-btn-hover-color: #C6A37B;
			--ts-btn-hover-bg: rgba(255, 255, 255, 0);
			--ts-btn-hover-border: #C6A37B;
			--ts-btn-addtocart-color: #ffffff;
			--ts-btn-addtocart-bg: #0D0D0D;
			--ts-btn-addtocart-border: #0D0D0D;
			--ts-btn-addtocart-hover-color: #0D0D0D;
			--ts-btn-addtocart-hover-bg: rgba(255, 255, 255, 0);
			--ts-btn-addtocart-hover-border: #0D0D0D;
			--ts-btn-thumbnail-color: #000000;
			--ts-btn-thumbnail-bg: #ffffff;
			--ts-btn-thumbnail-border: #ffffff;
			--ts-product-color: #0D0D0D;
			--ts-product-bg: #f5f5f5;
			--ts-product-border: #f5f5f5;
			--ts-rating-color: #D9D9D9;
			--ts-rated-color: #BB0925;
			--ts-product-price-color: #000000;
			--ts-product-regular-price-color: #000000;
			--ts-product-sale-price-color: #BB0925;
			--ts-sale-label-color: #ffffff;
			--ts-sale-label-bg: #BB0925;
			--ts-new-label-color: #ffffff;
			--ts-new-label-bg: #000000;
			--ts-hot-label-color: #ffffff;
			--ts-hot-label-bg: #715949;
			--ts-soldout-label-color: #ffffff;
			--ts-soldout-label-bg: #919191;
			--ts-breadcrumb-bg: #ffffff;
			--ts-breadcrumb-color: #818388;
			--ts-breadcrumb-2-color: #ffffff;
			--ts-breadcrumb-link-color: #000000;
			--ts-hd-search-bg: #ffffff;
			--ts-hd-search-color: #000000;
			--ts-hd-search-border: #D9D9D9;
			--ts-mobile-menu-bg: #ffffff;
			--ts-mobile-menu-color: #000000;
		}

		.ts-header {
			--ts-hd-top-bg: rgba(255, 255, 255, 0);
			--ts-hd-top-color: #ffffff;
			--ts-hd-top-border: rgba(255, 255, 255, 0.2);
			--ts-hd-top-link-hover: #C6A37B;
			--ts-hd-middle-bg: #ffffff;
			--ts-hd-middle-color: #000000;
			--ts-hd-middle-border: #E6E6E6;
			--ts-hd-middle-link-hover: #C6A37B;
			--ts-hd-bottom-bg: #ffffff;
			--ts-hd-bottom-color: #000000;
			--ts-hd-bottom-border: #E6E6E6;
			--ts-hd-bottom-link-hover: #C6A37B;
			--ts-cart-count-bg: #C6A37B;
			--ts-cart-count-color: #ffffff;
			--ts-main-menu-color: #000000;
			--ts-main-menu-hover-color: #C6A37B;
			--ts-2nd-menu-color: #000000;
			--ts-2nd-menu-hover-color: #C6A37B;
		}

		.footer-container {
			--ts-footer-bg: #ffffff;
			--ts-footer-color: #000000;
			--ts-footer-heading-color: #000000;
			--ts-footer-link-color: #000000;
			--ts-footer-link-hover-color: #C6A37B;
		}

		.header-sticky.is-sticky {
			--ts-logo-width: 133px;
		}

		@media (min-width: 768px) {
			:root {
				--ts-content-padding: 20px;
				--ts-body-padding: 0px;
			}
		}

		@media (min-width: 1201px) {
			:root {
				--ts-content-padding: 40px;
			}
		}

		@media (min-width: 1501px) {
			:root {
				--ts-content-padding: 70px;
				--ts-body-padding: 0px;
			}
		}

		@media only screen and (min-width: 1201px) and (max-width: 1500px) {
			body {
				--ts-product-font-size: 15px;
				--ts-product-line-height: 16px;
				--ts-product-price-font-size: 12px;
				--ts-product-price-line-height: 14px;
				--ts-menu-font-size: 16px;
				--ts-menu-2-font-size: 17px;
			}

			.product-style-v5 {
				--ts-menu-font-size: 15px;
				--ts-menu-2-font-size: 17px;
			}
		}

		@media only screen and (max-width: 1200px) {
			:root {
				--ts-logo-width: 133px;
				--ts-h1-font-size: 40px;
				--ts-h1-line-height: 36px;
				--ts-h2-font-size: 30px;
				--ts-h2-line-height: 24px;
				--ts-h3-font-size: 25px;
				--ts-h3-line-height: 22px;
				--ts-h4-font-size: 20px;
				--ts-h4-line-height: 18px;
				--ts-h5-font-size: 18px;
				--ts-h5-line-height: 16px;
				--ts-h6-font-size: 17px;
				--ts-h6-line-height: 16px;
				--ts-body-font-size: 14px;
				--ts-line-height: 20px;
				--ts-product-font-size: 14px;
				--ts-product-line-height: 18px;
				--ts-product-price-font-size: 13px;
				--ts-product-price-line-height: 16px;
				--ts-single-product-font-size: 40px;
				--ts-single-product-line-height: 40px;
				--ts-btn-font-size: 14px;
				--ts-btn-line-height: 16px;
				--ts-blogs-font-size: 15px;
				--ts-menu-font-size: 15px;
				--ts-menu-2-font-size: 15px;
			}
		}

		@media only screen and (max-width: 991px) {
			:root {
				--ts-menu-font-size: 14px;
				--ts-menu-2-font-size: 14px;
			}
		}

		@media only screen and (max-width: 767px) {
			:root {
				--ts-logo-width: 133px;
			}

			.header-sticky.is-sticky {
				--ts-logo-width: 133px;
			}
		}

		table.group_table .woocommerce-grouped-product-list-item__label a,
		.ts-fbt-form .item .product-name,
		.woocommerce ul.cart_list li .product-name a,
		.woocommerce ul.product_list_widget li .product-name a,
		.woocommerce ul.product_list_widget li .ts-wg-meta>a,
		.woocommerce .products .product .product-name {
			display: -webkit-box;
			-webkit-box-orient: vertical;
			-webkit-line-clamp: 2;
			overflow: hidden;
		}
	</style>

	{{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/b1088.css"
		media="all" /> --}}
    <link rel="stylesheet"
    href="{{ asset('assets/cache/minify/b1088.css') }}"
		media="all" />

	<script type="text/template"
		id="tmpl-variation-template"> <div class="woocommerce-variation-description">@{{{ data.variation.variation_description }}}</div> <div class="woocommerce-variation-price">@{{{ data.variation.price_html }}}</div> <div class="woocommerce-variation-availability">@{{{ data.variation.availability_html }}}</div> </script>
	<script type="text/template"
		id="tmpl-unavailable-variation-template"> <p role="alert">Sorry, this product is unavailable. Please choose a different combination.</p> </script>

    {{-- <script src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/3c626.js"></script> --}}
    <script src="{{ asset('assets/cache/minify/3c626.js') }}"></script>

	<!-- <script type="text/javascript"
		id="wc-add-to-cart-js-extra"> /* <![CDATA[ */ var wc_add_to_cart_params = { "ajax_url": "\/cozycorner-serif\/wp-admin\/admin-ajax.php", "wc_ajax_url": "\/cozycorner-serif\/?wc-ajax=%%endpoint%%", "i18n_view_cart": "View cart", "cart_url": "https:\/\/demo.theme-sky.com\/cozycorner-serif\/cart\/", "is_cart": "", "cart_redirect_after_add": "no" }; /* ]]> */
    </script>-->

    {{-- <script src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/48558.js"></script> --}}
    <script src="{{ asset('assets/cache/minify/48558.js') }}"></script>

	<script type="text/javascript"
		id="woocommerce-js-extra"> /* <![CDATA[ */ var woocommerce_params = { "ajax_url": "\/cozycorner-serif\/wp-admin\/admin-ajax.php", "wc_ajax_url": "\/cozycorner-serif\/?wc-ajax=%%endpoint%%", "i18n_password_show": "Show password", "i18n_password_hide": "Hide password" }; /* ]]> */ </script>

        {{-- <script src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/c8b2c.js"></script> --}}
        <script src="{{ asset('assets/cache/minify/c8b2c.js') }}"></script>

	<script type="text/javascript"
		id="wc-cart-fragments-js-extra"> /* <![CDATA[ */ var wc_cart_fragments_params = { "ajax_url": "\/cozycorner-serif\/wp-admin\/admin-ajax.php", "wc_ajax_url": "\/cozycorner-serif\/?wc-ajax=%%endpoint%%", "cart_hash_key": "wc_cart_hash_d0708d48475149e8f1b2dd0b5855fd3f", "fragment_name": "wc_fragments_d0708d48475149e8f1b2dd0b5855fd3f", "request_timeout": "5000" }; /* ]]> */ </script>

    {{-- <script src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/1834f.js"></script> --}}
	<script src="{{ asset('assets/cache/minify/1834f.js') }}"></script>

	<script type="text/javascript"
		id="wp-util-js-extra"> /* <![CDATA[ */ var _wpUtilSettings = { "ajax": { "url": "\/cozycorner-serif\/wp-admin\/admin-ajax.php" } }; /* ]]> */ </script>

    {{-- <script src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/92f95.js"></script> --}}
	<script src="{{ asset('assets/cache/minify/92f95.js') }}"></script>

	<script type="text/javascript"
		id="wc-add-to-cart-variation-js-extra"> /* <![CDATA[ */ var wc_add_to_cart_variation_params = { "wc_ajax_url": "\/cozycorner-serif\/?wc-ajax=%%endpoint%%", "i18n_no_matching_variations_text": "Sorry, no products matched your selection. Please choose a different combination.", "i18n_make_a_selection_text": "Please select some product options before adding this product to your cart.", "i18n_unavailable_text": "Sorry, this product is unavailable. Please choose a different combination.", "i18n_reset_alert_text": "Your selection has been reset. Please select some product options before adding this product to your cart." }; /* ]]> */ </script>

    {{-- <script src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/be64a.js"></script> --}}
	<script src="{{ asset('assets/cache/minify/be64a.js') }}"></script>

	<link rel="https://api.w.org/" href="https://demo.theme-sky.com/cozycorner-serif/wp-json/" />
	<link rel="alternate" title="JSON" type="application/json"
		href="https://demo.theme-sky.com/cozycorner-serif/wp-json/wp/v2/pages/10764" />
	<link rel="EditURI" type="application/rsd+xml" title="RSD"
		href="https://demo.theme-sky.com/cozycorner-serif/xmlrpc.php?rsd" />
	<meta name="generator" content="WordPress 6.8.3" />
	<meta name="generator" content="WooCommerce 10.0.4" />
	<link rel="canonical" href="https://demo.theme-sky.com/cozycorner-serif/home-04-serif/" />
	<link rel='shortlink' href='https://demo.theme-sky.com/cozycorner-serif/?p=10764' />
	<link rel="alternate" title="oEmbed (JSON)" type="application/json+oembed"
		href="https://demo.theme-sky.com/cozycorner-serif/wp-json/oembed/1.0/embed?url=https%3A%2F%2Fdemo.theme-sky.com%2Fcozycorner-serif%2Fhome-04-serif%2F" />
	<link rel="alternate" title="oEmbed (XML)" type="text/xml+oembed"
		href="https://demo.theme-sky.com/cozycorner-serif/wp-json/oembed/1.0/embed?url=https%3A%2F%2Fdemo.theme-sky.com%2Fcozycorner-serif%2Fhome-04-serif%2F&#038;format=xml" />
	<meta name="generator" content="Redux 4.5.7" />

    <meta name="description" content="Merto - Elementor Multipurpose WooCommerce Theme" />

    <noscript>
		<style>
			.woocommerce-product-gallery {
				opacity: 1 !important;
			}
		</style>
	</noscript>

	<meta name="generator"
		content="Elementor 3.30.3; features: additional_custom_breakpoints; settings: css_print_method-external, google_font-enabled, font_display-auto">

    <style>
		.e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload),
		.e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload) * {
			background-image: none !important;
		}

		@media screen and (max-height: 1024px) {

			.e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload),
			.e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload) * {
				background-image: none !important;
			}
		}

		@media screen and (max-height: 640px) {

			.e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload),
			.e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload) * {
				background-image: none !important;
			}
		}
	</style>

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<meta name="generator"
		content="Powered by Slider Revolution 6.7.35 - responsive, Mobile-Friendly Slider Plugin for WordPress with comfortable drag and drop interface." />
	<link rel="icon"
		href="{{ asset('assets/uploads/2025/07/cropped-favicon-serif-32x32.png') }}"
		sizes="32x32" />
	<link rel="icon"
		href="{{ asset('assets/uploads/2025/07/cropped-favicon-serif-192x192.png') }}"
		sizes="192x192" />
	<link rel="apple-touch-icon"
		href="{{ asset('assets/uploads/2025/07/cropped-favicon-serif-180x180.png') }}" />
	<meta name="msapplication-TileImage"
		content="{{ asset('assets/uploads/2025/07/cropped-favicon-serif-270x270.png') }}" />

        {{-- slider -do not remove--}}
	<script> window._tpt ??= {}; window.SR7 ??= {}; _tpt.R ??= {}; _tpt.R.fonts ??= {}; _tpt.R.fonts.customFonts ??= {}; SR7.devMode = false; SR7.F ??= {}; SR7.G ??= {}; SR7.LIB ??= {}; SR7.E ??= {}; SR7.E.gAddons ??= {}; SR7.E.php ??= {}; SR7.E.nonce = '6777346412'; SR7.E.ajaxurl = 'https://demo.theme-sky.com/cozycorner-serif/wp-admin/admin-ajax.php'; SR7.E.resturl = 'https://demo.theme-sky.com/cozycorner-serif/wp-json/'; SR7.E.slug_path = 'revslider/revslider.php'; SR7.E.slug = 'revslider'; SR7.E.plugin_url = 'http://demo.theme-sky.com/cozycorner-serif/wp-content/plugins/revslider/'; SR7.E.wp_plugin_url = 'https://demo.theme-sky.com/cozycorner-serif/wp-content/plugins/'; SR7.E.revision = '6.7.35'; SR7.E.fontBaseUrl = '//fonts.googleapis.com/css2?family='; SR7.G.breakPoints = [1400, 1280, 992, 768]; SR7.E.modules = ['module', 'page', 'slide', 'layer', 'draw', 'animate', 'srtools', 'canvas', 'defaults', 'carousel', 'navigation', 'media', 'modifiers', 'migration']; SR7.E.libs = ['WEBGL']; SR7.E.css = ['csslp', 'cssbtns', 'cssfilters', 'cssnav', 'cssmedia']; SR7.E.resources = {}; SR7.E.ytnc = false; SR7.JSON ??= {}; /*! Slider Revolution 7.0 - Page Processor */ !function () { "use strict"; window.SR7 ??= {}, window._tpt ??= {}, SR7.version = "Slider Revolution 6.7.16", _tpt.getMobileZoom = () => _tpt.is_mobile ? document.documentElement.clientWidth / window.innerWidth : 1, _tpt.getWinDim = function (t) { _tpt.screenHeightWithUrlBar ??= window.innerHeight; let e = SR7.F?.modal?.visible && SR7.M[SR7.F.module.getIdByAlias(SR7.F.modal.requested)]; _tpt.scrollBar = window.innerWidth !== document.documentElement.clientWidth || e && window.innerWidth !== e.c.module.clientWidth, _tpt.winW = _tpt.getMobileZoom() * window.innerWidth - (_tpt.scrollBar || "prepare" == t ? _tpt.scrollBarW ?? _tpt.mesureScrollBar() : 0), _tpt.winH = _tpt.getMobileZoom() * window.innerHeight, _tpt.winWAll = document.documentElement.clientWidth }, _tpt.getResponsiveLevel = function (t, e) { SR7.M[e]; return _tpt.closestGE(t, _tpt.winWAll) }, _tpt.mesureScrollBar = function () { let t = document.createElement("div"); return t.className = "RSscrollbar-measure", t.style.width = "100px", t.style.height = "100px", t.style.overflow = "scroll", t.style.position = "absolute", t.style.top = "-9999px", document.body.appendChild(t), _tpt.scrollBarW = t.offsetWidth - t.clientWidth, document.body.removeChild(t), _tpt.scrollBarW }, _tpt.loadCSS = async function (t, e, s) { return s ? _tpt.R.fonts.required[e].status = 1 : (_tpt.R[e] ??= {}, _tpt.R[e].status = 1), new Promise(((i, n) => { if (_tpt.isStylesheetLoaded(t)) s ? _tpt.R.fonts.required[e].status = 2 : _tpt.R[e].status = 2, i(); else { const o = document.createElement("link"); o.rel = "stylesheet"; let l = "text", r = "css"; o["type"] = l + "/" + r, o.href = t, o.onload = () => { s ? _tpt.R.fonts.required[e].status = 2 : _tpt.R[e].status = 2, i() }, o.onerror = () => { s ? _tpt.R.fonts.required[e].status = 3 : _tpt.R[e].status = 3, n(new Error(`Failed to load CSS: ${t}`)) }, document.head.appendChild(o) } })) }, _tpt.addContainer = function (t) { const { tag: e = "div", id: s, class: i, datas: n, textContent: o, iHTML: l } = t, r = document.createElement(e); if (s && "" !== s && (r.id = s), i && "" !== i && (r.className = i), n) for (const [t, e] of Object.entries(n)) "style" == t ? r.style.cssText = e : r.setAttribute(`data-${t}`, e); return o && (r.textContent = o), l && (r.innerHTML = l), r }, _tpt.collector = function () { return { fragment: new DocumentFragment, add(t) { var e = _tpt.addContainer(t); return this.fragment.appendChild(e), e }, append(t) { t.appendChild(this.fragment) } } }, _tpt.isStylesheetLoaded = function (t) { let e = t.split("?")[0]; return Array.from(document.querySelectorAll('link[rel="stylesheet"], link[rel="preload"]')).some((t => t.href.split("?")[0] === e)) }, _tpt.preloader = { requests: new Map, preloaderTemplates: new Map, show: function (t, e) { if (!e || !t) return; const { type: s, color: i } = e; if (s < 0 || "off" == s) return; const n = `preloader_${s}`; let o = this.preloaderTemplates.get(n); o || (o = this.build(s, i), this.preloaderTemplates.set(n, o)), this.requests.has(t) || this.requests.set(t, { count: 0 }); const l = this.requests.get(t); clearTimeout(l.timer), l.count++, 1 === l.count && (l.timer = setTimeout((() => { l.preloaderClone = o.cloneNode(!0), l.anim && l.anim.kill(), void 0 !== _tpt.gsap ? l.anim = _tpt.gsap.fromTo(l.preloaderClone, 1, { opacity: 0 }, { opacity: 1 }) : l.preloaderClone.classList.add("sr7-fade-in"), t.appendChild(l.preloaderClone) }), 150)) }, hide: function (t) { if (!this.requests.has(t)) return; const e = this.requests.get(t); e.count--, e.count < 0 && (e.count = 0), e.anim && e.anim.kill(), 0 === e.count && (clearTimeout(e.timer), e.preloaderClone && (e.preloaderClone.classList.remove("sr7-fade-in"), e.anim = _tpt.gsap.to(e.preloaderClone, .3, { opacity: 0, onComplete: function () { e.preloaderClone.remove() } }))) }, state: function (t) { if (!this.requests.has(t)) return !1; return this.requests.get(t).count > 0 }, build: (t, e = "#ffffff", s = "") => { if (t < 0 || "off" === t) return null; const i = parseInt(t); if (t = "prlt" + i, isNaN(i)) return null; if (_tpt.loadCSS(SR7.E.plugin_url + "public/css/preloaders/t" + i + ".css", "preloader_" + t), isNaN(i) || i < 6) { const n = `background-color:${e}`, o = 1 === i || 2 == i ? n : "", l = 3 === i || 4 == i ? n : "", r = _tpt.collector();["dot1", "dot2", "bounce1", "bounce2", "bounce3"].forEach((t => r.add({ tag: "div", class: t, datas: { style: l } }))); const d = _tpt.addContainer({ tag: "sr7-prl", class: `${t} ${s}`, datas: { style: o } }); return r.append(d), d } { let n = {}; if (7 === i) { let t; e.startsWith("#") ? (t = e.replace("#", ""), t = `rgba(${parseInt(t.substring(0, 2), 16)}, ${parseInt(t.substring(2, 4), 16)}, ${parseInt(t.substring(4, 6), 16)}, `) : e.startsWith("rgb") && (t = e.slice(e.indexOf("(") + 1, e.lastIndexOf(")")).split(",").map((t => t.trim())), t = `rgba(${t[0]}, ${t[1]}, ${t[2]}, `), t && (n.style = `border-top-color: ${t}0.65); border-bottom-color: ${t}0.15); border-left-color: ${t}0.65); border-right-color: ${t}0.15)`) } else 12 === i && (n.style = `background:${e}`); const o = [10, 0, 4, 2, 5, 9, 0, 4, 4, 2][i - 6], l = _tpt.collector(), r = l.add({ tag: "div", class: "sr7-prl-inner", datas: n }); Array.from({ length: o }).forEach((() => r.appendChild(l.add({ tag: "span", datas: { style: `background:${e}` } })))); const d = _tpt.addContainer({ tag: "sr7-prl", class: `${t} ${s}` }); return l.append(d), d } } }, SR7.preLoader = { show: (t, e) => { "off" !== (SR7.M[t]?.settings?.pLoader?.type ?? "off") && _tpt.preloader.show(e || SR7.M[t].c.module, SR7.M[t]?.settings?.pLoader ?? { color: "#fff", type: 10 }) }, hide: (t, e) => { "off" !== (SR7.M[t]?.settings?.pLoader?.type ?? "off") && _tpt.preloader.hide(e || SR7.M[t].c.module) }, state: (t, e) => _tpt.preloader.state(e || SR7.M[t].c.module) }, _tpt.prepareModuleHeight = function (t) { window.SR7.M ??= {}, window.SR7.M[t.id] ??= {}, "ignore" == t.googleFont && (SR7.E.ignoreGoogleFont = !0); let e = window.SR7.M[t.id]; if (null == _tpt.scrollBarW && _tpt.mesureScrollBar(), e.c ??= {}, e.states ??= {}, e.settings ??= {}, e.settings.size ??= {}, t.fixed && (e.settings.fixed = !0), e.c.module = document.querySelector("sr7-module#" + t.id), e.c.adjuster = e.c.module.getElementsByTagName("sr7-adjuster")[0], e.c.content = e.c.module.getElementsByTagName("sr7-content")[0], "carousel" == t.type && (e.c.carousel = e.c.content.getElementsByTagName("sr7-carousel")[0]), null == e.c.module || null == e.c.module) return; t.plType && t.plColor && (e.settings.pLoader = { type: t.plType, color: t.plColor }), void 0 === t.plType || "off" === t.plType || SR7.preLoader.state(t.id) && SR7.preLoader.state(t.id, e.c.module) || SR7.preLoader.show(t.id, e.c.module), _tpt.winW || _tpt.getWinDim("prepare"), _tpt.getWinDim(); let s = "" + e.c.module.dataset?.modal; "modal" == s || "true" == s || "undefined" !== s && "false" !== s || (e.settings.size.fullWidth = t.size.fullWidth, e.LEV ??= _tpt.getResponsiveLevel(window.SR7.G.breakPoints, t.id), t.vpt = _tpt.fillArray(t.vpt, 5), e.settings.vPort = t.vpt[e.LEV], void 0 !== t.el && "720" == t.el[4] && t.gh[4] !== t.el[4] && "960" == t.el[3] && t.gh[3] !== t.el[3] && "768" == t.el[2] && t.gh[2] !== t.el[2] && delete t.el, e.settings.size.height = null == t.el || null == t.el[e.LEV] || 0 == t.el[e.LEV] || "auto" == t.el[e.LEV] ? _tpt.fillArray(t.gh, 5, -1) : _tpt.fillArray(t.el, 5, -1), e.settings.size.width = _tpt.fillArray(t.gw, 5, -1), e.settings.size.minHeight = _tpt.fillArray(t.mh ?? [0], 5, -1), e.cacheSize = { fullWidth: e.settings.size?.fullWidth, fullHeight: e.settings.size?.fullHeight }, void 0 !== t.off && (t.off?.t && (e.settings.size.m ??= {}) && (e.settings.size.m.t = t.off.t), t.off?.b && (e.settings.size.m ??= {}) && (e.settings.size.m.b = t.off.b), t.off?.l && (e.settings.size.p ??= {}) && (e.settings.size.p.l = t.off.l), t.off?.r && (e.settings.size.p ??= {}) && (e.settings.size.p.r = t.off.r), e.offsetPrepared = !0), _tpt.updatePMHeight(t.id, t, !0)) }, _tpt.updatePMHeight = (t, e, s) => { let i = SR7.M[t]; var n = i.settings.size.fullWidth ? _tpt.winW : i.c.module.parentNode.offsetWidth; n = 0 === n || isNaN(n) ? _tpt.winW : n; let o = i.settings.size.width[i.LEV] || i.settings.size.width[i.LEV++] || i.settings.size.width[i.LEV--] || n, l = i.settings.size.height[i.LEV] || i.settings.size.height[i.LEV++] || i.settings.size.height[i.LEV--] || 0, r = i.settings.size.minHeight[i.LEV] || i.settings.size.minHeight[i.LEV++] || i.settings.size.minHeight[i.LEV--] || 0; if (l = "auto" == l ? 0 : l, l = parseInt(l), "carousel" !== e.type && (n -= parseInt(e.onw ?? 0) || 0), i.MP = !i.settings.size.fullWidth && n < o || _tpt.winW < o ? Math.min(1, n / o) : 1, e.size.fullScreen || e.size.fullHeight) { let t = parseInt(e.fho) || 0, s = ("" + e.fho).indexOf("%") > -1; e.newh = _tpt.winH - (s ? _tpt.winH * t / 100 : t) } else e.newh = i.MP * Math.max(l, r); if (e.newh += (parseInt(e.onh ?? 0) || 0) + (parseInt(e.carousel?.pt) || 0) + (parseInt(e.carousel?.pb) || 0), void 0 !== e.slideduration && (e.newh = Math.max(e.newh, parseInt(e.slideduration) / 3)), e.shdw && _tpt.buildShadow(e.id, e), i.c.adjuster.style.height = e.newh + "px", i.c.module.style.height = e.newh + "px", i.c.content.style.height = e.newh + "px", i.states.heightPrepared = !0, i.dims ??= {}, i.dims.moduleRect = i.c.module.getBoundingClientRect(), i.c.content.style.left = "-" + i.dims.moduleRect.left + "px", !i.settings.size.fullWidth) return s && requestAnimationFrame((() => { n !== i.c.module.parentNode.offsetWidth && _tpt.updatePMHeight(e.id, e) })), void _tpt.bgStyle(e.id, e, window.innerWidth == _tpt.winW, !0); _tpt.bgStyle(e.id, e, window.innerWidth == _tpt.winW, !0), requestAnimationFrame((function () { s && requestAnimationFrame((() => { n !== i.c.module.parentNode.offsetWidth && _tpt.updatePMHeight(e.id, e) })) })), i.earlyResizerFunction || (i.earlyResizerFunction = function () { requestAnimationFrame((function () { _tpt.getWinDim(), _tpt.moduleDefaults(e.id, e), _tpt.updateSlideBg(t, !0) })) }, window.addEventListener("resize", i.earlyResizerFunction)) }, _tpt.buildShadow = function (t, e) { let s = SR7.M[t]; null == s.c.shadow && (s.c.shadow = document.createElement("sr7-module-shadow"), s.c.shadow.classList.add("sr7-shdw-" + e.shdw), s.c.content.appendChild(s.c.shadow)) }, _tpt.bgStyle = async (t, e, s, i, n) => { const o = SR7.M[t]; if ((e = e ?? o.settings).fixed && !o.c.module.classList.contains("sr7-top-fixed") && (o.c.module.classList.add("sr7-top-fixed"), o.c.module.style.position = "fixed", o.c.module.style.width = "100%", o.c.module.style.top = "0px", o.c.module.style.left = "0px", o.c.module.style.pointerEvents = "none", o.c.module.style.zIndex = 5e3, o.c.content.style.pointerEvents = "none"), null == o.c.bgcanvas) { let t = document.createElement("sr7-module-bg"), l = !1; if ("string" == typeof e?.bg?.color && e?.bg?.color.includes("{")) if (_tpt.gradient && _tpt.gsap) e.bg.color = _tpt.gradient.convert(e.bg.color); else try { let t = JSON.parse(e.bg.color); (t?.orig || t?.string) && (e.bg.color = JSON.parse(e.bg.color)) } catch (t) { return } let r = "string" == typeof e?.bg?.color ? e?.bg?.color || "transparent" : e?.bg?.color?.string ?? e?.bg?.color?.orig ?? e?.bg?.color?.color ?? "transparent"; if (t.style["background" + (String(r).includes("grad") ? "" : "Color")] = r, ("transparent" !== r || n) && (l = !0), o.offsetPrepared && (t.style.visibility = "hidden"), e?.bg?.image?.src && (t.style.backgroundImage = `url(${e?.bg?.image.src})`, t.style.backgroundSize = "" == (e.bg.image?.size ?? "") ? "cover" : e.bg.image.size, t.style.backgroundPosition = e.bg.image.position, t.style.backgroundRepeat = "" == e.bg.image.repeat || null == e.bg.image.repeat ? "no-repeat" : e.bg.image.repeat, l = !0), !l) return; o.c.bgcanvas = t, e.size.fullWidth ? t.style.width = _tpt.winW - (s && _tpt.winH < document.body.offsetHeight ? _tpt.scrollBarW : 0) + "px" : i && (t.style.width = o.c.module.offsetWidth + "px"), e.sbt?.use ? o.c.content.appendChild(o.c.bgcanvas) : o.c.module.appendChild(o.c.bgcanvas) } o.c.bgcanvas.style.height = void 0 !== e.newh ? e.newh + "px" : ("carousel" == e.type ? o.dims.module.h : o.dims.content.h) + "px", o.c.bgcanvas.style.left = !s && e.sbt?.use || o.c.bgcanvas.closest("SR7-CONTENT") ? "0px" : "-" + (o?.dims?.moduleRect?.left ?? 0) + "px" }, _tpt.updateSlideBg = function (t, e) { const s = SR7.M[t]; let i = s.settings; s?.c?.bgcanvas && (i.size.fullWidth ? s.c.bgcanvas.style.width = _tpt.winW - (e && _tpt.winH < document.body.offsetHeight ? _tpt.scrollBarW : 0) + "px" : preparing && (s.c.bgcanvas.style.width = s.c.module.offsetWidth + "px")) }, _tpt.moduleDefaults = (t, e) => { let s = SR7.M[t]; null != s && null != s.c && null != s.c.module && (s.dims ??= {}, s.dims.moduleRect = s.c.module.getBoundingClientRect(), s.c.content.style.left = "-" + s.dims.moduleRect.left + "px", s.c.content.style.width = _tpt.winW - _tpt.scrollBarW + "px", "carousel" == e.type && (s.c.module.style.overflow = "visible"), _tpt.bgStyle(t, e, window.innerWidth == _tpt.winW)) }, _tpt.getOffset = t => { var e = t.getBoundingClientRect(), s = window.pageXOffset || document.documentElement.scrollLeft, i = window.pageYOffset || document.documentElement.scrollTop; return { top: e.top + i, left: e.left + s } }, _tpt.fillArray = function (t, e) { let s, i; t = Array.isArray(t) ? t : [t]; let n = Array(e), o = t.length; for (i = 0; i < t.length; i++)n[i + (e - o)] = t[i], null == s && "#" !== t[i] && (s = t[i]); for (let t = 0; t < e; t++)void 0 !== n[t] && "#" != n[t] || (n[t] = s), s = n[t]; return n }, _tpt.closestGE = function (t, e) { let s = Number.MAX_VALUE, i = -1; for (let n = 0; n < t.length; n++)t[n] - 1 >= e && t[n] - 1 - e < s && (s = t[n] - 1 - e, i = n); return ++i } }();</script>

</head>


<body>

    <div id="page" class="hfeed site">
        @include("layouts.inc.frontend.navbar", ['categories' => \App\Models\Category::where('status','0')->get()])

        <main>
            @yield('content')
        </main>

        @include("layouts.inc.frontend.footer", ['categories' => \App\Models\Category::where('status','0')->get()])

    </div>

	<script> const lazyloadRunObserver = () => { const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`); const lazyloadBackgroundObserver = new IntersectionObserver((entries) => { entries.forEach((entry) => { if (entry.isIntersecting) { let lazyloadBackground = entry.target; if (lazyloadBackground) { lazyloadBackground.classList.add('e-lazyloaded'); } lazyloadBackgroundObserver.unobserve(entry.target); } }); }, { rootMargin: '200px 0px 200px 0px' }); lazyloadBackgrounds.forEach((lazyloadBackground) => { lazyloadBackgroundObserver.observe(lazyloadBackground); }); }; const events = ['DOMContentLoaded', 'elementor/lazyload/observe',]; events.forEach((event) => { document.addEventListener(event, lazyloadRunObserver); });</script>


       <!--  <script type="speculationrules">
        {
        "prefetch": [
            {
            "source": "document",
            "where": {
                "and": [
                { "href_matches": "/cozycorner-serif/.*" },
                {
                    "not": {
                    "href_matches": [
                        "/cozycorner-serif/wp-.*\\.php",
                        "/cozycorner-serif/wp-admin/.*",
                        "/cozycorner-serif/wp-content/uploads/.*",
                        "/cozycorner-serif/wp-content/.*",
                        "/cozycorner-serif/wp-content/plugins/.*",
                        "/cozycorner-serif/wp-content/themes/cozycorner/.*",
                        "/cozycorner-serif/.*\\?.+"
                    ]
                    }
                },
                { "not": { "selector_matches": "a[rel~='nofollow']" } },
                { "not": { "selector_matches": ".no-prefetch, .no-prefetch a" } }
                ]
            },
            "eagerness": "conservative"
            }
        ]
        }
        </script>-->

        <div id="to-top" class="scroll-button on">
	        <a class="scroll-button" href="javascript:void(0)" title="Back to Top">Back to Top</a>
        </div>

        <!-- mobile view menu -->
        <div id="group-icon-header" class="ts-floating-sidebar">
            <div class="ts-sidebar-content no-tab" style="top: 65px;">

                <div class="sidebar-content">
                    <div class="mobile-menu-wrapper ts-menu ts-mobile-menu-tab" id="tab-main-menu" style="overflow: auto;">
                        <div class="menu-main-mobile">
                            <nav class="mobile-menu">
                                <ul id="menu-menu-serif-1" class="menu">
                                    <li class="icon-furniture-seat-chair menu-item menu-item-type-custom menu-item-object-custom current-menu-item menu-item-10910 ts-megamenu ts-megamenu-columns-0 ts-megamenu-fullwidth parent">
                                        <a href="/home">
                                            <span class="menu-label">HOME</span></a>
                                    </li>
                                    <li
                                    class="icon-furniture-home-layout menu-item menu-item-type-custom menu-item-object-custom menu-item-10911 ts-megamenu ts-megamenu-columns-0 ts-megamenu-fullwidth parent">
                                        <a href="/about-us">
                                            <span class="menu-label">ABOUT</span></a>

                                    </li>
                                    <li
                                    class="menu-item menu-item-type-custom menu-item-object-custom menu-item-10912 ts-megamenu ts-megamenu-columns-0 ts-megamenu-fullwidth parent">
                                        <a href="">
                                            <span class="menu-label">CATEGORIES</span></a>
                                            <span class="ts-menu-drop-icon"></span>

                                        <ul class="sub-menu" style="display: none;">
                                            <li>
                                                <div class="ts-megamenu-widgets-container ts-megamenu-container">
                                                    <div data-elementor-type="wp-post" data-elementor-id="10998" class="elementor elementor-10998">
                                                        <div class="elementor-element elementor-element-9f323c2 e-flex e-con-boxed e-con e-parent e-lazyloaded" data-id="9f323c2" data-element_type="container">
                                                            <div class="e-con-inner">
                                                                <div class="elementor-element elementor-element-f496f13 e-con-full e-flex e-con e-child" data-id="f496f13" data-element_type="container">

                                                                    <div class="elementor-element elementor-element-9a9025f elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="9a9025f" data-element_type="widget" data-widget_type="icon-list.default">
                                                                        <div class="elementor-widget-container">
                                                                            @php
                                                                            $mainCategories = \App\Models\Category::orderBy('name')->get();
                                                                            @endphp
                                                                            <ul class="elementor-icon-list-items">
                                                                                @foreach ($mainCategories as $category)
                                                                                <li class="elementor-icon-list-item">
                                                                                    <a href="{{ url('collection/'. $category->slug) }}">{{ $category->name }}</a>
                                                                                </li>
                                                                                @endforeach
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <nav class="nav-top">
                            <ul id="menu-top-header-menu-1" class="menu">
                                <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-11546">
                                    <a href="/contact-us">Contact Us</a>
                                </li>
                                <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-10431">
                                    <a href="/blogs">Blog</a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    {{-- <div class="group-button-header">
                        <div class="meta-bottom">
                            <div class="header-language">
                                <div class="wpml-ls-statics-shortcode_actions wpml-ls wpml-ls-legacy-dropdown js-wpml-ls-legacy-dropdown">
                                    <ul>
                                        <li tabindex="0" class="wpml-ls-slot-shortcode_actions wpml-ls-item wpml-ls-item-en wpml-ls-current-language wpml-ls-first-item wpml-ls-item-legacy-dropdown">
                                            <a href="javascript: void(0)" class="js-wpml-ls-item-toggle wpml-ls-item-toggle">
                                                <span class="wpml-ls-native">English</span>
                                            </a>
                                            <ul class="wpml-ls-sub-menu">
                                                <li class="wpml-ls-slot-shortcode_actions wpml-ls-item wpml-ls-item-nl">
                                                    <a href="#" class="wpml-ls-link">
                                                        <span class="wpml-ls-native">Español</span>
                                                    </a>
                                                </li>
                                                <li class="wpml-ls-slot-shortcode_actions wpml-ls-item wpml-ls-item-de wpml-ls-last-item">
                                                    <a href="#" class="wpml-ls-link">
                                                        <span class="wpml-ls-native">Français</span>
                                                    </a>
                                                </li>
                                                <li class="wpml-ls-slot-shortcode_actions wpml-ls-item wpml-ls-item-de wpml-ls-last-item">
                                                    <a href="#" class="wpml-ls-link">
                                                        <span class="wpml-ls-native">Português</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="header-currency">
                                <div class="wcml_currency_switcher">
                                    <a href="javascript: void(0)" class="wcml-cs-active-currency">$ USD</a>
                                    <ul>
                                        <li><a href="#">€ EUR</a></li>
                                        <li><a href="#">£ GBP</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div> --}}
                </div>
            </div>
        </div>

        <div id="ts-search-sidebar" class="ts-floating-sidebar">
		<div class="overlay"></div>
		<div class="ts-sidebar-content">
			<span class="close"></span>
					<div class="ts-search-by-category">
			<h6>Search products</h6>

			{{-- <form action="https://demo.theme-sky.com/cozycorner-serif/" method="get"> --}}
			<form action=" " method="get">
				<div class="search-table">
					<div class="search-field search-content">
						<input type="text" value="" name="s" placeholder="Search for products" autocomplete="off">
						<input type="hidden" name="post_type" value="product">
						<div class="search-button">
							<input type="submit" title="Search" value="Search">
						</div>
					</div>
				</div>
			</form>

							<div class="ts-search-result-container woocommerce"></div>
					</div>
				</div>
	    </div>

        {{-- contact-us --}}
        {{-- <link
        rel="stylesheet"
        href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/89a7e.css"
        media="all"/> --}}
        <link rel="stylesheet" href="{{ asset('assets/cache/minify/89a7e.css') }}" media="all"/>
        {{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/99295.css"
            media="all" /> --}}
        <link rel="stylesheet" href="{{ asset('assets/cache/minify/99295.css') }}"
            media="all" />

        {{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/5cbbe.css"
            media="all" /> --}}
            <link rel="stylesheet" href="{{ asset('assets/cache/minify/5cbbe.css') }}"
            media="all" />


        <!-- <script>
            const lazyloadRunObserver = () => {
                const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`);
                const lazyloadBackgroundObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            let lazyloadBackground = entry.target;
                            if (lazyloadBackground) {
                                lazyloadBackground.classList.add('e-lazyloaded');
                            }
                            lazyloadBackgroundObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    rootMargin: '200px 0px 200px 0px'
                });
                lazyloadBackgrounds.forEach((lazyloadBackground) => {
                    lazyloadBackgroundObserver.observe(lazyloadBackground);
                });
            };
            const events = [
                'DOMContentLoaded'
                , 'elementor/lazyload/observe'
            , ];
            events.forEach((event) => {
                document.addEventListener(event, lazyloadRunObserver);
            });

        </script> -->

        <link rel="stylesheet" href="{{ asset('assets/cache/minify/0327b.css') }}" media="all">

        <link href="//fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,300&amp;display=swap" rel="stylesheet" property="stylesheet" media="all" type="text/css">

        <script>
            _tpt.R.fonts.customFonts['RevIcon'] = {
                "url": "\/\/demo.theme-sky.com\/cozycorner-serif\/wp-content\/plugins\/revslider\/public\/css\/fonts\/revicons\/css\/revicons.css"
                , "icon": true
                , "family": "revicons"
            };
            _tpt.R.fonts.domFonts = {
                "Cormorant+Garamond": {
                    "normal": [500, 600]
                    , "italic": [300]
                }
            };

        </script>

        <script type="text/javascript">
            (function() {
                var c = document.body.className;
                c = c.replace(/woocommerce-no-js/, 'woocommerce-js');
                document.body.className = c;
            })();

        </script>

        <link rel="stylesheet" href="{{ asset('assets/cache/minify/415d8.css') }}" media="all">

        <script type="text/javascript" id="ts-script-js-extra">
            /* <![CDATA[ */
            var themesky_params = {
                "ajax_uri": "\/cozycorner-serif\/wp-admin\/admin-ajax.php"
                , "blog_nonce": "b657b6bcaf"
                , "product_tabs_nonce": "34937d4993"
                , "elementor_lazy_load_nonce": "e44aaa46c6"
            };
            /* ]]> */

        </script>

        <script src="{{ asset('assets/cache/minify/1049f.js') }}"></script>



       <!-- <script type="text/javascript" id="ts-wishlist-js-extra">
            /* <![CDATA[ */
            var ts_wishlist_params = {
                "ajax_nonce": "0dc93bcd1c"
                , "wishlist_url": "https:\/\/demo.theme-sky.com\/cozycorner-serif\/wishlist\/"
                , "remove_wishlist_after_addedtocart": "1"
                , "added_to_cart_message": "<div class=\"woocommerce-notices-wrapper\"><div class=\"woocommerce-message\" role=\"alert\">Product added to cart successfully<\/div><\/div>"
                , "cookie_alert": "This feature is only available if your browser cookies are enabled"
                , "wait_alert": "Please wait until the previous task is finished!"
                , "cookie_name": "ts_wishlist"
                , "cookie_path": "\/cozycorner-serif\/"
                , "cookie_domain": ""
                , "cookie_secure": "1"
                , "has_cache": "1"
            };
            /* ]]> */

        </script>-->
        <script src="{{ asset('assets/cache/minify/13bf9.js') }}"></script>

        <script type="text/javascript" id="ts-compare-js-extra">
            /* <![CDATA[ */
            var ts_compare_params = {
                "ajax_nonce": "cdcaad4762"
                , "added_to_cart_message": "<div class=\"woocommerce-notices-wrapper\"><div class=\"woocommerce-message\" role=\"alert\">Product added to cart successfully<\/div><\/div>"
                , "full_alert": "Your compare table is full!"
                , "cookie_alert": "This feature is only available if your browser cookies are enabled"
                , "add_more_product_alert": "Please add more products to compare!"
                , "cookie_name": "ts_compare"
                , "cookie_path": "\/cozycorner-serif\/"
                , "cookie_domain": ""
                , "cookie_secure": "1"
                , "has_cache": "1"
                , "max_item": "3"
            };
            /* ]]> */

        </script>

        <script src="{{ asset('assets/cache/minify/c6367.js') }}"></script>
        {{-- <script src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/77a60.js"></script> --}}
        <script src="{{ asset('assets/cache/minify/77a60.js') }}"></script>
        {{-- <link rel="stylesheet" href="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/55328.css"
            media="all" /> --}}
        <link rel="stylesheet" href="{{ asset('assets/cache/minify/55328.css') }}"
            media="all" />

        <script type="text/javascript" id="wc-order-attribution-js-extra">
            /* <![CDATA[ */
            var wc_order_attribution = {
                "params": {
                    "lifetime": 1.0000000000000000818030539140313095458623138256371021270751953125e-5
                    , "session": 30
                    , "base64": false
                    , "ajaxurl": "https:\/\/demo.theme-sky.com\/cozycorner-serif\/wp-admin\/admin-ajax.php"
                    , "prefix": "wc_order_attribution_"
                    , "allowTracking": true
                }
                , "fields": {
                    "source_type": "current.typ"
                    , "referrer": "current_add.rf"
                    , "utm_campaign": "current.cmp"
                    , "utm_source": "current.src"
                    , "utm_medium": "current.mdm"
                    , "utm_content": "current.cnt"
                    , "utm_id": "current.id"
                    , "utm_term": "current.trm"
                    , "utm_source_platform": "current.plt"
                    , "utm_creative_format": "current.fmt"
                    , "utm_marketing_tactic": "current.tct"
                    , "session_entry": "current_add.ep"
                    , "session_start_time": "current_add.fd"
                    , "session_pages": "session.pgs"
                    , "session_count": "udata.vst"
                    , "user_agent": "udata.uag"
                }
            };
            /* ]]> */

        </script>

        <script src="{{ asset('assets/cache/minify/4fa4b.js') }}"></script>

        <script type="text/javascript" id="elementor-frontend-js-before">
            /* <![CDATA[ */
            var elementorFrontendConfig = {
                "environmentMode": {
                    "edit": false
                    , "wpPreview": false
                    , "isScriptDebug": false
                }
                , "i18n": {
                    "shareOnFacebook": "Share on Facebook"
                    , "shareOnTwitter": "Share on Twitter"
                    , "pinIt": "Pin it"
                    , "download": "Download"
                    , "downloadImage": "Download image"
                    , "fullscreen": "Fullscreen"
                    , "zoom": "Zoom"
                    , "share": "Share"
                    , "playVideo": "Play Video"
                    , "previous": "Previous"
                    , "next": "Next"
                    , "close": "Close"
                    , "a11yCarouselPrevSlideMessage": "Previous slide"
                    , "a11yCarouselNextSlideMessage": "Next slide"
                    , "a11yCarouselFirstSlideMessage": "This is the first slide"
                    , "a11yCarouselLastSlideMessage": "This is the last slide"
                    , "a11yCarouselPaginationBulletMessage": "Go to slide"
                }
                , "is_rtl": false
                , "breakpoints": {
                    "xs": 0
                    , "sm": 480
                    , "md": 768
                    , "lg": 993
                    , "xl": 1440
                    , "xxl": 1600
                }
                , "responsive": {
                    "breakpoints": {
                        "mobile": {
                            "label": "Mobile Portrait"
                            , "value": 767
                            , "default_value": 767
                            , "direction": "max"
                            , "is_enabled": true
                        }
                        , "mobile_extra": {
                            "label": "Mobile Landscape"
                            , "value": 880
                            , "default_value": 880
                            , "direction": "max"
                            , "is_enabled": false
                        }
                        , "tablet": {
                            "label": "Tablet Portrait"
                            , "value": 992
                            , "default_value": 1024
                            , "direction": "max"
                            , "is_enabled": true
                        }
                        , "tablet_extra": {
                            "label": "Tablet Landscape"
                            , "value": 1200
                            , "default_value": 1200
                            , "direction": "max"
                            , "is_enabled": true
                        }
                        , "laptop": {
                            "label": "Laptop"
                            , "value": 1440
                            , "default_value": 1366
                            , "direction": "max"
                            , "is_enabled": true
                        }
                        , "widescreen": {
                            "label": "Widescreen"
                            , "value": 2400
                            , "default_value": 2400
                            , "direction": "min"
                            , "is_enabled": false
                        }
                    }
                    , "hasCustomBreakpoints": true
                }
                , "version": "3.30.3"
                , "is_static": false
                , "experimentalFeatures": {
                    "additional_custom_breakpoints": true
                    , "container": true
                    , "nested-elements": true
                    , "home_screen": true
                    , "global_classes_should_enforce_capabilities": true
                    , "cloud-library": true
                    , "e_opt_in_v4_page": true
                }
                , "urls": {
                    "assets": "https:\/\/demo.theme-sky.com\/cozycorner-serif\/wp-content\/plugins\/elementor\/assets\/"
                    , "ajaxurl": "https:\/\/demo.theme-sky.com\/cozycorner-serif\/wp-admin\/admin-ajax.php"
                    , "uploadUrl": "https:\/\/demo.theme-sky.com\/cozycorner-serif\/wp-content\/uploads"
                }
                , "nonces": {
                    "floatingButtonsClickTracking": "f8c35786c9"
                }
                , "swiperClass": "swiper"
                , "settings": {
                    "page": []
                    , "editorPreferences": []
                }
                , "kit": {
                    "stretched_section_container": "#main"
                    , "active_breakpoints": ["viewport_mobile", "viewport_tablet", "viewport_tablet_extra", "viewport_laptop"]
                    , "viewport_mobile": 767
                    , "viewport_tablet": 992
                    , "viewport_tablet_extra": 1200
                    , "viewport_laptop": 1440
                    , "global_image_lightbox": "yes"
                    , "lightbox_enable_counter": "yes"
                    , "lightbox_enable_fullscreen": "yes"
                    , "lightbox_enable_zoom": "yes"
                    , "lightbox_enable_share": "yes"
                    , "lightbox_title_src": "title"
                    , "lightbox_description_src": "description"
                }
                , "post": {
                    "id": 10764
                    , "title": "Home%2004%20%E2%80%93%20Serif%20%E2%80%93%20CozyCorner"
                    , "excerpt": ""
                    , "featuredImage": false
                }
            };
            /* ]]> */

        </script>

    {{-- don't un-comment - the mobile view menu will not work --}}
	{{-- <script src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/16a9f.js"></script> --}}
	{{-- <script src="{{ asset('assets/cache/minify/16a9f.js') }}"></script> --}}

        <script src="{{ asset('assets/cache/minify/80791.js') }}">
        </script>
    {{-- <script src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/cec30.js"></script> --}}

        <span id="elementor-device-mode" class="elementor-screen-only"></span>

        <script type="text/javascript" id="cozycorner-script-js-extra">
            /* <![CDATA[ */
            var cozycorner_params = {
                "ajax_url": "\/cozycorner-serif\/wp-admin\/admin-ajax.php"
                , "sticky_header": "1"
                , "menu_overlay": "0"
                , "ajax_search": "1"
                , "show_cart_after_adding": "0"
                , "ajax_add_to_cart": "1"
                , "add_to_cart_effect": "show_popup"
                , "shop_loading_type": "ajax-pagination"
                , "flexslider": {
                    "rtl": false
                    , "animation": "fade"
                    , "smoothHeight": true
                    , "directionNav": false
                    , "controlNav": "thumbnails"
                    , "slideshow": false
                    , "animationSpeed": 250
                    , "animationLoop": false
                    , "allowOneSlide": false
                }
                , "zoom_options": []
                , "placeholder_form": {
                    "usernamePlaceholder": "Username or email address*"
                    , "passwordPlaceholder": "Password*"
                }
                , "slider_options": {
                    "loop": 1
                    , "auto_play": 1
                    , "show_nav": 0
                }
                , "search_nonce": "ab6027d96b"
                , "quickshop_nonce": "1c52c89da4"
                , "addtocart_nonce": "84d2676ba1"
                , "update_cart_nonce": "be1417a3c5"
                , "product_video_nonce": "cb5f189075"
            };
            /* ]]> */

        </script>

        <script src="{{ asset('assets/cache/minify/1d225.js') }}"></script>
        {{-- <script defer src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/cache/minify/e2cc6.js"></script> --}}
        <script defer src="{{ asset('assets/cache/minify/e2cc6.js') }}"></script>



        <div class="widget_shopping_cart_live_region screen-reader-text" role="status"></div>

        <sr7-fonttest-wrap aria-hidden="true">
            <span style="font-family: &quot;Cormorant Garamond&quot;, sans-serif; font-weight: 500;">BESbswy</span>
        </sr7-fonttest-wrap>


        <!-- JavaScript -->
        <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/alertify.min.js"></script>
        <script>
            window.addEventListener('message', event => {
                alertify.set('notifier', 'position', 'top-right');

                if (Array.isArray(event.detail) && event.detail.length > 0) {
                    const messageData = event.detail[0];

                    if (messageData.text && messageData.type) {
                        switch (messageData.type) {
                            case 'success':
                                alertify.success(messageData.text);
                                break;
                            case 'error':
                                alertify.error(messageData.text);
                                break;
                            case 'warning':
                                alertify.warning(messageData.text);
                                break;
                            case 'info':
                            default:
                                alertify.message(messageData.text);
                                break;
                        }
                    } else {
                        console.error('Invalid messageData structure', messageData);
                    }
                } else {
                    console.error('Invalid event.detail structure', event.detail);
                }
            });
        </script>

        <!--slider sr7 js-->
        <script src="{{asset('assets/plugins/elementor/assets/js/shared-frontend-handlers.30dc2f9c080845a413a6.bundle.min.js')}}"></script>
        <script src="{{asset('assets/plugins/elementor/assets/js/text-editor.c084ef86600b6f11690d.bundle.min.js')}}"></script>


        <script src="{{asset('build/assets/js/owl.carousel.min.js')}}"></script>

        <script src="{{asset('build/assets/exzoom/jquery.exzoom.js')}}"></script>


        @yield('script')

        @livewireScripts

        @stack('scripts')

</body>

</html>

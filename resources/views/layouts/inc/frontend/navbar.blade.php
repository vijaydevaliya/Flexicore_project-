<header class="ts-header has-language has-currency has-hotline has-social">
			<div class="overlay"></div>

			<div class="header-top">
				<div class="container">
					<div class="header-left">
						{{-- <div class="header-info">
							<div><i class="icon-tag"></i> Only this week <span class="amount">-20%</span> For all Sofas
								and Couches</div><i class="icon-arrow"></i>
							<div><a href="https://demo.theme-sky.com/cozycorner-serif/product-category/sofas/">Sofas and
									Couches</a></div>
						</div> --}}
					</div>
					{{-- <div class="header-right hidden-xs">
						<nav class="nav-top">
							<ul id="menu-top-header-menu" class="menu">
								<li id="menu-item-11547"
									class="menu-item menu-item-type-post_type menu-item-object-page menu-item-11547"><a
										href="/about-us">About Us</a>
								</li>
								<li id="menu-item-10431"
									class="menu-item menu-item-type-post_type menu-item-object-page menu-item-10431"><a
										href="/blogs">Blog</a></li>
								<li id="menu-item-11546"
									class="menu-item menu-item-type-post_type menu-item-object-page menu-item-11546"><a
										href="/contact-us">Contact
										Us</a></li>
							</ul>
						</nav>
						<div class="header-language-currency">
							<div class="header-language">
								<div
									class="wpml-ls-statics-shortcode_actions wpml-ls wpml-ls-legacy-dropdown js-wpml-ls-legacy-dropdown">
									<ul>
										<li tabindex="0"
											class="wpml-ls-slot-shortcode_actions wpml-ls-item wpml-ls-item-en wpml-ls-current-language wpml-ls-first-item wpml-ls-item-legacy-dropdown">
											<a href="javascript: void(0)"
												class="js-wpml-ls-item-toggle wpml-ls-item-toggle">
												<span class="wpml-ls-native">English</span>
											</a>
											<ul class="wpml-ls-sub-menu">
												<li class="wpml-ls-slot-shortcode_actions wpml-ls-item wpml-ls-item-nl">
													<a href="#" class="wpml-ls-link">
														<span class="wpml-ls-native">Español</span>
													</a>
												</li>
												<li
													class="wpml-ls-slot-shortcode_actions wpml-ls-item wpml-ls-item-de wpml-ls-last-item">
													<a href="#" class="wpml-ls-link">
														<span class="wpml-ls-native">Français</span>
													</a>
												</li>
												<li
													class="wpml-ls-slot-shortcode_actions wpml-ls-item wpml-ls-item-de wpml-ls-last-item">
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

			<div class="header-template header-sticky">
				<div class="header-middle">
					<div class="container">
						<div class="header-left">
							<div class="logo-wrapper">
								<div class="logo">
									<a href="/home">

                                    <img src="{{ asset('assets/logo/logo.png') }}" alt="logo" title="FLEXICORE" class="normal-logo">

                                    <img src="{{ asset('assets/logo/logo.png') }}" alt="logo" title="FLEXICORE" class="mobile-logo">

                                    <img src="{{ asset('assets/logo/logo.png') }}" alt="logo" title="FLEXICORE" class="sticky-logo">

									</a>
								</div>
							</div>
						</div>

						<div class="menu-wrapper hidden-xs">
							<div class="ipad-menu-toggle">
								<span></span>
								<span></span>
								<span></span>
							</div>

							<div class="ts-menu">
                        <nav class="main-menu pc-menu ts-mega-menu-wrapper">
                            <ul id="menu-menu-serif" class="menu">
                                <li id="menu-item-10910" class="icon-furniture-seat-chair menu-item menu-item-type-custom menu-item-object-custom menu-item-10910 hide ts-megamenu ts-megamenu-columns-0 ts-megamenu-fullwidth parent">
                                    <a href="{{ url('/home') }}"><span class="menu-label">HOME
                                        </span></a>
                                </li>
                                <li id="menu-item-10911" class="icon-furniture-home-layout menu-item menu-item-type-custom menu-item-object-custom menu-item-10911 hide ts-megamenu ts-megamenu-columns-0 ts-megamenu-fullwidth parent">
                                    <a href="{{ url('/about-us') }}"><span class="menu-label">ABOUT</span></a>
                                </li>
                                <li id="menu-item-10912" class="menu-item parent" style="position: relative;">
                                    <a href="">
                                        <span class="menu-label">CATEGORIES</span>
                                        <span class="ts-menu-drop-icon"></span>
                                        {{-- <span style="margin-top: -9%" class="ts-menu-drop-icon dropdown-arrow"></span> --}}
                                    </a>
                                    <ul class="dropdown-menu simple-dropdown">
                                        @foreach ($categories as $category)
                                        <li class="dropdown-item">
                                            <a href="{{ url('collection/'. $category->slug) }}">{{ $category->name }}</a>
                                        </li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li id="menu-item-10913" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-10913 hide ts-megamenu ts-megamenu-columns-0 ts-megamenu-fullwidth parent">
                                    <a href="{{ url('/contact-us') }}"><span class="menu-label">CONTACT-US</span></a>
                                </li>
                                <li id="menu-item-10913" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-10913 hide ts-megamenu ts-megamenu-columns-0 ts-megamenu-fullwidth parent">
                                    <a href="{{ url('/blogs') }}"><span class="menu-label">BLOG</span></a>
                                </li>
                            </ul>
                        </nav>
                            </div>
						</div>

						<div class="header-right">
							<div class="ts-mobile-icon-toggle">
								<span></span>
								<span></span>
								<span></span>
							</div>

							{{-- <div class="search-button search-icon">
								<span class="icon"></span>
							</div> --}}

							{{-- <div class="my-account-wrapper hidden-xs">
                        <div class="ts-tiny-account-wrapper">
                            <div class="account-control">
                                <a class="login" href="{{ url('/profile') }}"></a>

                                <div class="account-dropdown-form dropdown-container">
                                    <div class="form-content">
                                        <form name="ts-login-form" id="ts-login-form" action="" method="post">

                                            <p class="login-email">
                                                <label for="user_email">E-mail address</label>
                                                <input type="text" name="email" id="user_login" autocomplete="username" class="input" value="" size="20" style="border-radius: 0%;">
                                            </p>
                                            <p class="login-password">
                                                <label for="user_pass">Password</label>
                                                <input type="password" name="password" id="user_pass" autocomplete="current-password" spellcheck="false" class="input" value="" size="20" style="border-radius: 0%;">
                                            </p>
                                            <p class="login-forget-password"><a class="forget-password"
                                                href="#">
                                                    forget the password</a></p>
                                            <p class="login-remember"><label><input name="rememberme" type="checkbox" id="rememberme" value="forever">
                                                    Remember Me</label></p>
                                            <p class="login-submit">
                                                <input type="submit" name="wp-submit" id="wp-submit" class="button button-primary" value="Log In" style="border-radius: 0%;">
                                                <input type="hidden" name="redirect_to"
                                                value="#">

                                            </p>
                                        </form>
                                        <div class="create-account-wrapper">
                                            <span>Not Register Than Register..?</span>
                                            <a class="create-account" href="{{ url('/register') }}">Register</a>
                                        </div>
                                        <div>
                                            <a class="dropdown-item" href="{{ url('/logout') }}">
                                                <i class="fa fa-sign-out"></i>Logout
                                            </a>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>

                            </div> --}}
						</div>
					</div>
				</div>
			</div>
</header>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        $('#search-input').on('input', function() {
            let query = $(this).val();

            if (query.length > 2) {
                $.ajax({
                    url: "{{ url('search/suggestions') }}"
, type: "GET"
, data: {
query: query
}
, success: function(data) {
$('#suggestions-list').empty().show();

// Loop through and show products
if (data.products.length) {
data.products.forEach(function(product) {
$('#suggestions-list').append('<li class="list-group-item suggestion-item" data-query="' + product.name + '">' + product.name + '</li>');
});
}

// Loop through and show categories
if (data.categories.length) {
data.categories.forEach(function(category) {
$('#suggestions-list').append('<li class="list-group-item suggestion-item" data-query="' + category.name + '">' + category.name + '</li>');
});
}

// Loop through and show brands
if (data.brands.length) {
data.brands.forEach(function(brand) {
$('#suggestions-list').append('<li class="list-group-item suggestion-item" data-query="' + brand.name + '">' + brand.name + '</li>');
});
}

// Loop through and show subcategories
if (data.subcategories.length) {
data.subcategories.forEach(function(subcategory) {
$('#suggestions-list').append('<li class="list-group-item suggestion-item" data-query="' + subcategory.name + '">' + subcategory.name + '</li>');
});
}
}
});
} else {
$('#suggestions-list').empty().hide();
}
});

// Hide the suggestions when the user clicks outside
$(document).on('click', function(e) {
if (!$(e.target).closest('#suggestions-list').length && !$(e.target).closest('#search-input').length) {
$('#suggestions-list').empty().hide();
}
});

// Redirect to search results page when a suggestion is clicked
$(document).on('click', '.suggestion-item', function() {
let query = $(this).data('query');
window.location.href = "{{ url('search') }}?search=" + encodeURIComponent(query);
});
});

</script>

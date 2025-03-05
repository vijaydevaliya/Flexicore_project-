<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include("layouts.inc.frontend.theme")

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- CSRF Token -->
	<meta name="csrf-token" content="{{ csrf_token() }}">

	<title>@yield('title')</title>

	<meta name="description" content="@yield('meta_description')">
	<meta name="keywords" content="@yield('meta_keyword')">
	<meta name="author" content="Mayur Chavda">

    <link rel="icon" href="{{ asset('logo/favicon.png') }}" type="image/x-icon">
	<!-- Fonts -->
	<link rel="dns-prefetch" href="//fonts.bunny.net">
	<link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
	<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

	{{-- custom css --}}
	{{-- <link rel="stylesheet" href="{{asset('build/assets/css/newcustom.css')}}"> --}}


	{{-- OWL carousel css & js --}}

	<link rel="stylesheet" href="{{asset('build/assets/css/owl.carousel.min.css')}}">
	<link rel="stylesheet" href="{{asset('build/assets/css/owl.theme.default.min.css')}}">

	{{-- exzoom --}}
	<link rel="stylesheet" href="{{asset('build/assets/exzoom/jquery.exzoom.css')}}">

    {{-- Map js & css --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


	<!-- Scripts -->
	@vite(['resources/sass/app.scss', 'resources/js/app.js'])

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<!-- CSS -->
	<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/alertify.min.css"/>
	<!-- Default theme -->
	<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/bootstrap.min.css"/>

    <style>

        /* General Notification Styles */
        .ajs-message {
            background-color: #2c3e50 !important; /* Dark blue-gray background */
            color: #ecf0f1 !important; /* Light gray text */
            font-family: 'Nunito', sans-serif;
            border: 1px solid #34495e !important; /* Subtle border for notifications */
            border-radius: 8px !important; /* Rounded corners */
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2); /* Add a subtle shadow */
            padding: 10px !important;
        }

        /* Success Notifications */
        .ajs-message.ajs-success {
            background-color: #27ae60 !important; /* Professional green */
            border-color: #1e8449 !important; /* Dark green border */
            color: #fff !important;
        }

        .ajs-message.ajs-success:before {
            content: "✔"; /* Checkmark icon */
            color: #fff;
            margin-right: 10px;
        }

        /* Error Notifications */
        .ajs-message.ajs-error {
            background-color: #e74c3c !important; /* Professional red */
            border-color: #c0392b !important; /* Dark red border */
            color: #fff !important;
        }

        .ajs-message.ajs-error:before {
            content: "✖"; /* Cross icon */
            color: #fff;
            margin-right: 10px;
        }

        /* Warning Notifications */
        .ajs-message.ajs-warning {
            background-color: #f39c12 !important; /* Warm orange */
            border-color: #e67e22 !important; /* Dark orange border */
            color: #fff !important;
        }

        .ajs-message.ajs-warning:before {
            content: "⚠"; /* Warning icon */
            color: #fff;
            margin-right: 10px;
        }

        /* Info Notifications */
        .ajs-message.ajs-info {
            background-color: #3498db !important; /* Professional blue */
            border-color: #2980b9 !important; /* Dark blue border */
            color: #fff !important;
        }

        .ajs-message.ajs-info:before {
            content: "ℹ"; /* Info icon */
            color: #fff;
            margin-right: 10px;
        }

        /* Button Customization */
        .ajs-button {
            background-color: #007bff !important; /* Bootstrap primary */
            color: #fff !important;
            border: none;
            border-radius: 6px !important;
            padding: 8px 12px;
            margin: 5px;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .ajs-button:hover {
            background-color: #0056b3 !important; /* Darker blue on hover */
            cursor: pointer;
        }

        .ajs-button.ajs-ok {
            background-color: #28a745 !important; /* Green for OK */
        }

        .ajs-button.ajs-cancel {
            background-color: #dc3545 !important; /* Red for Cancel */
        }

        /* Customize Notification Position */
        .ajs-message.ajs-visible {
            animation: slide-in 0.3s ease-out, fade-out 0.3s ease-in 5s forwards;
        }

        @keyframes slide-in {
            from {
                transform: translateX(100%);
            }
            to {
                transform: translateX(0);
            }
        }

        @keyframes fade-out {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
        }
    </style>
	@yield('style')
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.10.4/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.10.4/ScrollTrigger.min.js"></script>
    @livewireStyles
</head>
<body>
	<div id="app">
		@include("layouts.inc.frontend.navbar")

		<main >
			@yield('content')
		</main>

		@include("layouts.inc.frontend.footer")

	</div>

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

	<script src="{{asset('build/assets/js/owl.carousel.min.js')}}"></script>

	<script src="{{asset('build/assets/exzoom/jquery.exzoom.js')}}"></script>


	@yield('script')

	@livewireScripts

	@stack('scripts')
</body>
</html>

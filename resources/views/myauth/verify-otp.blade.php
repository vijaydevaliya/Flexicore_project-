@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<!-- Success message for OTP sent -->
<div id="successMessage" class="alert alert-success" style="display: none; color: green; margin-top: 10px;">
    OTP has been sent to your email.
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-lg">

                <div class="card-header text-center bg-warning">
                    <h4>OTP Verification</h4>
                </div>
                <div class="card-body">
                    <!-- OTP Verification Form -->
                    <form action="{{ url('verify-otp') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ session('email') }}">
                        <div class="mb-3">
                            <label for="otp" class="form-label">Enter OTP</label>
                            <input type="text" name="otp" class="form-control" required>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn w-100" style="background-color: {{$theme->button_color}}; color: {{$theme->text_color}};" >Verify OTP</button>
                            </div>
                        </div>
                    </form>

                    <!-- Resend OTP Form -->
                    <div class="col-12 mt-3">
                        <form action="{{ url('resend-otp') }}" method="POST" id="resendOtpForm">
                            @csrf
                            <input type="hidden" name="email" value="{{ session('email') }}">
                            <button type="button" id="resendOtpBtn" class="btn w-100 btn-primary" disabled>Resend OTP</button>
                        </form>
                    </div>

                    <!-- Error message for OTP verification failure -->
                    <div id="errorMessage" style="display: none; color: red; margin-top: 10px;">
                        {{ session('error') }}
                    </div>

                    <!-- OTP Timer -->
                    <p id="timer" style="color: red; font-size: 14px; margin-top: 15px;">
                        You can resend the OTP after <span id="countdown">30</span> seconds.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
 document.addEventListener("DOMContentLoaded", function () {
    let countdown = 30;  // Set initial countdown time
    let timerElement = document.getElementById("countdown");
    let resendButton = document.getElementById("resendOtpBtn");
    let successMessageElement = document.getElementById("successMessage");
    let errorMessageElement = document.getElementById("errorMessage");

    // Countdown timer logic
    function startCountdown() {
        let interval = setInterval(function () {
            countdown--;
            timerElement.textContent = countdown;

            if (countdown <= 0) {
                clearInterval(interval);
                resendButton.disabled = false;  // Enable button when countdown is over
                document.getElementById("timer").style.display = "none"; // Hide countdown text
            }
        }, 1000);
    }

    // Initialize the countdown immediately
    startCountdown();

    // Resend OTP Button Logic
    resendButton.addEventListener("click", function () {
        // Disable the button again
        resendButton.disabled = true;
        document.getElementById("timer").style.display = "block"; // Show countdown text again
        countdown = 30; // Reset countdown to 30 seconds
        startCountdown(); // Start the countdown

        // Make an AJAX request to resend the OTP
        fetch("{{ url('resend-otp') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                email: "{{ session('email') }}"
            })
        })
        .then(response => {
            return response.json(); // Parse the JSON response
        })
        .then(data => {
            if (data.success) {
                successMessageElement.style.display = "block";
                successMessageElement.textContent = "OTP has been sent to your email."; // Show success message
                setTimeout(function () {
                    successMessageElement.style.display = "none";
                }, 3000);
                errorMessageElement.style.display = "none"; // Hide error message if no error
            } else {
                alert(data.error); // Show the error if OTP wasn't sent
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert('There was an error while trying to resend the OTP.');
        });
    });
});



</script>

@endsection

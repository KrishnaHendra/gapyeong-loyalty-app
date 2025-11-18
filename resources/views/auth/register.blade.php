<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Responsive Bootstrap 4 Dashboard Template">
    <meta name="author" content="BootstrapDash">

    <title>Gapgyeong Korean BBQ - Registration</title>

    <link href="{{ asset('assets/master') }}/lib/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/master') }}/lib/ionicons/css/ionicons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/master') }}/lib/typicons.font/typicons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/master') }}/css/azia.css">

</head>

<body class="az-body">

    <div class="az-signin-wrapper">
        <div class="az-card-signin" style="height: 750px;">
            <div class="d-flex justify-content-center align-items-center mx-auto"
                style="width: 4rem; height: 4rem; background-color: #DC3444; border-radius: 1rem;">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="flex-shrink-0"
                    width="40" height="40" viewBox="0 0 24 24" fill="none"
                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 
             .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z">
                    </path>
                </svg>
            </div>


            <div class="az-signin-header">
                <div class="text-center">
                    <h2 class="text-danger mb-1">Gapyeong Korean BBQ</h2>
                    <p class="text-secondary">Create your account to get started</p>
                </div>

                <form id="formRegister" action="{{ url('register') }}" method="post">
                    @csrf
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="number" class="form-control" id="phone" name="phone" placeholder="Enter your phone number">
                    </div>
                    <div class="form-group">
                        <label>Date of birth</label>
                        <input type="date" class="form-control" id="dob" name="dob" placeholder="Enter your date of birth">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password">
                    </div>
                    <button id="btnRegister" class="btn btn-danger btn-block">Sign Up</button>
                </form>
            </div>
            <div class="az-signin-footer text-center">
                <p>Have an account? <a href="{{ url('login') }}" class="text-danger">Login here</a></p>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/master') }}/lib/jquery/jquery.min.js"></script>
    <script src="{{ asset('assets/master') }}/lib/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/master') }}/lib/ionicons/ionicons.js"></script>
    <script src="{{ asset('assets/master') }}/js/jquery.cookie.js" type="text/javascript"></script>
    <script src="{{ asset('assets/master') }}/js/jquery.cookie.js" type="text/javascript"></script>
    <script src="{{ asset('assets/master') }}/js/azia.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#formRegister').submit(function(e) {
                const name = $("#name").val();
                const phone = $("#phone").val();
                const dob = $("#dob").val();
                const email = $("#email").val();
                const password = $("#password").val();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (!name) {
                    alertMessage('Name is required!');
                    return false;
                }
                if (!phone) {
                    alertMessage('Phone number is required!');
                    return false;
                }
                if (!dob) {
                    alertMessage('Date of birth is required!');
                    return false;
                }
                if (!email) {
                    alertMessage('Email is required!');
                    return false;
                }
                if (!emailRegex.test(email)) {
                    alertMessage('Please enter a valid email address!');
                    return false;
                }
                if (!password) {
                    alertMessage('Password is required!');
                    return false;
                }
                if (password.length < 5) {
                    alertMessage('Password must be at least 5 characters!');
                    return false;
                }

                var formData = $(this).serialize();

                $.ajax({
                    method: "POST",
                    url: "{{ url('register') }}",
                    data: formData,
                    beforeSend: function() {
                        $('#btnRegister').attr('disabled', true);
                        $('#btnRegister').text('Please wait...')
                    },
                    success: function(data) {
                        console.log(data);
                        if (data.status) {
                            alertMessageSuccess(data.message);
                            setTimeout(function() {
                                window.location.href = '/login';
                            }, 2000);
                            return false;
                        }

                        $('#btnRegister').attr('disabled', false);
                        $('#btnRegister').text('Sign Up')
                        alertMessage(data.message);
                        return false;
                    }
                })

                e.preventDefault();
            })
        })

        function alertMessage(text) {
            return Swal.fire({
                title: "Error",
                text,
                icon: "error",
                confirmButtonColor: '#dc3545'
            });
        }

        function alertMessageSuccess(text) {
            return Swal.fire({
                title: "Success",
                text,
                icon: "success",
            });
        }
    </script>
</body>

</html>
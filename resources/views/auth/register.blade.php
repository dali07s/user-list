<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Your App</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome (for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(120deg, #f6d365 0%, #fda085 100%);
            min-height: 100vh;
        }
        .register-card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .register-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }
        .form-control:focus {
            border-color: #fda085;
            box-shadow: 0 0 0 0.25rem rgba(253, 160, 133, 0.25);
        }
        .btn-register {
            background: linear-gradient(90deg, #f6d365 0%, #fda085 100%);
            border: none;
        }
        .btn-register:hover {
            background: linear-gradient(90deg, #fda085 0%, #f6d365 100%);
        }
    </style>
</head>
<body class="d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="register-card bg-white p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold">Create Account</h2>
                        <p class="text-muted">Join us today</p>
                    </div>

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('user.store') }}">
                        @csrf

                        <!-- Username -->
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input 
                                    type="text" 
                                    id="username" 
                                    name="name" 
                                    class="form-control" 
                                    placeholder="johndoe" 
                                    value="{{ old('name') }}" 
                                    
                                    autofocus
                                >
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    class="form-control" 
                                    placeholder="your@email.com" 
                                    value="{{ old('email') }}" 
                                   
                                >
                            </div>
                        </div>

                         <!-- age -->
                        <div class="mb-3">
                            <label for="age" class="form-label">Age</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input 
                                    type="number" 
                                    id="age" 
                                    name="age" 
                                    class="form-control" 
                                    placeholder="25"
                                    
                                   
                                >
                            </div>
                        </div>
                        {{-- jender --}}
                        
                        {{-- <div class="mb-3">
                            <label for="jender" class="form-label">Jender</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input 
                                    type="text" 
                                    id="jender" 
                                    name="jender" 
                                    class="form-control" 
                                    placeholder="male"
                                   
                                >
                            </div>
                        </div> --}}

                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <select 
                                    id="gender" 
                                    name="gender" 
                                    class="form-select"   
                                >
                                <option value="male">select a gender</option>
                                <option value="male">male</option>
                                <option value="female">female</option>
                                </select>
                            </div>
                        </div>


                         <!-- region -->
                        <div class="mb-3">
                            <label for="nationalty" class="form-label">Country</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input 
                                    type="text" 
                                    id="nationalty" 
                                    name="nationalty" 
                                    class="form-control" 
                                    placeholder="Algeria"
                                >
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="form-control" 
                                    placeholder="••••••••" 
                                   
                                >
                            </div>
                            <div class="form-text">Minimum 8 characters</div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input 
                                    type="password" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    class="form-control" 
                                    placeholder="••••••••" 
                                    required
                                >
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-register text-white w-100 py-2 mb-3 fw-bold">
                            Create Account
                        </button>

                        <!-- Login Link -->
                        <div class="text-center">
                            <p class="text-muted">Already have an account? 
                                <a href="{{ route('welcome') }}" class="text-decoration-none fw-bold">Sign in</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
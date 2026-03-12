<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AmbaCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-blue-custom {
            background-color: #2563eb;
            position: relative;
            overflow: hidden;
        }
        /* Dekorasi lingkaran di background */
        .bg-blue-custom::after {
            content: "";
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 300px;
            height: 300px;
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        input::placeholder {
            color: #9ca3af;
        }
    </style>
</head>
<body class="bg-white h-screen overflow-hidden">
    <div class="flex h-full w-full">
        <div class="hidden lg:flex w-1/2 items-center justify-center p-12">
            <div class="text-center">
                <img src="https://undraw.co/api/illustrations/svg/health_signup" alt="AmbaCare Illustration" class="w-3/4 mx-auto">
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center bg-blue-custom">
            <div class="bg-white p-10 rounded-2xl shadow-2xl w-full max-w-md mx-6">
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Hello!</h2>
                <p class="text-gray-500 mb-8">Sign in to your account</p>

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm">
                        @foreach ($errors->all() as $error)
                            <p>⚠️ {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="/login" method="POST">
                    @csrf
                    <div class="mb-5 relative">
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Email Address" 
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <div class="mb-3 relative">
                        <input type="password" id="password" name="password" placeholder="Password" 
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-3.5 text-gray-400 hover:text-blue-600 transition-colors">
                            <span id="eye-icon">👁️</span>
                        </button>
                    </div>

                    <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center text-sm text-gray-500 cursor-pointer group">
                            <input type="checkbox" id="show-pw-check" class="mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500"> 
                            <span class="group-hover:text-blue-600">Show Password</span>
                        </label>
                        
                        <a href="javascript:void(0)" onclick="simulateForgotPassword()" class="text-sm text-gray-400 hover:text-blue-600 font-medium">Forgot Password?</a>
                    </div>

                    <button type="submit" 
                            class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition duration-300 shadow-lg shadow-blue-200 active:scale-95">
                        Login
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        const checkbox = document.getElementById('show-pw-check');

        // Fungsi klik ikon mata
        function togglePassword() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.textContent = '🙈';
                checkbox.checked = true;
            } else {
                passwordInput.type = 'password';
                eyeIcon.textContent = '👁️';
                checkbox.checked = false;
            }
        }

        // Fungsi klik checkbox
        checkbox.addEventListener('change', function() {
            passwordInput.type = this.checked ? 'text' : 'password';
            eyeIcon.textContent = this.checked ? '🙈' : '👁️';
        });

        // Simulasi Forgot Password
        function simulateForgotPassword() {
            const simulatedEmail = "admin@ambacare.com"; 
            const simulatedPassword = "password123";      
            
            alert(
                "🔐 [SIMULASI RECOVERY]\n\n" +
                "Sistem menemukan akun Anda:\n" +
                "Email: " + simulatedEmail + "\n" +
                "Password: " + simulatedPassword + "\n\n" +
                "Silakan gunakan data ini untuk login."
            );
            
            // Otomatis isi ke form agar user tidak capek ketik
            document.getElementById('email').value = simulatedEmail;
            document.getElementById('password').value = simulatedPassword;
        }
    </script>
</body>
</html>
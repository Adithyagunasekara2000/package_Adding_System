<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package System - Welcome</title>
    <!-- Load Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Apply the Inter font globally */
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Custom gradient background */
        .bg-gradient-custom {
            background: linear-gradient(135deg, #1f2937 0%, #0f172a 100%);
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#6366f1', /* Indigo 500 */
                        'primary-dark': '#4f46e5',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-custom min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-xl text-center p-8 sm:p-12 bg-white/5 backdrop-blur-sm border border-white/10 rounded-3xl shadow-2xl">
        
        <!-- Main Title and Accent -->
        <div class="mb-10">
            <h1 class="text-5xl sm:text-7xl font-extrabold text-white leading-tight mb-4 tracking-tighter">
                Welcome to 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-indigo-300">
                    Package System
                </span>
            </h1>
            <p class="text-xl text-indigo-200/80 font-light">
                Your platform for managing and accessing exclusive package content.
            </p>
        </div>

        <!-- Authentication Links -->
        <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
            
            @guest
                {{-- If user is NOT logged in --}}
                <a href="{{ route('login') }}" 
                   class="inline-flex items-center justify-center px-8 py-3 text-lg font-semibold text-white transition duration-300 bg-primary rounded-full shadow-lg shadow-primary/30 hover:bg-primary-dark transform hover:scale-[1.03] focus:outline-none focus:ring-4 focus:ring-primary/50">
                    Login
                </a>
                
                <a href="{{ route('register') }}" 
                   class="inline-flex items-center justify-center px-8 py-3 text-lg font-semibold text-primary transition duration-300 bg-white border-2 border-primary rounded-full hover:bg-indigo-50 transform hover:scale-[1.03] focus:outline-none focus:ring-4 focus:ring-primary/50">
                    Register
                </a>
                
            @else
                {{-- If user IS logged in --}}
                <a href="{{ route('user.dashboard') }}" 
                   class="inline-flex items-center justify-center px-8 py-3 text-lg font-semibold text-white transition duration-300 bg-primary rounded-full shadow-lg shadow-primary/30 hover:bg-primary-dark transform hover:scale-[1.03] focus:outline-none focus:ring-4 focus:ring-primary/50">
                    Go to Dashboard
                </a>
                
                <form action="{{ route('logout') }}" method="POST" class="inline-block">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center justify-center px-8 py-3 text-lg font-semibold text-red-300 transition duration-300 border-2 border-red-500/50 bg-transparent rounded-full hover:bg-red-500/10 transform hover:scale-[1.03] focus:outline-none focus:ring-4 focus:ring-red-500/50">
                        Logout
                    </button>
                </form>
                
            @endguest
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Unavailable</title>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('icon/favicon-16x16.png') }}">


    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .title-text {
            font-size: clamp(2rem, 6vw, 6rem); /* min: 2rem, preferred: 6vw, max: 6rem */
        }
        .subtitle-text {
            font-size: clamp(1rem, 3vw, 2rem); /* min: 1rem, preferred: 3vw, max: 2rem */
        }
        .btn-text {
            font-size: clamp(0.9rem, 2.5vw, 1.2rem); /* min: 0.9rem, preferred: 2.5vw, max: 1.2rem */
        }
    </style>
</head>
<body class="bg-[#f0f2f5] flex flex-col min-h-screen">

    <!-- Header Banner -->
    <header class="bg-[#1877f2] py-4 px-6 flex items-center">
        <h1 class="text-white text-[2rem] font-bold" style="font-family: 'Klavika', Arial, Helvetica, sans-serif;">
            facebook
        </h1>
    </header>

    <!-- Main Body -->
    <main class="flex-grow flex items-center justify-center px-6 text-center">
        <div>
            <p class="title-text text-[#000000] font-bold mb-4 opacity-50">This Page is Unavailable.</p>
            <p class="subtitle-text text-gray-700 mb-6">
                404 Page Not Found
            </p>
            <a href="{{ url('/') }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition duration-300 btn-text inline-block">
                Back to Login
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#f0f2f5] py-6 text-sm text-gray-600 px-4 mt-[110px]">
        <div class="max-w-5xl mx-auto text-center">

            <!-- Language Section -->
            <div class="space-x-2 mb-3">
                <span>English (US)</span>
                <span>Filipino</span>
                <span>Bisaya</span>
                <span>Español</span>
                <span>日本語</span>
                <span>한국어</span>
                <span>中文(简体)</span>
                <span>العربية</span>
                <span>Português (Brasil)</span>
                <span>Français (France)</span>
                <span>Deutsch</span>
            </div>

            <!-- Links Section -->
            <div class="space-x-2 mb-3">
                <span>Sign Up</span>
                <span>Log In</span>
                <span>Messenger</span>
                <span>Facebook Lite</span>
                <span>Video</span>
                <span>Meta Pay</span>
                <span>Meta Store</span>
                <span>Meta Quest</span>
                <span>Ray-Ban Meta</span>
                <span>Meta AI</span>
                <span>more content</span>
                <span>Instagram</span>
                <span>Threads</span>
                <span>Voting Information Center</span>
                <span>Privacy Policy</span>
                <span>Privacy Center</span>
                <span>About</span>
                <span>Create ad</span>
                <span>Create Page</span>
                <span>Developers</span>
                <span>Careers</span>
                <span>Cookies</span>
                <span>Ad choices</span>
                <span>Terms</span>
                <span>Help</span>
                <span>Contact Uploading & Non-Users</span>
                <span>Settings</span>
                <span>Activity log</span>
            </div>

            <!-- Copyright -->
            <p class="text-xs mt-2">Meta © 2025</p>
        </div>
    </footer>

</body>
</html>

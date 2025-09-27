<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to Login...</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <div class="gradient-bg flex items-center justify-center p-4">
        <div class="text-center text-white">
            <div class="mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-white bg-opacity-20 rounded-full mb-4">
                    <i class="fas fa-crown text-white text-3xl"></i>
                </div>
                <h1 class="text-3xl font-bold mb-2">Membership App</h1>
                <p class="text-lg opacity-90">Redirecting to login page...</p>
            </div>
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-white mx-auto"></div>
        </div>
    </div>

    <script>
        // Redirect to login page after a short delay
        setTimeout(() => {
            window.location.href = "{{ route('login') }}";
        }, 1000);
    </script>
</body>
</html>
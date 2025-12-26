<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Santa's Surveillance Feed</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/htmx.org@1.9.10"></script>
    
    <style>
        /* Cute font */
        @import url('https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap');
        body { font-family: 'Fredoka', sans-serif; }
    </style>
</head>
<body class="bg-red-50 text-slate-800">

    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur shadow-sm p-4 text-center">
        <h1 class="text-2xl font-bold text-red-600">🎅 Santa's Live Feed</h1>
        <p class="text-xs text-gray-500">Updating every 5 seconds...</p>
    </header>

    <main class="p-4 pb-20"
          hx-get="{{ route('feed') }}" 
          hx-trigger="load, every 5s" 
          hx-swap="innerHTML">
        
        <div class="text-center mt-10">
            <span class="animate-pulse">Connecting to North Pole... ❄️</span>
        </div>

    </main>

</body>
</html>
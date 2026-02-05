<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monster Dex</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-900 text-stone-200 p-8 font-serif">
    
    <div class="max-w-4xl mx-auto">
        <h1 class="text-5xl font-black uppercase tracking-tighter italic mb-8 border-b-8 border-red-900 pb-2">
            Monster Dex
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($monsters as $monster)
                <div class="bg-stone-800 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] p-4 hover:-translate-y-1 transition-transform">
                    <h2 class="text-2xl font-bold uppercase border-b-2 border-stone-600 mb-4">{{ $monster->name }}</h2>
                    
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="font-bold text-stone-500 uppercase text-xs">HP</span>
                            <span class="font-mono text-xl">{{ $monster->hp }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-bold text-stone-500 uppercase text-xs">Initiative</span>
                            <span class="font-mono text-xl">{{ $monster->initiative }}</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-2 border-t-2 border-black flex justify-center">
                        <span class="px-3 py-1 bg-stone-700 text-[10px] font-bold uppercase tracking-widest">
                            Total Stats: {{ $monster->hp + $monster->initiative }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
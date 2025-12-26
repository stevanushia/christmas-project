<div class="grid gap-6">
    @foreach($photos as $photo)
    <div class="bg-white p-3 rounded-xl shadow-lg transform rotate-{{ rand(-2, 2) }} transition hover:scale-105">
        
        <div class="rounded-lg overflow-hidden border-2 border-gray-100">
            <img src="{{ asset('storage/' . $photo->image_path) }}" class="w-full h-auto object-cover" loading="lazy">
        </div>

        <div class="mt-3">
            <div class="flex justify-between items-center mb-1">
                <span class="text-xs font-bold uppercase tracking-wider 
                    {{ $photo->verdict == 'naughty' ? 'text-red-500' : ($photo->verdict == 'nice' ? 'text-green-500' : 'text-purple-500') }}">
                    [{{ $photo->verdict }}]
                </span>
                <span class="text-[10px] text-gray-400">{{ $photo->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-sm leading-tight text-gray-700">"{{ $photo->caption }}"</p>
        </div>
    </div>
    @endforeach
</div>
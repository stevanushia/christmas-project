<form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" class="p-6 flex flex-col gap-4 h-screen justify-center">
    @csrf
    
    <h2 class="text-xl font-bold text-center">📸 Report Evidence</h2>

    <label class="w-full h-64 border-4 border-dashed border-red-300 rounded-2xl flex flex-col items-center justify-center cursor-pointer bg-red-50 hover:bg-red-100 transition">
        <span class="text-4xl">📷</span>
        <span class="mt-2 text-sm text-gray-500">Tap to snap</span>
        <input type="file" name="photo" class="hidden" onchange="this.form.submit()" capture="environment">
    </label>

    <p class="text-center text-xs text-gray-400">Photo uploads instantly upon selection</p>
</form>
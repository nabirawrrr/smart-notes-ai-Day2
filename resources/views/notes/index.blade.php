@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <h2 class="text-3xl font-bold">Notes</h2>
    <p class="text-slate-500 mt-2">Buat Catatanmu jadi lebih berwarna</p>

    <x-card>
        <h3 class="text-lg font-bold mb-6">Tambahkan Catatan</h3>
        <div class="space-y-4">
            <div>
                <label class="block mb-2">Judul</label>
                <input type="text" name="title" class="w-full border rounded-lg px-4 py-2">
            </div>
            <div>
                <label class="block mb-2">Isi Catatan</label>
                <textarea rows="6" name="content" class="w-full border rounded-lg px-4 py-2"></textarea>
            </div>
        </div>
        <x-button class="mt-4">Simpan</x-button>
    </x-card>

    <x-card>
        <h3 class="text-lg font-semibold mb-4">Upload Catatan</h3>
        <input type="file" class="block w-full border rounded-lg px-4 py-2">
        <p class="text-slate-500 mt-2">Upload Catatan Yang ingin anda simpulkan</p>
    </x-card>

    <div>
        <h3 class="text-xl font-bold mb-4 mt-8">Catatan Saya</h3>

        <div class="space-y-6">
            <x-card>
                <h4 class="font-bold text-lg mb-2">Belajar Laravel</h4>
                <p id="content-1" class="text-slate-800">Saya sedang belajar laravel</p>

                <div class="flex gap-3 mt-4 items-stretch">
                    <button onclick="generateSummary('content-1', 'result-1')" class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-2 text-sm font-semibold max-w-[120px] transition-all">
                        Simpulkan Menggunakan AI
                    </button>

                    <div id="result-1" class="hidden flex-1 bg-slate-50 rounded-lg p-4 border border-slate-100 text-sm"></div>

                    <button class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg px-4 py-2 text-sm font-semibold max-w-[100px] transition-all">
                        Buat Quiz dengan AI
                    </button>
                    <button class="bg-red-600 hover:bg-red-700 text-white rounded-lg px-4 py-2 text-sm font-semibold transition-all">
                        Hapus
                    </button>
                </div>
            </x-card>

            <x-card>
                <h4 class="font-bold text-lg mb-2">Belajar Node JS</h4>
                <p id="content-2" class="text-slate-800">Saya sedang belajar Node JS dengan framework Next JS</p>

                <div class="flex gap-3 mt-4 items-stretch">
                    <button onclick="generateSummary('content-2', 'result-2')" class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-2 text-sm font-semibold max-w-[120px] transition-all">
                        Simpulkan Menggunakan AI
                    </button>

                    <div id="result-2" class="hidden flex-1 bg-slate-50 rounded-lg p-4 border border-slate-100 text-sm"></div>

                    <button class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg px-4 py-2 text-sm font-semibold max-w-[100px] transition-all">
                        Buat Quiz dengan AI
                    </button>
                    <button class="bg-red-600 hover:bg-red-700 text-white rounded-lg px-4 py-2 text-sm font-semibold transition-all">
                        Hapus
                    </button>
                </div>
            </x-card>
        </div>
    </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
    async function generateSummary(contentId, resultDivId) {
        const contentText = document.getElementById(contentId).innerText;
        const resultDiv = document.getElementById(resultDivId);
        
        // Tampilkan kotak dengan flex agar mendesak tombol lain
        resultDiv.classList.remove('hidden');
        resultDiv.classList.add('block');
        resultDiv.innerHTML = '<span class="animate-pulse">⏳ AI sedang mengetik...</span>';

        try {
            const response = await fetch('/notes/summary', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ content: contentText })
            });

            const reader = response.body.getReader();
            const decoder = new TextDecoder("utf-8");
            
            // Format judul persis kayak di gambar referensi
            resultDiv.innerHTML = '<div class="font-bold text-blue-600 mb-2">✨ Summary AI:</div><div id="streamed-text-' + resultDivId + '" class="italic text-slate-600 leading-relaxed"></div>';
            
            const textContainer = document.getElementById('streamed-text-' + resultDivId);

            while (true) {
                const { done, value } = await reader.read();
                if (done) break; 
                textContainer.innerHTML += decoder.decode(value, { stream: true });
            }
        } catch (error) {
            resultDiv.innerHTML = '<span class="text-red-500">Maaf, terjadi kesalahan saat menghubungi AI.</span>';
        }
    }
</script>
@endsection
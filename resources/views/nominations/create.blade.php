<x-app-layout>
    <div class="max-w-lg mx-auto mt-10">
        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('nominations.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block mb-1">يرجى إرفاق الملف الانتخابي بصيغة PDF</label>
                <input type="file" name="pdf_file" accept="application/pdf" class="border rounded p-2 w-full" required="true">
                @error('pdf_file')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">    
                <label class="block mb-1">يرجى إرفاق السيرة الذاتية بصيغة PDF</label>
                <input type="file" name="cv_file" accept="application/pdf" class="border rounded p-2 w-full" required="true">
                @error('cv_file')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="ms-3 bg-orange-500 hover:bg-orange-600 focus:ring-orange-400 text-white px-6 py-2 rounded-lg">
                تسليم نموذج الترشح
            </button>
        </form>
    </div>
</x-app-layout>
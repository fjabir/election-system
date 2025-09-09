<x-app-layout>
    <div class="max-w-4xl mx-auto mt-10" dir="rtl">
        {{-- رسائل التنبيه --}}
        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('votes.store') }}">
            @csrf
            <h2 class="text-xl font-bold mb-6 text-gray-800">اختر بالضبط 9 مرشحين:</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($candidates as $candidate)
                    <div class="bg-white shadow rounded-lg p-4 flex flex-col items-center text-center border hover:shadow-lg transition">
                        <input type="checkbox" 
                               name="votes[]" 
                               value="{{ $candidate->id }}" 
                               class="mb-3 w-5 h-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">

                        <h3 class="text-lg font-semibold text-gray-900 mb-3">
                            {{ $candidate->name }}
                        </h3>

                        @if($candidate->nomination && $candidate->nomination->pdf_path)
                            <!-- <a href="{{ asset('storage/' . $candidate->nomination->pdf_path) }}" 
                               target="_blank" 
                               class="bg-blue-500 hover:bg-blue-600 text-white text-sm py-2 px-4 rounded shadow">
                                عرض الملف
                            </a> -->
                            <a href="{{ route('view.pdf', basename($candidate->nomination->pdf_path)) }}" 
                               target="_blank" 
                               class="bg-blue-500 hover:bg-blue-600 text-white text-sm py-2 px-4 rounded shadow">
                               عرض الملف
                            </a>
                        @else
                            <span class="text-gray-500 text-sm">لا يوجد ملف</span>
                        @endif
                    </div>
                @endforeach
            </div>

            @error('votes')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror

            <div class="mt-8 text-center">
                <button type="submit" 
                        class="ms-3 bg-orange-500 hover:bg-orange-600 focus:ring-orange-400 text-white px-6 py-2 rounded-lg">
                    إرسال الأصوات
                </button>
            </div>
        </form>
    </div>

    <script>
        // التأكد من اختيار 9 فقط
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('input[name="votes[]"]');
            checkboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    const checkedCount = document.querySelectorAll('input[name="votes[]"]:checked').length;
                    if (checkedCount > 9) {
                        this.checked = false;
                        alert('يمكنك اختيار 9 مرشحين فقط.');
                    }
                });
            });
        });
    </script>
</x-app-layout>

<x-app-layout>
    <div class="max-w-6xl mx-auto mt-10 px-4" dir="rtl">
        {{-- رسائل التنبيه --}}
        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">نتائج التصويت</h2>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Chart --}}
            <div class="bg-white shadow rounded-lg p-6 flex justify-center items-center">
                <div class="w-full" style="max-height: 400px;">
                    <canvas id="votesChart"></canvas>
                </div>
            </div>

            {{-- Results Table --}}
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="w-full text-right">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-4 py-3">الترتيب</th>
                            <th class="px-4 py-3">اسم المرشح</th>
                            <th class="px-4 py-3">عدد الأصوات</th>
                            <th class="px-4 py-3">ملف الترشيح</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $rank = 1; @endphp
                        @foreach($results as $candidate)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3 font-bold text-gray-700">{{ $rank++ }}</td>
                                <td class="px-4 py-3">{{ $candidate->name }}</td>
                                <td class="px-4 py-3 text-green-600 font-semibold">{{ $candidate->total_votes }}</td>
                                <td class="px-4 py-3">
                                    @if($candidate->pdf_path)
                                        <a href="{{ asset('storage/' . $candidate->pdf_path) }}" target="_blank" class="bg-blue-500 text-white px-3 py-1 rounded text-sm">عرض الملف</a>
                                    @else
                                        <span class="text-gray-500 text-sm">لا يوجد</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('votesChart').getContext('2d');
        const chartData = {
            labels: @json($results->pluck('name')),
            datasets: [{
                label: 'عدد الأصوات',
                data: @json($results->pluck('total_votes')),
                backgroundColor: [
                    '#4F46E5', '#16A34A', '#F59E0B', '#EF4444', '#3B82F6',
                    '#10B981', '#F97316', '#8B5CF6', '#EC4899', '#14B8A6'
                ],
                borderWidth: 1
            }]
        };

        new Chart(ctx, {
            type: 'bar',
            data: chartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    </script>
</x-app-layout>

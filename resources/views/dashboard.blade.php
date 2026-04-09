<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ana Panel') }}
        </h2>
    </x-slot>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Kan Şekeri Trend Grafiği -->
            @if(isset($chartData) && $chartData->isNotEmpty())
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <h3 class="text-lg font-medium mb-4">Kan Şekeri Trendi</h3>
                    <div style="position: relative; height:300px; width:100%">
                        <canvas id="glucoseChart"></canvas>
                    </div>
                </div>
            </div>
            @endif

            <!-- Hızlı Veri Girişi Formu -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <h3 class="text-lg font-medium mb-4">Yeni Kan Şekeri Ölçümü Ekle</h3>
                    
                    @if (session('success'))
                        <div class="mb-4 text-green-600 font-medium bg-green-100 p-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="mb-4 text-red-600 bg-red-100 p-3 rounded">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('glucose.store') }}" class="space-y-4">
                        @csrf
                        
                        <div class="flex flex-col md:flex-row md:items-end gap-4">
                            <!-- Kan Şekeri Değeri -->
                            <div class="flex-1">
                                <x-input-label for="level" value="Değer (mg/dL)" />
                                <x-text-input id="level" class="block mt-1 w-full text-2xl py-3" type="number" name="level" :value="old('level')" required autofocus placeholder="Örn: 95" />
                            </div>
                            
                            <!-- Ölçüm Zamanı -->
                            <div class="flex-1">
                                <x-input-label for="measured_at" value="Ölçüm Zamanı (Boş bırakırsanız şu an)" />
                                <x-text-input id="measured_at" class="block mt-1 w-full py-3" type="datetime-local" name="measured_at" :value="old('measured_at')" />
                            </div>
                        </div>

                        <!-- İsteğe Bağlı Notlar -->
                        <div>
                            <x-input-label for="notes" value="Notlar (İsteğe Bağlı)" />
                            <x-text-input id="notes" class="block mt-1 w-full" type="text" name="notes" :value="old('notes')" placeholder="Kendinizi nasıl hissettiğinizi vs. yazabilirsiniz." />
                        </div>

                        <!-- Hızlı Butonlar -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4">
                            <button type="submit" name="type" value="Açlık" class="p-4 bg-blue-100 hover:bg-blue-200 text-blue-800 font-bold rounded-xl border border-blue-300 transition shadow-sm text-center">
                                <span class="block text-2xl mb-1">🍽️</span>
                                Açlık Şekeri
                            </button>
                            <button type="submit" name="type" value="Tokluk" class="p-4 bg-green-100 hover:bg-green-200 text-green-800 font-bold rounded-xl border border-green-300 transition shadow-sm text-center">
                                <span class="block text-2xl mb-1">🍔</span>
                                Tokluk Şekeri
                            </button>
                            <button type="submit" name="type" value="Gece" class="p-4 bg-indigo-100 hover:bg-indigo-200 text-indigo-800 font-bold rounded-xl border border-indigo-300 transition shadow-sm text-center">
                                <span class="block text-2xl mb-1">🌙</span>
                                Gece Şekeri
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Geçmiş Kayıtlar -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <h3 class="text-lg font-medium mb-4">Geçmiş Ölçümler</h3>
                    
                    @if($readings->isEmpty())
                        <div class="text-gray-500 text-center py-6">
                            Henüz bir kayıt girmediniz.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 border rounded-lg">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarih</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tür</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Değer</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notlar</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İşlem</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($readings as $reading)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $reading->measured_at->format('d.m.Y H:i') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($reading->type === 'Açlık')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">🍽️ Açlık</span>
                                                @elseif($reading->type === 'Tokluk')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">🍔 Tokluk</span>
                                                @else
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">🌙 Gece</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $reading->level > 140 ? 'text-red-600' : ($reading->level < 70 ? 'text-yellow-600' : 'text-green-600') }}">
                                                {{ $reading->level }} mg/dL
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                                                {{ $reading->notes ?? '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <form method="POST" action="{{ route('glucose.destroy', $reading) }}" onsubmit="return confirm('Bu ölçümü silmek istediğinize emin misiniz?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Sil</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
            
        </div>
    </div>

    @if(isset($chartData) && $chartData->isNotEmpty())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var ctx = document.getElementById('glucoseChart').getContext('2d');
            var rawData = {!! json_encode($chartData) !!};
            
            var labels = rawData.map(item => item.tarih);
            var dataPoints = rawData.map(item => item.deger);
            
            var pointColors = rawData.map(item => {
                if (item.tur === 'Açlık') return '#3b82f6';
                if (item.tur === 'Tokluk') return '#22c55e';
                return '#6366f1';
            });

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Kan Şekeri (mg/dL)',
                        data: dataPoints,
                        borderColor: '#9ca3af',
                        backgroundColor: pointColors,
                        pointBackgroundColor: pointColors,
                        pointBorderColor: pointColors,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        borderWidth: 2,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: false,
                            suggestedMin: 50,
                            suggestedMax: 200
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    var idx = context.dataIndex;
                                    var point = rawData[idx];
                                    return point.deger + ' mg/dL (' + point.tur + ')';
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    @endif
</x-app-layout>

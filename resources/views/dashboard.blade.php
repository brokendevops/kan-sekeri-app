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

            <!-- Tarih Filtre Çubuğu -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 flex flex-wrap items-center gap-2">
                    <span class="text-sm font-medium text-gray-600 mr-2">Dönem:</span>
                    @foreach(['today' => 'Bugün', '7days' => 'Son 7 Gün', '30days' => 'Son 30 Gün', '90days' => 'Son 90 Gün', 'all' => 'Tümü'] as $key => $label)
                        <a href="{{ route('dashboard', ['filter' => $key]) }}"
                           class="px-3 py-1.5 rounded-full text-sm font-medium transition
                               {{ $filter === $key
                                   ? 'bg-blue-600 text-white shadow'
                                   : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            {{ $label }}
                        </a>
                    @endforeach

                    <!-- Özel Tarih Aralığı -->
                    <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2 ml-auto">
                        <input type="hidden" name="filter" value="custom">
                        <input type="date" name="date_from" value="{{ $dateFrom }}"
                               class="text-sm border border-gray-300 rounded-md px-2 py-1.5 focus:ring-blue-500 focus:border-blue-500">
                        <span class="text-gray-400 text-sm">→</span>
                        <input type="date" name="date_to" value="{{ $dateTo }}"
                               class="text-sm border border-gray-300 rounded-md px-2 py-1.5 focus:ring-blue-500 focus:border-blue-500">
                        <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition">Uygula</button>
                    </form>
                </div>
            </div>

            <!-- İstatistik Kartları -->
            @if($totalCount > 0)
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <!-- Tahmini A1C -->
                <div class="md:col-span-1 bg-gradient-to-br from-purple-600 to-indigo-600 rounded-xl p-4 text-white shadow-md flex flex-col justify-between">
                    <div class="text-xs font-semibold uppercase tracking-wide opacity-80">Tahmini A1C</div>
                    <div class="text-3xl font-bold mt-1">{{ $estimatedA1c ?? '—' }}<span class="text-base font-normal opacity-80">%</span></div>
                    <div class="text-xs opacity-70 mt-1">Son {{ $totalCount }} ölçüm ortalamasına göre*</div>
                </div>
                <!-- Ortalama -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-blue-800 shadow-sm flex flex-col justify-between">
                    <div class="text-xs font-semibold uppercase tracking-wide opacity-70">Ortalama</div>
                    <div class="text-2xl font-bold mt-1">{{ $avgGlucose ? round($avgGlucose) : '—' }}</div>
                    <div class="text-xs opacity-60">mg/dL</div>
                </div>
                <!-- En Yüksek -->
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-red-800 shadow-sm flex flex-col justify-between">
                    <div class="text-xs font-semibold uppercase tracking-wide opacity-70">En Yüksek</div>
                    <div class="text-2xl font-bold mt-1">{{ $maxGlucose ?? '—' }}</div>
                    <div class="text-xs opacity-60">mg/dL</div>
                </div>
                <!-- En Düşük -->
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-green-800 shadow-sm flex flex-col justify-between">
                    <div class="text-xs font-semibold uppercase tracking-wide opacity-70">En Düşük</div>
                    <div class="text-2xl font-bold mt-1">{{ $minGlucose ?? '—' }}</div>
                    <div class="text-xs opacity-60">mg/dL</div>
                </div>
                <!-- Ölçüm Sayısı -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-gray-700 shadow-sm flex flex-col justify-between">
                    <div class="text-xs font-semibold uppercase tracking-wide opacity-70">Ölçüm</div>
                    <div class="text-2xl font-bold mt-1">{{ $totalCount }}</div>
                    <div class="text-xs opacity-60">kayıt</div>
                </div>
            </div>
            @endif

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

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('İçe Aktar (CSV / Excel / PDF)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    
                    <h3 class="text-lg font-medium mb-4">Cihazdan Veri Yükle</h3>
                    <p class="mb-4 text-gray-600">
                        Glükometre cihazınızdan aldığınız rapor dosyasını sisteme yükleyerek tüm geçmiş ölçümlerinizi tek seferde ekleyebilirsiniz.
                        Desteklenen formatlar: <strong>CSV, Excel (.xls, .xlsx) ve PDF</strong>.
                        <br><br>
                        <em>Not: İçerikteki veriler şu sırada olmalıdır: <code>measured_at (Y-m-d H:i:s), level (mg/dL), type (Açlık/Tokluk/Gece), notes</code></em>
                    </p>

                    @if (session('success'))
                        <div class="mb-4 text-green-600 font-medium bg-green-100 p-3 rounded border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 text-red-600 font-medium bg-red-100 p-3 rounded border border-red-200">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('glucose.processImport') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
                        @csrf
                        
                        <div class="flex items-center justify-center w-full">
                            <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-64 border-2 border-blue-300 border-dashed rounded-lg cursor-pointer bg-blue-50 hover:bg-blue-100 transition">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-12 h-12 mb-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-600"><span class="font-semibold text-blue-600">Yüklemek için tıklayın</span> veya sürükleyip bırakın</p>
                                    <p class="text-xs text-gray-500">CSV, XLS, XLSX veya PDF uzantılı dosyalar</p>
                                </div>
                                <input id="dropzone-file" type="file" name="import_file" class="hidden" accept=".csv, .xls, .xlsx, .pdf, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel, application/pdf" required onchange="document.getElementById('filename-display').innerText = this.files[0].name" />
                            </label>
                        </div> 
                        
                        <div id="filename-display" class="text-center font-medium text-gray-700 py-2"></div>
                        
                        <div class="mt-4 flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition shadow-md">
                                {{ __('Yükle ve Aktar') }}
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

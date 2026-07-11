<x-layout-dashboard title="Home">
    @if (session()->has('alert'))
        <x-alert>
            @slot('type', session('alert')['type'])
            @slot('msg', session('alert')['msg'])
        </x-alert>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4">
            <ul class="list-disc list-inside text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h5 class="text-xl font-semibold text-gray-900 tracking-tight">{{ __('Whatsapp Account') }}</h5>
            <p class="text-sm text-gray-400 mt-0.5">{{ __('Manage your connected devices') }}</p>
        </div>
        <button type="button"
            class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-medium text-white transition-all hover:shadow-lg"
            style="background-color: #075E54;"
            onmouseover="this.style.backgroundColor='#064e46'"
            onmouseout="this.style.backgroundColor='#075E54'"
            data-bs-toggle="modal" data-bs-target="#addDevice">
            <i class="ti ti-plus text-base"></i>
            {{ __('Add Device') }}
        </button>
    </div>

    <!-- Cards Grid -->
    @if ($numbers->total() == 0)
        <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-16 text-center">
            <div class="mx-auto flex flex-col items-center justify-center">
                <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
                    <i class="ti ti-device-mobile-off text-3xl text-gray-300"></i>
                </div>
                <p class="text-sm font-medium text-gray-500">{{ __('No Device added yet') }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ __('Click "Add Device" to get started') }}</p>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($numbers as $number)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 hover:shadow-md hover:border-gray-300 transition-all duration-200 group">
                    <!-- Card Top: Status + Delete -->
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium
                            {{ $number['status'] == 'Connected' ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $number['status'] == 'Connected' ? 'bg-green-500' : 'bg-red-500' }}"></span>
                            {{ $number['status'] }}
                        </span>
                    </div>

                    <!-- Card Body: Number -->
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0" style="background-color: #e8f5e9;">
                            <i class="ti ti-brand-whatsapp text-xl" style="color: #25D366;"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $number['body'] }}</p>
                            <p class="text-xs text-gray-400">WhatsApp Number</p>
                        </div>
                    </div>

                    <!-- Card Stats -->
                    <div class="rounded-xl bg-gray-50 px-4 py-3 mb-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">Messages Sent</span>
                            <span class="text-sm font-semibold text-gray-800">{{ $number['message_sent'] }}</span>
                        </div>
                    </div>

                    <!-- Card Actions -->
                    <div class="flex items-center gap-2">
                        <a href="{{ route('connect-via-code', $number->body) }}"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-xl border border-gray-200 bg-white py-2 text-xs font-medium text-gray-600 transition hover:bg-gray-50 hover:border-gray-300"
                            title="{{ __('Connect Via Code') }}">
                            <i class="ti ti-phone text-sm"></i>
                            Code
                        </a>
                        <a href="{{ route('scan', $number->body) }}"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-xl py-2 text-xs font-medium text-white transition hover:shadow-md"
                            style="background-color: #075E54;"
                            title="{{ __('Connect Via QR') }}">
                            <i class="ti ti-qrcode text-sm"></i>
                            QR Scan
                        </a>
                        <form action="{{ route('deleteDevice') }}" method="POST" class="inline">
                            @method('delete')
                            @csrf
                            <input name="deviceId" type="hidden" value="{{ $number['id'] }}">
                            <button type="submit" name="delete"
                                class="inline-flex items-center justify-center w-9 h-9 rounded-xl border border-red-100 bg-red-50 text-red-600 transition hover:bg-red-100 hover:text-red-700"
                                onclick="return confirm('{{ __('Are you sure you want to delete this device?') }}')">
                                <i class="ti ti-trash text-base"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($numbers->hasPages())
        <div class="mt-6 flex items-center justify-center gap-1">
            @if ($numbers->currentPage() > 1)
                <a href="{{ $numbers->previousPageUrl() }}"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 bg-white text-gray-500 transition hover:bg-gray-50">
                    <i class="ti ti-chevron-left text-sm"></i>
                </a>
            @endif
            @for ($i = 1; $i <= $numbers->lastPage(); $i++)
                <a href="{{ $numbers->url($i) }}"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-sm font-medium transition
                    {{ $numbers->currentPage() == $i ? 'text-white' : 'text-gray-600 hover:bg-gray-50 border border-gray-200 bg-white' }}"
                    @if($numbers->currentPage() == $i) style="background-color: #075E54;" @endif>
                    {{ $i }}
                </a>
            @endfor
            @if ($numbers->currentPage() < $numbers->lastPage())
                <a href="{{ $numbers->nextPageUrl() }}"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 bg-white text-gray-500 transition hover:bg-gray-50">
                    <i class="ti ti-chevron-right text-sm"></i>
                </a>
            @endif
        </div>
    @endif





    <div class="modal fade" id="addDevice" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Device</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('addDevice') }}" method="POST">
                        @csrf
                        <label for="sender" class="form-label">Number</label>
                        <input type="number" name="sender" class="form-control" id="nomor" required>
                        <p class="text-small text-danger">*Use Country Code ( without + )</p>
                        <label for="urlwebhook" class="form-label">Link webhook</label>
                        <input type="text" name="urlwebhook" class="form-control" id="urlwebhook">
                        <p class="text-small text-danger">*Optional</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-layout-dashboard>

<x-layout-dashboard title="{{ __('Scan :number', ['number' => $number->body]) }}">

    <!-- Page Header -->
    <div class="mb-6">
        <div class="flex items-center gap-3 mb-1">
            <a href="{{ route('home') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="ti ti-arrow-left text-lg"></i>
            </a>
            <h4 class="text-xl font-semibold text-gray-900 tracking-tight">{{ __('Whatsapp Account') }}</h4>
        </div>
        <p class="text-sm text-gray-400 ml-8">{{ $number->body }}</p>
    </div>

    <!-- Info Banner -->
    <div class="mb-6 rounded-xl border border-blue-100 bg-blue-50/50 px-5 py-3.5 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
            <i class="ti ti-info-circle text-blue-600 text-base"></i>
        </div>
        <p class="text-sm text-blue-700">{{ __('Dont leave your phone before connected') }}</p>
    </div>

    <!-- Main Content Card -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-3">

            <!-- Left: QR Code / Status Area -->
            <div class="lg:col-span-2 p-8 flex flex-col items-center justify-center min-h-[450px]">

                <!-- Logout button container -->
                <div class="logoutbutton w-full flex justify-end mb-4"></div>

                <!-- QR Code / Image -->
                <div class="imageee mb-6">
                    @if (Auth::user()->is_expired_subscription)
                        <div class="w-72 h-72 rounded-2xl bg-red-50 flex items-center justify-center">
                            <div class="text-center">
                                <i class="ti ti-clock-x text-5xl text-red-300 mb-3"></i>
                                <p class="text-sm font-medium text-red-500">Subscription Expired</p>
                            </div>
                        </div>
                    @else
                        <div class="w-72 h-72 rounded-2xl bg-gray-50 border-2 border-dashed border-gray-200 flex items-center justify-center">
                            <div class="text-center">
                                <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-4">
                                    <i class="ti ti-qrcode text-3xl text-gray-300"></i>
                                </div>
                                <p class="text-sm text-gray-400">Waiting for QR Code...</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Status -->
                <div class="statusss">
                    @if (Auth::user()->is_expired_subscription)
                        <div class="inline-flex items-center gap-2 rounded-xl bg-red-50 border border-red-200 px-5 py-2.5">
                            <i class="ti ti-alert-circle text-red-500"></i>
                            <span class="text-sm font-medium text-red-600">{{ __('Your subscription is expired. Please renew your subscription.') }}</span>
                        </div>
                    @else
                        <div class="inline-flex items-center gap-2.5 rounded-xl bg-gray-50 border border-gray-200 px-5 py-2.5">
                            <div class="w-4 h-4 border-2 border-gray-300 border-t-gray-600 rounded-full animate-spin"></div>
                            <span class="text-sm font-medium text-gray-500">{{ __('Waiting For node server..') }}</span>
                        </div>
                    @endif
                </div>

                <!-- Instructions -->
                <div class="mt-8 max-w-sm">
                    <p class="text-xs text-gray-400 text-center mb-3 font-medium uppercase tracking-wider">How to connect</p>
                    <div class="space-y-2.5">
                        <div class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-gray-100 text-gray-500 text-[10px] font-semibold flex items-center justify-center flex-shrink-0 mt-0.5">1</span>
                            <p class="text-xs text-gray-500">Open WhatsApp on your phone</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-gray-100 text-gray-500 text-[10px] font-semibold flex items-center justify-center flex-shrink-0 mt-0.5">2</span>
                            <p class="text-xs text-gray-500">Tap <span class="font-medium text-gray-700">Menu</span> or <span class="font-medium text-gray-700">Settings</span> → <span class="font-medium text-gray-700">Linked Devices</span></p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-gray-100 text-gray-500 text-[10px] font-semibold flex items-center justify-center flex-shrink-0 mt-0.5">3</span>
                            <p class="text-xs text-gray-500">Tap <span class="font-medium text-gray-700">Link a Device</span> and scan the QR code</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Account Info Panel -->
            <div class="border-l border-gray-100 bg-gray-50/50 p-6 flex flex-col">
                <div class="mb-6">
                    <h5 class="text-sm font-semibold text-gray-800 tracking-tight">{{ __('Whatsapp Info') }}</h5>
                    <p class="text-[11px] text-gray-400 mt-0.5">{{ __('Connection details') }}</p>
                </div>

                <div class="account space-y-4 flex-1">
                    <!-- Name -->
                    <div class="name rounded-xl bg-white border border-gray-200 px-4 py-3">
                        <p class="text-[10px] text-gray-400 uppercase tracking-wider font-medium mb-1">{{ __('Name') }}</p>
                        <p class="text-sm text-gray-600">—</p>
                    </div>

                    <!-- Number -->
                    <div class="number rounded-xl bg-white border border-gray-200 px-4 py-3">
                        <p class="text-[10px] text-gray-400 uppercase tracking-wider font-medium mb-1">{{ __('Number') }}</p>
                        <p class="text-sm text-gray-600">—</p>
                    </div>

                    <!-- Device -->
                    <div class="device rounded-xl bg-white border border-gray-200 px-4 py-3">
                        <p class="text-[10px] text-gray-400 uppercase tracking-wider font-medium mb-1">{{ __('Device') }}</p>
                        <p class="text-sm text-gray-600">—</p>
                    </div>
                </div>

                <!-- Connection Status Indicator -->
                <div class="mt-6 rounded-xl bg-white border border-gray-200 px-4 py-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-yellow-400 animate-pulse"></span>
                        <span class="text-xs font-medium text-gray-500">Waiting for connection</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-layout-dashboard>
<script src="https://cdn.socket.io/4.6.0/socket.io.min.js" integrity="sha384-c79GN5VsunZvi+Q/WObgk2in0CbZsHnjEqvFxC5DxHn9lTfNce2WW6h2pH6u/kF+" crossorigin="anonymous"></script>
<script>
    const is_expired_subscription = '{{ Auth::user()->is_expired_subscription }}';
    if (!is_expired_subscription) {
        let socket;
        let device = '{{ $number->body }}';
        if ('{{ env('TYPE_SERVER') }}' === 'hosting') {
            socket = io();
        } else {
            socket = io('{{ env('WA_URL_SERVER') }}', {
                transports: ['websocket', 'polling', 'flashsocket']
            });
        }

        socket.emit('StartConnection', '{{ $number->body }}')

        socket.on('qrcode', ({ token, data, message }) => {
            if (token == device) {
                $('.imageee').html(`
                    <div class="p-4 rounded-2xl bg-white border border-gray-200 shadow-sm">
                        <img src="${data}" class="w-64 h-64 rounded-xl" alt="QR Code">
                    </div>
                `)
                $('.statusss').html(`
                    <div class="inline-flex items-center gap-2.5 rounded-xl bg-yellow-50 border border-yellow-200 px-5 py-2.5">
                        <i class="ti ti-scan text-yellow-600"></i>
                        <span class="text-sm font-medium text-yellow-700">${message}</span>
                    </div>
                `)
            }
        })

        socket.on('connection-open', ({ token, user, ppUrl }) => {
            if (token == device) {
                $('.name').html(`
                    <p class="text-[10px] text-gray-400 uppercase tracking-wider font-medium mb-1">{{ __('Name') }}</p>
                    <p class="text-sm font-medium text-gray-800">${user.name}</p>
                `)
                $('.number').html(`
                    <p class="text-[10px] text-gray-400 uppercase tracking-wider font-medium mb-1">{{ __('Number') }}</p>
                    <p class="text-sm font-medium text-gray-800">${user.id}</p>
                `)
                $('.device').html(`
                    <p class="text-[10px] text-gray-400 uppercase tracking-wider font-medium mb-1">{{ __('Device') }}</p>
                    <p class="text-sm font-medium text-gray-800">${token}</p>
                `)
                $('.imageee').html(`
                    <div class="w-72 h-72 rounded-2xl overflow-hidden border-2 border-green-200 shadow-sm">
                        <img src="${ppUrl}" class="w-full h-full object-cover" alt="Profile">
                    </div>
                `)
                $('.statusss').html(`
                    <div class="inline-flex items-center gap-2.5 rounded-xl bg-green-50 border border-green-200 px-5 py-2.5">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        <span class="text-sm font-medium text-green-700">{{ __('Connected') }}</span>
                    </div>
                `)
                $('.logoutbutton').html(`
                    <button class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-500 hover:bg-red-50 transition-colors" onclick="logout({{ $number->body }})">
                        <i class="ti ti-logout text-sm"></i>
                        {{ __('Logout') }}
                    </button>
                `)
            }
        })

        socket.on('Unauthorized', ({ token }) => {
            if (token == device) {
                $('.statusss').html(`
                    <div class="inline-flex items-center gap-2.5 rounded-xl bg-red-50 border border-red-200 px-5 py-2.5">
                        <i class="ti ti-shield-x text-red-500"></i>
                        <span class="text-sm font-medium text-red-600">{{ __('Unauthorized') }}</span>
                    </div>
                `)
            }
        })

        socket.on('message', ({ token, message }) => {
            if (token == device) {
                $('.statusss').html(`
                    <div class="inline-flex items-center gap-2.5 rounded-xl bg-gray-50 border border-gray-200 px-5 py-2.5">
                        <i class="ti ti-info-circle text-gray-500"></i>
                        <span class="text-sm font-medium text-gray-600">${message}</span>
                    </div>
                `);
                if (message.includes('Connection closed')) {
                    let count = 5;
                    let interval = setInterval(() => {
                        if (count == 0) {
                            clearInterval(interval);
                            location.reload();
                        }
                        $('.statusss').html(`
                            <div class="inline-flex items-center gap-2.5 rounded-xl bg-orange-50 border border-orange-200 px-5 py-2.5">
                                <div class="w-4 h-4 border-2 border-orange-300 border-t-orange-600 rounded-full animate-spin"></div>
                                <span class="text-sm font-medium text-orange-600">${message} — reloading in ${count}s</span>
                            </div>
                        `);
                        count--;
                    }, 1000);
                }
            }
        });

        function logout(device) {
            socket.emit('LogoutDevice', device)
        }
    }
</script>

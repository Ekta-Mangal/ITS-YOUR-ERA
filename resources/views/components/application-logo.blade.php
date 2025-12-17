@if(file_exists(public_path('assets/images/logo.png')))
    <img src="{{ asset('assets/images/logo.png') }}" alt="{{ config('app.name', 'Laravel') }}" {{ $attributes->merge(['class' => 'h-12 w-auto']) }}>
@else
    <div class="flex items-center space-x-2">
        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-10 w-10">
            <path d="M11.395 44.428C4.557 40.198 0 32.632 0 24 0 10.745 10.745 0 24 0a23.891 23.891 0 0113.997 4.502c-.2 17.907-11.097 33.245-26.602 39.926z" fill="#ec4899"/>
            <path d="M14.134 45.885A23.914 23.914 0 0024 48c13.255 0 24-10.745 24-24 0-3.516-.756-6.856-2.115-9.866-4.659 15.143-16.608 27.092-31.75 31.751z" fill="#0ea5e9"/>
        </svg>
        <span class="text-2xl font-bold bg-gradient-to-r from-cute-pink-600 to-sky-blue-600 bg-clip-text text-transparent">{{ config('app.name', 'Laravel') }}</span>
    </div>
@endif

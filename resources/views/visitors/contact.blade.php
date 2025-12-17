<x-app-layout>
    <div class="py-20 bg-gradient-to-br from-cute-pink-50 via-white to-sky-blue-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <div class="text-6xl mb-4">💌</div>
                <h1 class="text-5xl font-bold mb-4 bg-gradient-to-r from-cute-pink-600 to-sky-blue-600 bg-clip-text text-transparent">
                    Get in Touch
                </h1>
                <p class="text-xl text-gray-600">We'd love to hear from you! Send us a message and we'll respond as soon as possible.</p>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center gap-3">
                    <span class="text-2xl">✅</span>
                    <div>
                        <p class="font-semibold">Message sent successfully!</p>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 flex items-center gap-3">
                    <span class="text-2xl">⚠️</span>
                    <div>
                        <p class="font-semibold">Oops! Something went wrong.</p>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-2">
                    <!-- Left Side - Info -->
                    <div class="bg-gradient-to-br from-cute-pink-500 to-sky-blue-500 p-10 text-white flex flex-col justify-center">
                        <h2 class="text-3xl font-bold mb-6">Let's Connect! 💝</h2>
                        <p class="text-lg mb-8 opacity-90">
                            Have a question about our products? Need help with an order? 
                            We're here to help and would love to hear from you!
                        </p>
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="text-3xl">📧</div>
                                <div>
                                    <p class="font-semibold">Email</p>
                                    <p class="opacity-90">info@cutestore.com</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="text-3xl">📱</div>
                                <div>
                                    <p class="font-semibold">Phone</p>
                                    <p class="opacity-90">+1 (555) 123-4567</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="text-3xl">⏰</div>
                                <div>
                                    <p class="font-semibold">Hours</p>
                                    <p class="opacity-90">Mon-Fri: 9AM - 6PM</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side - Form -->
                    <div class="p-10">
                        <form method="POST" action="{{ route('contact.send') }}" class="space-y-6">
                            @csrf
                            
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Full Name <span class="text-cute-pink-600">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-400">👤</span>
                                    </div>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-cute-pink-500 focus:border-cute-pink-500 transition"
                                        placeholder="Your name">
                                </div>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Email <span class="text-cute-pink-600">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-400">📧</span>
                                    </div>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-cute-pink-500 focus:border-cute-pink-500 transition"
                                        placeholder="you@example.com">
                                </div>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Phone <span class="text-gray-400">(optional)</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-400">📱</span>
                                    </div>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-cute-pink-500 focus:border-cute-pink-500 transition"
                                        placeholder="+1 (555) 123-4567">
                                </div>
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Message <span class="text-cute-pink-600">*</span>
                                </label>
                                <textarea id="message" name="message" rows="5" required
                                    class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-cute-pink-500 focus:border-cute-pink-500 transition resize-none"
                                    placeholder="How can we help you? 💝">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" 
                                class="w-full bg-gradient-to-r from-cute-pink-500 to-sky-blue-500 text-white py-4 rounded-xl font-semibold text-lg hover:from-cute-pink-600 hover:to-sky-blue-600 transition-all duration-300 transform hover:scale-105 shadow-lg flex items-center justify-center gap-2">
                                <span>💌</span>
                                <span>Send Message</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

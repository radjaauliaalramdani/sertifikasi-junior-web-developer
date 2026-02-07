<x-guest-layout>
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-zinc-900">Buat Akun Baru</h1>
        <p class="text-zinc-600 mt-2">Daftar untuk mengakses layanan kami</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input id="name" class="block mt-2 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-5">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-2 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <x-input-label for="password" :value="__('Password')" />
            
            <x-text-input id="password" class="block mt-2 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" 
                            placeholder="Minimal 8 karakter"
                            onkeyup="checkPasswordStrength()" />

            <!-- Password Strength Meter -->
            <div class="mt-2 text-xs" id="password-strength-container" style="display: none;">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-zinc-500">Kekuatan password:</span>
                    <span id="strength-text" class="font-medium text-zinc-600">Lemah</span>
                </div>
                <div class="flex gap-1 h-1">
                    <div id="bar-1" class="h-full w-1/4 rounded-full bg-zinc-200 transition-colors duration-300"></div>
                    <div id="bar-2" class="h-full w-1/4 rounded-full bg-zinc-200 transition-colors duration-300"></div>
                    <div id="bar-3" class="h-full w-1/4 rounded-full bg-zinc-200 transition-colors duration-300"></div>
                    <div id="bar-4" class="h-full w-1/4 rounded-full bg-zinc-200 transition-colors duration-300"></div>
                </div>
                <ul class="mt-2 space-y-1 text-zinc-500 list-disc list-inside">
                    <li id="rule-length" class="">Minimal 8 karakter</li>
                    <li id="rule-number" class="">Mengandung angka</li>
                    <li id="rule-symbol" class="">Mengandung simbol unik</li>
                </ul>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-5">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="password_confirmation" class="block mt-2 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" 
                            placeholder="Ulangi password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <script>


            function checkPasswordStrength() {
                const password = document.getElementById('password').value;
                const container = document.getElementById('password-strength-container');
                const strengthText = document.getElementById('strength-text');
                const bars = [
                    document.getElementById('bar-1'),
                    document.getElementById('bar-2'),
                    document.getElementById('bar-3'),
                    document.getElementById('bar-4')
                ];
                
                // Rules elements
                const ruleLength = document.getElementById('rule-length');
                const ruleNumber = document.getElementById('rule-number');
                const ruleSymbol = document.getElementById('rule-symbol');

                if (password.length > 0) {
                    container.style.display = 'block';
                } else {
                    container.style.display = 'none';
                    return;
                }

                // Check rules
                const hasLength = password.length >= 8;
                const hasNumber = /\d/.test(password);
                const hasSymbol = /[!@#$%^&*(),.?":{}|<>]/.test(password);
                const hasUpper = /[A-Z]/.test(password);

                // Update rule text colors
                ruleLength.className = hasLength ? 'text-green-600 font-medium' : 'text-zinc-500';
                ruleNumber.className = hasNumber ? 'text-green-600 font-medium' : 'text-zinc-500';
                ruleSymbol.className = hasSymbol ? 'text-green-600 font-medium' : 'text-zinc-500';

                // Calculate score
                let score = 0;
                if (hasLength) score++;
                if (hasNumber) score++;
                if (hasSymbol) score++;
                if (hasUpper && hasLength && hasNumber) score++; // Bonus for uppercase + basic reqs

                // Reset bars
                bars.forEach(bar => bar.className = 'h-full w-1/4 rounded-full bg-zinc-200 transition-colors duration-300');

                // Update UI based on score
                if (score === 0) {
                    strengthText.innerText = 'Sangat Lemah';
                    strengthText.className = 'font-medium text-red-500';
                    bars[0].classList.add('bg-red-500');
                    bars[0].classList.remove('bg-zinc-200');
                } else if (score === 1) {
                    strengthText.innerText = 'Lemah';
                    strengthText.className = 'font-medium text-red-500';
                    bars[0].classList.add('bg-red-500');
                    bars[0].classList.remove('bg-zinc-200');
                    bars[1].classList.add('bg-red-500');
                    bars[1].classList.remove('bg-zinc-200');
                } else if (score === 2) {
                    strengthText.innerText = 'Sedang';
                    strengthText.className = 'font-medium text-yellow-500';
                    bars[0].classList.add('bg-yellow-500');
                    bars[0].classList.remove('bg-zinc-200');
                    bars[1].classList.add('bg-yellow-500');
                    bars[1].classList.remove('bg-zinc-200');
                    bars[2].classList.add('bg-yellow-500');
                    bars[2].classList.remove('bg-zinc-200');
                } else if (score >= 3) {
                    strengthText.innerText = 'Kuat';
                    strengthText.className = 'font-medium text-green-500';
                    bars.forEach(bar => {
                        bar.classList.add('bg-green-500');
                        bar.classList.remove('bg-zinc-200');
                    });
                }
            }
        </script>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                {{ __('Daftar') }}
            </x-primary-button>
        </div>
        
        <div class="mt-6 text-center">
            <p class="text-sm text-zinc-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-medium">Masuk</a>
            </p>
        </div>
    </form>
</x-guest-layout>

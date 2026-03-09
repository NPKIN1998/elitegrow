   <form method="POST" action="{{ route('login') }}" class="space-y-4 mt-3">
       @csrf

       <!-- Username or Email or Phone -->
       <div class="space-y-1">
           <x-input-label for="credential" :value="__('Enter your username/email/phone')" />
           <div class="relative group">
               <i data-lucide="user"
                   class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200">
               </i>
               <x-text-input id="credential"
                   class="pl-10 pr-4 py-2 w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all duration-200"
                   type="text" name="credential" :value="old('credential')"
                   placeholder="{{ __('Enter your username/email/phone') }}" required autofocus
                   autocomplete="credential" />
           </div>
           <x-input-error :messages="$errors->get('credential')" class="mt-2" />
       </div>

       <!-- Password -->
       <div class="space-y-1">
           <x-input-label for="password" :value="__('Password')" />
           <div class="relative group">
               <i data-lucide="lock"
                   class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200">
               </i>
               <x-text-input id="password" name="password" x-bind:type="showPassword ? 'text' : 'password'" required
                   autocomplete="new-password" placeholder="{{ __('Enter your password') }}"
                   class="pl-10 pr-10 py-2 w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all duration-200"
                   autocomplete="current-password" />
               <button type="button" @click="showPassword = !showPassword"
                   class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-500 transition-colors duration-200">
                   <i data-lucide="eye" x-show="showPassword" class="h-5 w-5"></i>
                   <i data-lucide="eye-off" x-show="!showPassword" class="h-5 w-5"></i>
               </button>
           </div>
           <x-input-error :messages="$errors->get('password')" class="mt-2" />
       </div>

       <!-- Remember Me -->
       <div class="flex items-center justify-between mt-2">
           <label for="remember_me" class="inline-flex items-center">
               <input id="remember_me" type="checkbox"
                   class="rounded-sm border-gray-300 text-primary shadow-xs focus:ring-primary" name="remember">
               <span class="ms-2 text-sm text-white">{{ __('Remember me') }}</span>
           </label>

           @if (Route::has('auth.password.request'))
               <a class="text-sm text-primary hover:underline" href="{{ route('auth.password.request') }}">
                   {{ __('Forgot password?') }}
               </a>
           @endif
       </div>

       <div class="pt-4">
           <x-primary-button class="w-full justify-center">
               {{ __('Log In') }}
           </x-primary-button>
       </div>
   </form>

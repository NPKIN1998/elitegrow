 <form method="POST" action="{{ route('register') }}" x-data="registrationForm()" class="space-y-4">

     @csrf
     <!-- Username -->
     <div class="space-y-1">
         <x-input-label for="username" :value="__('Nickname')" class="text-gray-700 font-medium text-sm" />
         <div class="relative group">
             <i data-lucide="user"
                 class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400 group-focus-within:text-primary-500 transition-colors duration-200"></i>
             <x-text-input id="username" name="username" type="text" :value="old('username')" required autofocus
                 autocomplete="username" placeholder="Enter your nickname"
                 class="pl-10 pr-4 py-3 w-full rounded-xl border border-gray-300 focus:border-primary-500 focus:ring focus:ring-primary-300 focus:ring-opacity-40 transition-all duration-200 bg-gray-50 text-gray-900" />
         </div>
         <x-input-error :messages="$errors->get('username')" class="mt-1 text-sm text-red-500" />
     </div>

     <!-- Country -->
     <div class="space-y-1">
         <x-input-label for="country" :value="__('Country')" class="text-gray-700 font-medium text-sm" />
         <div class="relative">
             <button type="button" @click="countryOpen = !countryOpen"
                 :class="{ 'ring-2 ring-primary border-primary': countryOpen, 'border-gray-300': !countryOpen }"
                 class="w-full bg-gray-50 border rounded-xl shadow-sm pl-3 pr-10 py-3 text-left cursor-pointer flex items-center justify-between transition-all duration-200 hover:bg-gray-100">
                 <span x-text="selectedCountry ? selectedCountry : 'Select your country'"
                     class="block truncate text-gray-900"></span>
                 <svg class="h-5 w-5 text-gray-400 transition-transform duration-200"
                     :class="{ 'rotate-180': countryOpen }" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                 </svg>
             </button>

             <!-- Country dropdown -->
             <div x-show="countryOpen" @click.away="countryOpen = false"
                 x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                 class="absolute z-20 mt-1 w-full bg-white shadow-xl rounded-xl py-1 text-base ring-1 ring-gray-200 overflow-auto max-h-60">
                 <ul class="divide-y divide-gray-200">
                     <template x-for="(country, code) in countries" :key="code">
                         <li @click="selectedCountry = country; selectedCountryCode = code; countryOpen = false"
                             class="py-2 px-3 cursor-pointer hover:bg-primary/10 hover:text-primary transition-colors flex items-center justify-between rounded-md"
                             :class="{ 'bg-primary/10 text-primary font-semibold': selectedCountryCode === code }">
                             <span x-text="country"></span>
                             <svg x-show="selectedCountryCode === code" class="h-5 w-5 text-primary"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                     d="M5 13l4 4L19 7" />
                             </svg>
                         </li>
                     </template>
                 </ul>
             </div>
         </div>
         <input type="hidden" name="country" x-model="selectedCountryCode" />
         <x-input-error :messages="$errors->get('country_code')" class="mt-1 text-sm text-red-500" />
     </div>

     <!-- Phone -->
     <div class="space-y-1">
         <x-input-label for="phone" :value="__('Phone Number')" class="text-gray-700 font-medium text-sm" />
         <div class="relative group">
             <i data-lucide="smartphone"
                 class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400 group-focus-within:text-primary-500 transition-colors duration-200"></i>
             <x-text-input id="phone" name="phone" type="text" :value="old('phone')" required autocomplete="tel"
                 placeholder="e.g. +254700000000"
                 class="pl-10 pr-4 py-3 w-full rounded-xl border border-gray-300 focus:border-primary-500 focus:ring focus:ring-primary-300 focus:ring-opacity-40 transition-all duration-200 bg-gray-50 text-gray-900" />
         </div>
         <x-input-error :messages="$errors->get('phone')" class="mt-1 text-sm text-red-500" />
     </div>

     <!-- Email -->
     <div class="space-y-1">
         <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 font-medium text-sm" />
         <div class="relative group">
             <i data-lucide="at-sign"
                 class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400 group-focus-within:text-primary-500 transition-colors duration-200"></i>
             <x-text-input id="email" name="email" type="email" :value="old('email')" required autocomplete="email"
                 placeholder="example@email.com"
                 class="pl-10 pr-4 py-3 w-full rounded-xl border border-gray-300 focus:border-primary-500 focus:ring focus:ring-primary-300 focus:ring-opacity-40 transition-all duration-200 bg-gray-50 text-gray-900" />
         </div>
         <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm text-red-500" />
     </div>

     <!-- Password -->
     <div class="space-y-1 relative">
         <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-medium text-sm" />
         <div class="relative group">
             <i data-lucide="lock"
                 class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400 group-focus-within:text-primary-500 transition-colors duration-200"></i>
             <x-text-input id="password" name="password" x-bind:type="showPassword ? 'text' : 'password'" required
                 autocomplete="new-password" placeholder="Enter your password"
                 class="pl-10 pr-10 py-3 w-full rounded-xl border border-gray-300 focus:border-primary-500 focus:ring focus:ring-primary-300 focus:ring-opacity-40 transition-all duration-200 bg-gray-50 text-gray-900" />
             <button type="button" @click="showPassword = !showPassword"
                 class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition-colors duration-200">
                 <i data-lucide="eye" x-show="showPassword" class="h-5 w-5"></i>
                 <i data-lucide="eye-off" x-show="!showPassword" class="h-5 w-5"></i>
             </button>
         </div>
         <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-red-500" />
     </div>

     <!-- Confirm Password -->
     <div class="space-y-1 relative">
         <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-700 font-medium text-sm" />
         <div class="relative group">
             <i data-lucide="lock"
                 class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400 group-focus-within:text-primary-500 transition-colors duration-200"></i>
             <x-text-input id="password_confirmation" name="password_confirmation"
                 x-bind:type="showPassword ? 'text' : 'password'" required autocomplete="new-password"
                 placeholder="Re-enter your password"
                 class="pl-10 pr-10 py-3 w-full rounded-xl border border-gray-300 focus:border-primary-500 focus:ring focus:ring-primary-300 focus:ring-opacity-40 transition-all duration-200 bg-gray-50 text-gray-900" />
             <button type="button" @click="showPassword = !showPassword"
                 class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition-colors duration-200">
                 <i data-lucide="eye" x-show="showPassword" class="h-5 w-5"></i>
                 <i data-lucide="eye-off" x-show="!showPassword" class="h-5 w-5"></i>
             </button>
         </div>
         <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-sm text-red-500" />
     </div>

     <!-- Submit Button -->
     <div class="pt-4">
         <x-primary-button
             class="w-full justify-center py-3 text-white bg-primary-600 hover:bg-primary-700 focus:ring-4 focus:ring-primary-300 rounded-xl transition-all duration-200">
             Create Account
         </x-primary-button>
     </div>

     <!-- Already registered -->
     <p class="text-sm text-center text-accent mt-4">
         Already have an account?
         <a href="{{ route('login') }}" class="text-white hover:underline font-medium">
             Sign in here
         </a>
     </p>
 </form>

<section x-data="{
    avatarPreview: null,
    previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            this.avatarPreview = URL.createObjectURL(file);
        }
    }
}">
    @php
        $birthDate = old('birth_date', $profile ? ($profile->birth ? (\Carbon\Carbon::parse($profile->birth)->format('Y-m-d')) : ($profile->birth_date ? (\Carbon\Carbon::parse($profile->birth_date)->format('Y-m-d')) : '')) : '');
        $currentAvatar = $user->avatar_url;
    @endphp

    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <x-lucide-user-cog class="w-5 h-5 text-ocean-4 dark:text-ocean-3" />
                {{ __('Profile Information') }}
            </h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                {{ __('Update your account details and profile information in the :role database.', ['role' => ucfirst($user->role)]) }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $user->role === 'superadmin' ? 'bg-purple-100 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300' : ($user->role === 'admin' ? 'bg-sky-100 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300') }}">
                <x-lucide-shield-check class="w-3.5 h-3.5" />
                {{ ucfirst($user->role) }} Account
            </span>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                <x-lucide-database class="w-3 h-3 text-ocean-4" />
                {{ $user->isAdmin() ? 'admins table' : 'clients table' }}
            </span>
        </div>
    </header>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Avatar / Profile Picture -->
        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/60 flex flex-col sm:flex-row items-center gap-5">
            <div class="relative shrink-0">
                <template x-if="avatarPreview">
                    <img :src="avatarPreview" alt="Preview" class="w-20 h-20 rounded-full object-cover border-4 border-ocean-3 shadow-md" />
                </template>
                <template x-if="!avatarPreview">
                    <div>
                        @if($currentAvatar)
                            <img src="{{ $currentAvatar }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover border-4 border-ocean-3 shadow-md" />
                        @else
                            <div class="w-20 h-20 rounded-full bg-ocean-1 dark:bg-slate-700 text-ocean-4 dark:text-ocean-2 flex items-center justify-center font-bold text-2xl border-4 border-ocean-3 shadow-md">
                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                    </div>
                </template>
            </div>

            <div class="flex-1 text-center sm:text-left">
                <h4 class="text-sm font-bold text-slate-800 dark:text-white">{{ __('Profile Picture') }}</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    {{ __('Upload a square JPG, PNG, or WEBP photo (max 2MB).') }}
                </p>
                <div class="mt-3">
                    <label class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold bg-white dark:bg-slate-700 hover:bg-slate-50 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-600 cursor-pointer shadow-sm transition">
                        <x-lucide-camera class="w-3.5 h-3.5 text-ocean-4" />
                        <span>{{ __('Choose Photo') }}</span>
                        <input type="file" name="profile_photo" accept="image/*" class="hidden" @change="previewImage($event)" />
                    </label>
                </div>
                <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Full Name -->
            <div>
                <x-input-label for="name" :value="__('Full Name')" />
                <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full"
                    :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email Address')" />
                <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full"
                    :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>

            <!-- Contact / Phone -->
            <div>
                <x-input-label for="contact" :value="__('Contact / Phone / WhatsApp')" />
                <x-text-input id="contact" name="contact" type="text" class="mt-1.5 block w-full"
                    :value="old('contact', $profile->contact ?? '')" placeholder="+62 812 3456 7890" autocomplete="tel" />
                <x-input-error class="mt-2" :messages="$errors->get('contact')" />
            </div>

            <!-- Native / Origin / Address -->
            <div>
                <x-input-label for="native" :value="__('Hometown / Origin (Native)')" />
                <x-text-input id="native" name="native" type="text" class="mt-1.5 block w-full"
                    :value="old('native', $profile->native ?? '')" placeholder="Jakarta, Indonesia" />
                <x-input-error class="mt-2" :messages="$errors->get('native')" />
            </div>

            <!-- Date of Birth -->
            <div>
                <x-input-label for="birth_date" :value="__('Date of Birth')" />
                <x-text-input id="birth_date" name="birth_date" type="date" class="mt-1.5 block w-full"
                    :value="$birthDate" />
                <x-input-error class="mt-2" :messages="$errors->get('birth_date')" />
            </div>

            <!-- Gender -->
            <div>
                <x-input-label for="gender" :value="__('Gender')" />
                @php
                    $currentGender = strtolower(old('gender', $profile->gender ?? ''));
                @endphp
                <select id="gender" name="gender"
                    class="mt-1.5 block w-full border-slate-300 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-100 rounded-xl shadow-sm text-sm focus:border-ocean-4 focus:ring-ocean-4 transition">
                    <option value="">{{ __('Select Gender') }}</option>
                    <option value="Male" @selected($currentGender === 'male' || $currentGender === 'laki-laki')>{{ __('Male / Laki-laki') }}</option>
                    <option value="Female" @selected($currentGender === 'female' || $currentGender === 'perempuan')>{{ __('Female / Perempuan') }}</option>
                    <option value="Other" @selected($currentGender === 'other' || $currentGender === 'lainnya')>{{ __('Other / Prefer not to say') }}</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('gender')" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-button variant="ocean" size="md">
                <x-lucide-save class="w-4 h-4" />
                {{ __('Save Changes') }}
            </x-button>

            @if (session('status') === 'profile-updated')
                <div x-data="{ show: true }" x-show="show" x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 rounded-xl text-xs font-bold">
                    <x-lucide-check class="w-4 h-4" />
                    <span>{{ __('Profile saved successfully.') }}</span>
                </div>
            @endif
        </div>
    </form>
</section>

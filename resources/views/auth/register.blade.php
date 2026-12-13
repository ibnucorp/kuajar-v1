@props([
    'action' => null,
    'brandName' => config('app.name', 'Sistem Magang'),
    'logoUrl' => null,
    'homeUrl' => '/',
])

<x-layouts.app title="Create Account">
    <x-navbar>
    </x-navbar>
    <div class="mx-auto w-full max-w-md px-4 py-6 sm:px-6">
        <div class="mb-4 flex justify-center">
            <a href="{{ $homeUrl }}"
                class="inline-flex items-center gap-2.5 text-base-content transition-opacity hover:opacity-85">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $brandName }} logo"
                        class="h-8 w-8 shrink-0 rounded-lg object-contain" />
                @else
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary text-sm font-bold text-primary-content">
                        {{ strtoupper(mb_substr($brandName, 0, 1)) }}
                    </span>
                @endif
                <span class="text-lg font-bold tracking-tight">{{ $brandName }}</span>
            </a>
        </div>

        <form method="POST" action="{{ route('register') }}" class="card bg-base-100 border border-base-300 shadow-sm">
            @csrf

            <div class="card-body gap-3.5 p-5 sm:p-6">
                <h1 class="card-title justify-center text-xl font-bold">
                    Create Account
                </h1>

                <fieldset class="fieldset gap-3">
                    <div>
                        <label for="name" class="label pb-1 font-medium">Full Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}"
                            placeholder="Full Name" required autocomplete="name"
                            aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" @class(['input w-full', 'input-error' => $errors->has('name')]) />
                        @error('name')
                            <p class="mt-1 text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="label pb-1 font-medium">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                            placeholder="name@example.com" required autocomplete="email"
                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                            @class(['input w-full', 'input-error' => $errors->has('email')]) />
                        @error('email')
                            <p class="mt-1 text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="label pb-1 font-medium">Password</label>
                        <input id="password" name="password" type="password" placeholder="Password" required
                            autocomplete="new-password"
                            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                            @class(['input w-full', 'input-error' => $errors->has('password')]) />
                        @error('password')
                            <p class="mt-1 text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="label pb-1 font-medium">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            placeholder="Repeat Password" required autocomplete="new-password" class="input w-full" />
                    </div>
                </fieldset>

                <button type="submit" class="btn btn-primary mt-2 w-full">
                    Register
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

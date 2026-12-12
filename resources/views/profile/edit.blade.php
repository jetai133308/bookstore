<x-layout title="Profili">
    <x-slot:header>
        <h2 class="text-2xl font-bold">👤 Profili im</h2>
    </x-slot:header>

    <div class="max-w-2xl space-y-8">

        {{-- Të dhënat e profilit --}}
        <div class="bg-white rounded-md shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Të dhënat e profilit</h3>

            @if (session('status') === 'profile-updated')
                <div x-data="{ show: true }" x-show="show"
                     class="mb-4 p-3 rounded bg-green-100 text-green-800 flex justify-between">
                    <span>Profili u përditësua me sukses.</span>
                    <button type="button" @click="show = false">✕</button>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-sm font-medium mb-1" for="name">Emri</label>
                    <input id="name" name="name" type="text" required
                           value="{{ old('name', $user->name) }}"
                           class="w-full border rounded px-3 py-2">
                    @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1" for="email">Email</label>
                    <input id="email" name="email" type="email" required
                           value="{{ old('email', $user->email) }}"
                           class="w-full border rounded px-3 py-2">
                    @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">
                    Ruaj
                </button>
            </form>
        </div>

        {{-- Fjalëkalimi --}}
        <div class="bg-white rounded-md shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Ndrysho fjalëkalimin</h3>

            @if (session('status') === 'password-updated')
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                    Fjalëkalimi u ndryshua me sukses.
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium mb-1" for="current_password">Fjalëkalimi aktual</label>
                    <input id="current_password" name="current_password" type="password"
                           class="w-full border rounded px-3 py-2">
                    @if ($errors->updatePassword->has('current_password'))
                        <p class="text-sm text-red-600 mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1" for="password">Fjalëkalimi i ri</label>
                    <input id="password" name="password" type="password"
                           class="w-full border rounded px-3 py-2">
                    @if ($errors->updatePassword->has('password'))
                        <p class="text-sm text-red-600 mt-1">{{ $errors->updatePassword->first('password') }}</p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1" for="password_confirmation">Përsërit fjalëkalimin e ri</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           class="w-full border rounded px-3 py-2">
                </div>

                <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">
                    Ndrysho fjalëkalimin
                </button>
            </form>
        </div>

        {{-- Fshirja e llogarisë --}}
        <div class="bg-white rounded-md shadow p-6">
            <h3 class="text-lg font-semibold mb-2 text-red-600">Fshi llogarinë</h3>
            <p class="text-sm text-gray-600 mb-4">
                Pasi të fshihet, llogaria dhe të dhënat e saj nuk mund të rikthehen.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4"
                  onsubmit="return confirm('Je e sigurt që do ta fshish llogarinë?')">
                @csrf
                @method('DELETE')

                <div>
                    <label class="block text-sm font-medium mb-1" for="delete_password">Fjalëkalimi</label>
                    <input id="delete_password" name="password" type="password"
                           class="w-full border rounded px-3 py-2">
                    @if ($errors->userDeletion->has('password'))
                        <p class="text-sm text-red-600 mt-1">{{ $errors->userDeletion->first('password') }}</p>
                    @endif
                </div>

                <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                    Fshi llogarinë
                </button>
            </form>
        </div>
    </div>
</x-layout>

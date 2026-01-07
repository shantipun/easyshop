<x-guest-layout>

    <h2 class="text-2xl font-bold text-center mb-6">
        Login to EasyShop
    </h2>
<form method="POST" action="{{ route('vendor.login.submit') }}">
        @csrf

        <!-- Email -->
        <div class="mb-4">
            <label class="block text-sm mb-1">Email</label>
            <input type="email" name="email" required autofocus
                class="w-full border rounded px-3 py-2"
                value="{{ old('email') }}">
            @error('email')
                <small class="text-red-500">{{ $message }}</small>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label class="block text-sm mb-1">Password</label>
            <input type="password" name="password" required
                class="w-full border rounded px-3 py-2">
            @error('password')
                <small class="text-red-500">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit"
            class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2 rounded">
            Login
        </button>
    </form>

</x-guest-layout>

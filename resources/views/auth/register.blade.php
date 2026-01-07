<x-guest-layout>

    <h2 class="text-2xl font-bold text-center mb-6">
        Register on EasyShop
    </h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label class="block text-sm mb-1">Name</label>
            <input type="text" name="name" required
                class="w-full border rounded px-3 py-2"
                value="{{ old('name') }}">
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label class="block text-sm mb-1">Email</label>
            <input type="email" name="email" required
                class="w-full border rounded px-3 py-2"
                value="{{ old('email') }}">
        </div>
        <div class="mb-4">
            <label class="block text-sm mb-1">Address</label>
            <input type="text" name="address" required
                class="w-full border rounded px-3 py-2"
                value="{{ old('') }}">
        </div>
        <!-- Role -->
      
        <!-- Password -->
        <div class="mb-4">
            <label class="block text-sm mb-1">Password</label>
            <input type="password" name="password" required
                class="w-full border rounded px-3 py-2">
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label class="block text-sm mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" required
                class="w-full border rounded px-3 py-2">
        </div>

        <button type="submit"
            class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded">
            Register
        </button>
    </form>

    <p class="text-center text-sm mt-4">
        Already have an account?
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
            Login
        </a>
    </p>

</x-guest-layout>

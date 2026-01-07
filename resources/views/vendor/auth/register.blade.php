<x-guest-layout>

    <div class="max-w-md mx-auto mt-10">
        <h2 class="text-2xl font-bold text-center mb-6">
            Vendor Registration - EasyShop
        </h2>

        <!-- Display Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('vendor.register') }}" enctype="multipart/form-data">
            @csrf

            <!-- Full Name -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Full Name</label>
                <input type="text" name="fullname" required
                    class="w-full border rounded px-3 py-2"
                    value="{{ old('fullname') }}">
            </div>

            <!-- Phone -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Phone</label>
                <input type="text" name="phone" required
                    class="w-full border rounded px-3 py-2"
                    value="{{ old('phone') }}">
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email" required
                    class="w-full border rounded px-3 py-2"
                    value="{{ old('email') }}">
            </div>

            <!-- Address -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Address</label>
                <textarea name="address" class="w-full border rounded px-3 py-2">{{ old('address') }}</textarea>
            </div>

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

            <!-- Optional: Business Details -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Business Name</label>
                <input type="text" name="business_name" class="w-full border rounded px-3 py-2" value="{{ old('business_name') }}">
            </div>

       

<!-- Business Type -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Business Type</label>
                <input type="text" name="business_type" required class="w-full border rounded px-3 py-2" value="{{ old('business_type') }}">
            </div>

            <!-- GST Number (optional) -->
            <div class="mb-4">
                <label class="block text-sm mb-1">GST Number</label>
                <input type="text" name="gst_number" class="w-full border rounded px-3 py-2" value="{{ old('gst_number') }}">
            </div>

            <!-- Business Category -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Business Category</label>
                <input type="text" name="business_category" required class="w-full border rounded px-3 py-2" value="{{ old('business_category') }}">
            </div>


            <!-- Profile Image -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Profile Image</label>
                <input type="file" name="image" class="w-full border rounded px-3 py-2">
            </div>

            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded">
                Register
            </button>
        </form>

        <p class="text-center text-sm mt-4">
            Already have an account?
            <a href="{{ route('vendor.login') }}" class="text-blue-600 hover:underline">
                Login
            </a>
        </p>
    </div>

</x-guest-layout>

@if (session('success'))
    <p class="mb-4 border border-green-200 bg-green-50 p-3 text-green-800">{{ session('success') }}</p>
@endif
@if (session('error'))
    <p class="mb-4 border border-red-200 bg-red-50 p-3 text-red-800">{{ session('error') }}</p>
@endif

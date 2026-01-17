<x-layout>
    <x-slot:title>Login</x-slot:title>

    <div class="max-w-md mx-auto mt-8 bg-white p-6 rounded shadow">

        <form method="POST" action="/login" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full border rounded px-3 py-2"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Contraseña</label>
                <input
                    type="password"
                    name="password"
                    class="w-full border rounded px-3 py-2"
                    required
                >
            </div>

            @error('email')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror

            <button
                type="submit"
                class="w-full bg-purple-600 text-white py-2 rounded hover:bg-purple-700"
            >
                Entrar
            </button>
        </form>

    </div>
</x-layout>

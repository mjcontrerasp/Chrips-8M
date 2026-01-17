<x-layout>
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white w-full max-w-md p-6 rounded-lg shadow">

            <h1 class="text-xl font-bold text-center text-purple-700 mb-6">
                Crear cuenta
            </h1>

            <form method="POST" action="/register" class="space-y-4">
                @csrf

                {{-- Nombre --}}
                <div>
                    <input
                        type="text"
                        name="name"
                        placeholder="Nombre"
                        value="{{ old('name') }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500"
                        required
                    >
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <input
                        type="email"
                        name="email"
                        placeholder="Email"
                        value="{{ old('email') }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500"
                        required
                    >
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <input
                        type="password"
                        name="password"
                        placeholder="Contraseña"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500"
                        required
                    >
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirmación --}}
                <div>
                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Repite contraseña"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500"
                        required
                    >
                </div>

                {{-- Botón --}}
                <button
                    type="submit"
                    class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 rounded transition"
                >
                    Registrarse
                </button>
            </form>

            <p class="text-center text-sm text-gray-600 mt-4">
                ¿Ya tienes cuenta?
                <a href="/login" class="text-purple-600 hover:underline">
                    Inicia sesión
                </a>
            </p>

        </div>
    </div>
</x-layout>

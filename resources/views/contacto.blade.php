<x-layout meta-title="Contact" meta-description="Contact Description">
    <h1>Contacto HOLA</h1>

    @auth
        <div class="mt-4">
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    Cerrar Sesión
                </button>
            </form>
        </div>
    @endauth
</x-layout>

<nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('docentes') }}">Docentes</a>
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit">Salir</button>
    </form>
</nav>
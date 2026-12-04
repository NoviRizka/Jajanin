<form method="POST" action="{{ route('login.store') }}">
    @csrf
    <input name="email" value="{{ old('email') }}" placeholder="Email">
    <input name="password" type="password" placeholder="Kata sandi">
    <button>Masuk</button>
    @error('email') <p>{{ $message }}</p> @enderror
</form>
<p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
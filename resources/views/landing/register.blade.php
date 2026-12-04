<form method="POST" action="{{ route('register.store') }}">
    @csrf
    <input name="name" value="{{ old('name') }}" placeholder="Nama">
    <input name="email" value="{{ old('email') }}" placeholder="Email">
    <input name="phone" placeholder="No. HP">
    <input name="password" type="password" placeholder="Kata sandi">
    <input name="password_confirmation" type="password" placeholder="Ulangi kata sandi">
    <button>Daftar</button>
    @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
</form>
<p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
<!DOCTYPE html>
<html lang="id">

@include('admin.layouts.head')

<body>

    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>

    <div id="main-wrapper">

        @include('admin.layouts.nav-header')

        @include('admin.layouts.header')

        @include('admin.layouts.sidebar')

        @yield('content')

        <div class="footer">
            <div class="copyright">
                <p><a href="{{ route('home') }}">Jajanin</a> © {{ date('Y') }}</p>
            </div>
        </div>

    </div>

    @include('admin.layouts.scripts')
</body>
</html>

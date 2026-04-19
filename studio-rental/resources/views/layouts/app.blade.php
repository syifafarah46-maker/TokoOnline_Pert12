<body>
    <header class="app-header">
        <div class="header-container">
            <div class="header-left"></div>

            <div class="header-right">
                <a href="{{ route('studios.index') }}">Home Studio Booking</a> 
                </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

</body>
</html>
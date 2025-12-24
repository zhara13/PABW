<nav>
    <a href="/dashboard">Dashboard</a>
    @if(auth()->user()->role == 'admin')
        <a href="/lokasi">Lokasi</a> @endif
    <a href="/laporan">Laporan</a>
    <a href="/profile">Profile</a>
    <form action="/logout" method="POST">@csrf <button>Logout</button></form>
</nav>
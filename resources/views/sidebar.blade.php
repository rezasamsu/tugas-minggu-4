<div class="sidebar">
    <ul class="menu">
        <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
            <a href="{{ route('home') }}">Home</a>
        </li>
        <li class="{{ request()->routeIs('about') ? 'active' : '' }}">
            <a href="{{ route('about') }}">About</a>\
        </li>
        <li class="{{ request()->routeIs('user-list') ? 'active' : '' }}">
            <a href="{{ route('user-list') }}">User</a>
        </li>
         <li class="{{ request()->routeIs('add-user-form') ? 'active' : '' }}">
            <a href="{{ route('add-user-form') }}">Tambah User</a>\
        </li>
    </ul>
</div>

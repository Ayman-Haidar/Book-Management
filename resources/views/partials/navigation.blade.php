<nav class="app-nav">
    <ul class="app-nav__list">
        <li>
            <a href="{{ url('/home') }}"
               class="app-nav__link {{ request()->is('home') ? 'is-active' : '' }}">Home</a>
        </li>
        <li>
            <a href="{{ route('books') }}"
               class="app-nav__link {{ request()->is('books*') ? 'is-active' : '' }}">Books</a>
        </li>
        <li>
            <a href="{{ route('categories') }}"
               class="app-nav__link {{ request()->is('categories*') ? 'is-active' : '' }}">Categories</a>
        </li>
    </ul>
</nav>

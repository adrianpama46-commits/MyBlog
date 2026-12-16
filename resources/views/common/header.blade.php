<nav class="navbar navbar-expand bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('users.index') }}">MyBlog</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item">
        <a @class(['nav-link', 'active' => request()->routeIs('users.index')]) href="{{ route('users.index') }}">Users</a>
      </li>
      <li class="nav-item">
        <a @class(['nav-link', 'active' => request()->routeIs('blogs.index')]) href="{{ route('blogs.index') }}">Blogs</a>
      </li>
      <li class="nav-item">
        <a @class(['nav-link', 'active' => request()->routeIs('blogs.create')]) href="{{ route('blogs.create') }}">New blog</a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('trash.*') ? 'active' : '' }}" href="{{ route('trash.index') }}">Trash</a>
      </li>
    </ul>
  </div>
</nav>

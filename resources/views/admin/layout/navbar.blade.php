<nav class="navbar navbar-expand-lg bg-primary navbar-dark">
<div class="container-fluid">
<a class="navbar-brand" href="#">Navbar</a>

<!-- Toggle mobile -->
<button class="navbar-toggler" type="button"
data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse justify-content-between" id="navbarNavAltMarkup">
<div class="navbar-nav">
<a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
<a class="nav-link" href="{{ route('admin.heroes.index') }}">Hero</a>
<a class="nav-link" href="{{ route('admin.categories.index') }}">Categories</a>
<a class="nav-link" href="{{ route('admin.products.index') }}">Products</a>
</div>

<!-- Nom de l'utilisateur + Logout -->
<div class="navbar-nav">
<span class="navbar-text">{{ auth()->user()->name }}</span>
<form action="{{ route('logout') }}" method="post">
@csrf
<button type="submit" class="btn btn-link text-light text-decoration-none">Logout</button>
</form>
</div>
</div>
</div>
</nav>
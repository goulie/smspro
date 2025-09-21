<ul class="sidebar-vertical">
    <!-- Main -->
    <li class="menu-title"><span>Menu Principal</span></li>
    <li>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> <span>Tableau de bord</span>
        </a>
    </li>

    <!-- Gestion des Tarifs -->
    <li class="menu-title"><span>Gestion des Tarifs</span></li>
    <li>
        <a href="{{ route('tarifs.index') }}" class="{{ request()->routeIs('tarifs.index') ? 'active' : '' }}">
            <i class="bi bi-currency-exchange"></i> <span>Tarifs</span>
        </a>
    </li>
    <li>
        <a href="{{ route('prestations.index') }}" class="{{ request()->routeIs('prestations.index') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> <span>Prestations</span>
        </a>
    </li>
    <li>
        <a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.index') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> <span>Articles</span>
        </a>
    </li>
    <li>
        <a href="{{ route('penalites.index') }}" class="{{ request()->routeIs('penalites.index') ? 'active' : '' }}">
            <i class="bi bi-exclamation-triangle"></i> <span>Règle des pénalités</span>
        </a>
    </li>

    <!-- Gestion des Transactions -->
    <li class="menu-title"><span>Transactions</span></li>
    <li>
        <a href="{{ route('facturations') }}" class="{{ request()->routeIs('facturations') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> <span>Facturations</span>
        </a>
    </li>
    <li class="submenu">
        <a href="#" class="{{ request()->routeIs('commandes', 'livraisons', 'clients') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> <span>Commandes et Livraisons</span> <span class="menu-arrow"></span>
        </a>
        <ul style="display: none;">
            <li><a href="{{ route('livraisons') }}" class="{{ request()->routeIs('livraisons') ? 'active' : '' }}">Livraisons</a></li>
            <li><a href="{{ route('clients.index') }}" class="{{ request()->routeIs('clients.index') ? 'active' : '' }}">Clients</a></li>
            <li><a href="{{ route('commandes') }}" class="{{ request()->routeIs('commandes') ? 'active' : '' }}">Commandes</a></li>
        </ul>
    </li>

    <!-- Utilisateur -->
    <li class="menu-title"><span>Utilisateur</span></li>
    <li>
        <a href="{{ route('mon-profil') }}" class="{{ request()->routeIs('mon-profil') ? 'active' : '' }}">
            <i class="bi bi-person"></i> <span>Mon Profil</span>
        </a>
    </li>
    <li>
        <a href="{{ route('logout') }}" class="{{ request()->routeIs('logout') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-right"></i> <span>Se déconnecter</span>
        </a>
    </li>
</ul>

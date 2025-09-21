<ul class="sidebar-vertical">
    <!-- Main -->
    <li class="menu-title"><span>Menu Principal</span></li>
    <li>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> <span>Tableau de bord</span>
        </a>
    </li>

    <!-- Contacts -->
    <li class="menu-title"><span>Contacts</span></li>
    <li>
        <a href="{{ route('contacts.index') }}" class="{{ request()->routeIs('contacts.index') ? 'active' : '' }}">
            <i class="bi bi-people"></i> <span>Répertoire</span>
        </a>
    </li>
    <li>
        <a href="{{ route('groupes.index') }}" class="{{ request()->routeIs('contacts.groupes') ? 'active' : '' }}">
            <i class="bi bi-collection"></i> <span>Groupes</span>
        </a>
    </li>

    <!-- SMS -->
    <li class="menu-title"><span>SMS</span></li>
    <li>
        <a href="{{ route('sms.create') }}" class="{{ request()->routeIs('sms.create') ? 'active' : '' }}">
            <i class="bi bi-chat-dots"></i> <span>Nouveau SMS</span>
        </a>
    </li>
    <li>
        <a href="{{ route('sms.index') }}" class="{{ request()->routeIs('sms.index') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> <span>Historique</span>
        </a>
    </li>

    <!-- Packs SMS -->
    <li class="menu-title"><span>Packs SMS</span></li>
    <li>
        <a href="{{ route('packs.catalogue') }}" class="{{ request()->routeIs('packs.catalogue') ? 'active' : '' }}">
            <i class="bi bi-bag-check"></i> <span>Catalogue</span>
        </a>
    </li>
    <li>
        <a href="{{ route('packs.purchases') }}" class="{{ request()->routeIs('packs.purchases') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> <span>Mes achats</span>
        </a>
    </li>

    
    
</ul>

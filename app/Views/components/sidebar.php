<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        <li class="nav-item">
            <a class="nav-link <?= uri_string() == '/' ? '' : 'collapsed' ?>" href="/">
                <i class="bi bi-grid"></i>
                <span>Beranda</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= uri_string() == 'tentang' ? '' : 'collapsed' ?>" href="/tentang">
                <i class="bi bi-building"></i>
                <span>Tentang Kami</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= uri_string() == 'layanan' ? '' : 'collapsed' ?>" href="/layanan">
                <i class="bi bi-briefcase"></i>
                <span>Layanan</span>
            </a>
        </li>
    </ul>
</aside>
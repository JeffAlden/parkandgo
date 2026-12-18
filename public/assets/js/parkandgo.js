(() => {
    const body = document.body;
    const menu = document.getElementById('iconNavbarSidenav');
    const close = document.getElementById('iconSidenav');
    const sidebar = document.getElementById('sidenav-main');
    if (!menu || !close || !sidebar) return;

    function setOpen(open) {
        body.classList.toggle('pg-nav-open', open);
        menu.setAttribute('aria-expanded', String(open));
        menu.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
        if (open) close.focus();
        else menu.focus();
    }
    menu.addEventListener('click', () => setOpen(!body.classList.contains('pg-nav-open')));
    close.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && body.classList.contains('pg-nav-open')) setOpen(false);
    });
    document.addEventListener('click', event => {
        if (body.classList.contains('pg-nav-open') && !sidebar.contains(event.target) && !menu.contains(event.target)) setOpen(false);
    });
    window.matchMedia('(min-width: 1200px)').addEventListener('change', event => {
        if (event.matches && body.classList.contains('pg-nav-open')) setOpen(false);
    });
})();

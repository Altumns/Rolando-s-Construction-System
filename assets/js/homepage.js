(() => {
  document.documentElement.classList.add('js');

  const menuButton = document.querySelector('[data-home-menu-toggle]');
  const menu = document.getElementById('public-home-links');
  const menuLabel = document.querySelector('[data-home-menu-label]');

  const closeMenu = () => {
    if (!menuButton || !menu) return;
    menuButton.setAttribute('aria-expanded', 'false');
    menu.classList.remove('is-open');
    if (menuLabel) menuLabel.textContent = 'Menu';
  };

  if (menuButton && menu) {
    menuButton.addEventListener('click', () => {
      const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
      menuButton.setAttribute('aria-expanded', String(!isOpen));
      menu.classList.toggle('is-open', !isOpen);
      if (menuLabel) menuLabel.textContent = isOpen ? 'Menu' : 'Close';
    });

    menu.addEventListener('click', (event) => {
      if (event.target.closest('a')) closeMenu();
    });
  }

  document.querySelectorAll('[data-home-fallback]').forEach((image) => {
    image.addEventListener('error', () => {
      image.hidden = true;
    }, { once: true });
  });

  const year = document.querySelector('[data-home-year]');
  if (year) year.textContent = String(new Date().getFullYear());

  const sections = document.querySelectorAll('[data-home-fade]');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!('IntersectionObserver' in window) || reduceMotion) {
    sections.forEach((section) => section.classList.add('is-visible'));
  } else {
    const fadeObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.08 });

    sections.forEach((section) => fadeObserver.observe(section));
  }

  const sectionLinks = Array.from(document.querySelectorAll('[data-home-section]'));
  const trackedSections = ['items', 'about', 'certs']
    .map((id) => document.getElementById(id))
    .filter(Boolean);

  if ('IntersectionObserver' in window && sectionLinks.length > 0) {
    const visibility = new Map();
    const activeObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => visibility.set(entry.target.id, entry.isIntersecting ? entry.intersectionRatio : 0));
      const activeId = Array.from(visibility.entries())
        .filter(([, ratio]) => ratio > 0)
        .sort((first, second) => second[1] - first[1])[0]?.[0];

      sectionLinks.forEach((link) => {
        const isActive = link.dataset.homeSection === activeId;
        link.classList.toggle('is-active', isActive);
        if (isActive) link.setAttribute('aria-current', 'location');
        else link.removeAttribute('aria-current');
      });
    }, { rootMargin: '-20% 0px -55% 0px', threshold: [0, 0.1, 0.3, 0.6] });

    trackedSections.forEach((section) => activeObserver.observe(section));
  }
})();

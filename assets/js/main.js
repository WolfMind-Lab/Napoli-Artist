(function(){
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.primary-nav');
  if(toggle && nav){
    toggle.addEventListener('click', function(){
      const open = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!open));
      nav.classList.toggle('is-open', !open);
      document.body.classList.toggle('menu-open', !open);
    });
    nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
      toggle.setAttribute('aria-expanded','false');
      nav.classList.remove('is-open');
      document.body.classList.remove('menu-open');
    }));
  }
  const reveal = document.querySelectorAll('.release-card,.event-row,.intro-grid,.video-grid');
  if('IntersectionObserver' in window){
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if(entry.isIntersecting){ entry.target.classList.add('is-visible'); observer.unobserve(entry.target); }
    }), {threshold:0.12});
    reveal.forEach(el => {el.classList.add('will-reveal'); observer.observe(el);});
  }
})();

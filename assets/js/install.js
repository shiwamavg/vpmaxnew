(() => {
  if (!window.isSecureContext || !('serviceWorker' in navigator)) return;
  const base = new URL('../../', document.currentScript.src);
  const install = document.getElementById('install-vpmax');
  const iosHelp = document.getElementById('ios-install-help');
  const standalone = window.matchMedia('(display-mode: standalone)');
  let pending;

  window.addEventListener('load', () => {
    navigator.serviceWorker.register(new URL('sw.js', base), {scope: base.href})
      .catch(error => console.warn('VP Max offline support unavailable', error));
  }, {once: true});

  if (!install || standalone.matches || navigator.standalone) return;
  if (/iPad|iPhone|iPod/.test(navigator.userAgent) ||
      (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1)) {
    iosHelp.hidden = false;
  }
  window.addEventListener('beforeinstallprompt', event => {
    event.preventDefault();
    pending = event;
    iosHelp.hidden = true;
    install.hidden = false;
  });
  install.addEventListener('click', async () => {
    if (!pending) return;
    const prompt = pending;
    pending = null;
    install.hidden = true;
    try {
      await prompt.prompt();
      await prompt.userChoice;
    } catch (error) {
      console.warn('Install prompt unavailable', error);
    }
  });
  window.addEventListener('appinstalled', () => {
    pending = null;
    install.hidden = true;
    iosHelp.hidden = true;
  });
})();

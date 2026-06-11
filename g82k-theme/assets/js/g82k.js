(() => {
  const storageKey = 'g82k_recently_viewed';
  const productBody = document.body.classList.contains('single-product');
  const canonical = document.querySelector('link[rel="canonical"]');

  if (productBody && canonical) {
    const title = document.querySelector('.product_title')?.textContent?.trim() || document.title;
    const current = { title, url: canonical.href, seenAt: Date.now() };
    const existing = JSON.parse(localStorage.getItem(storageKey) || '[]')
      .filter((item) => item.url !== current.url)
      .slice(0, 11);
    localStorage.setItem(storageKey, JSON.stringify([current, ...existing]));
  }

  document.documentElement.classList.add('g82k-js-ready');
})();

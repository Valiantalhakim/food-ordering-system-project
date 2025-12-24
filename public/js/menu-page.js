(() => {
    const root = document.querySelector('[data-page="menu"]');
    if (!root) return;

    const cartKey = 'cartItems';
    const backUrl = root.dataset.backUrl;
    const indicator = document.getElementById('cart-indicator');
    const countEl = document.getElementById('cart-count');
    const backBtn = document.getElementById('back-button');
    if (!indicator || !countEl) return;

    let qtySum = 0;
    try {
        const items = JSON.parse(localStorage.getItem(cartKey) || '[]');
        qtySum = items.reduce((sum, item) => sum + (item.jumlah || 0), 0);
    } catch (_) {
        qtySum = 0;
    }

    if (qtySum > 0) {
        countEl.textContent = qtySum;
        indicator.classList.remove('hidden');
        indicator.classList.add('flex');
    }

    if (backBtn) {
        backBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const hasItems = qtySum > 0;
            if (hasItems) {
                const confirmLeave = window.confirm('Jika anda kembali, pesanan anda akan dihapus. Setuju?');
                if (!confirmLeave) return;
                localStorage.removeItem(cartKey);
                localStorage.removeItem('cartCount');
            }
            if (backUrl) {
                window.location.href = backUrl;
            }
        });
    }
})();

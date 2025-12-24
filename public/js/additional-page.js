(() => {
    const root = document.querySelector('[data-page="additional"]');
    if (!root) return;

    const basePrice = parseFloat(root.dataset.basePrice || '0');
    const menuId = Number(root.dataset.menuId);
    const menuName = root.dataset.menuName || '';
    const kategori = root.dataset.kategori || '';
    const foto = root.dataset.foto || null;
    const backUrl = root.dataset.backUrl || '';

    const qtyDisplay = document.getElementById('qty-display');
    const summaryQty = document.getElementById('summary-qty');
    const summaryTotal = document.getElementById('summary-total');
    const minus = document.getElementById('qty-minus');
    const plus = document.getElementById('qty-plus');
    const addBtn = document.getElementById('add-to-cart');
    const noteInput = document.getElementById('catatan');
    const backBtn = document.getElementById('back-button');
    const cartKey = 'cartItems';

    const formatRupiah = (value) =>
        new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 })
            .format(value)
            .replace('Rp', 'Rp ');

    let qty = 1;

    const render = () => {
        if (qtyDisplay) qtyDisplay.textContent = qty;
        if (summaryQty) summaryQty.textContent = qty;
        if (summaryTotal) summaryTotal.textContent = formatRupiah(qty * basePrice);
    };

    minus?.addEventListener('click', () => {
        qty = Math.max(1, qty - 1);
        render();
    });

    plus?.addEventListener('click', () => {
        qty += 1;
        render();
    });

    backBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        if (backUrl) window.location.href = backUrl;
    });

    addBtn?.addEventListener('click', () => {
        let items = [];
        try {
            items = JSON.parse(localStorage.getItem(cartKey) || '[]');
        } catch (_) {
            items = [];
        }

        const newItem = {
            menu_id: menuId,
            nama_menu: menuName,
            harga_satuan: basePrice,
            jumlah: qty,
            catatan: noteInput ? noteInput.value.trim() : '',
            subtotal: qty * basePrice,
            kategori,
            foto,
        };

        const existingIdx = items.findIndex((i) => i.menu_id === newItem.menu_id);
        if (existingIdx !== -1) {
            items[existingIdx] = { ...items[existingIdx], ...newItem };
        } else {
            items.push(newItem);
        }

        localStorage.setItem(cartKey, JSON.stringify(items));
        if (backUrl) window.location.href = backUrl;
    });

    render();
})();

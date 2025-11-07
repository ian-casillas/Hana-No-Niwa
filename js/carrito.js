let productsData = [];

// Cargar productos desde products.json
fetch('../data/products.json')
    .then(res => res.json())
    .then(data => {
        productsData = data;
        renderCart();
    })
    .catch(err => {
        console.error('Error cargando products.json:', err);
        renderCart(); // Si falla, renderiza sin imágenes
    });

function renderCart() {
    const cart = JSON.parse(localStorage.getItem('hn_cart') || '[]');
    const list = document.getElementById('cart-list');
    list.innerHTML = '';

    if (cart.length === 0) {
        list.innerHTML = '<p>El carrito está vacío</p>';
        document.getElementById('total').textContent = '0.00';
        return;
    }

    let total = 0;

    cart.forEach((it, idx) => {
        const itemTotal = it.price * it.qty;
        total += itemTotal;

        const product = productsData.find(
            p => p.id === it.product_id || p.name === it.name
        );
        const imgSrc = product ? product.image : '../img/no_image.png';

        // Crear la tarjeta del producto
        const el = document.createElement('div');
        el.className = 'product-card';
        el.style.display = 'flex';
        el.style.alignItems = 'center';
        el.style.background = '#fff';
        el.style.borderRadius = '14px';
        el.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
        el.style.marginBottom = '14px';
        el.style.padding = '12px';
        el.style.gap = '12px';
        el.style.transition = 'transform 0.2s ease';

        el.innerHTML = `
        <!-- Imagen -->
        <div class="img-product-card2" style="flex:0 0 90px;">
        <img src="${imgSrc}" alt="${it.name}" 
            style="width:90px;height:90px;object-fit:cover;border-radius:10px;">
        <div style="display:flex;justify-content:center;align-items:center;margin-top:6px;gap:8px;">
            <button class="btn secondary dec" style="padding:4px 10px;">-</button>
            <span style="font-weight:600;min-width:24px;text-align:center;">${it.qty}</span>
            <button class="btn secondary inc" style="padding:4px 10px;">+</button>
        </div>
        </div>

        <!-- Info del producto -->
        <div class="info" style="flex:1;text-align:left;">
            <div class="name" style="font-size:1.05rem;font-weight:600;color:#333;">${it.name}</div>
                <div class="price" style="margin-top:4px;color:#4CAF50;font-weight:700;">
                    Subtotal: $${itemTotal.toFixed(2)}
                </div>
            <div style="margin-top:6px;font-size:0.9rem;color:#666;">
                <em>Notas:</em> ${it.notes || '-'}
            </div>
            <button class="btn delete-btn" 
                style="margin-top:10px;background:#f55;border:none;color:#fff;padding:6px 10px;
                border-radius:8px;font-weight:600;">Eliminar</button>
        </div>
    `;

        list.appendChild(el);

        // Eventos
        el.querySelector('.inc').addEventListener('click', () => {
            cart[idx].qty++;
            localStorage.setItem('hn_cart', JSON.stringify(cart));
            renderCart();
        });

        el.querySelector('.dec').addEventListener('click', () => {
            if (cart[idx].qty > 1) cart[idx].qty--;
            localStorage.setItem('hn_cart', JSON.stringify(cart));
            renderCart();
        });

        el.querySelector('.delete-btn').addEventListener('click', () => {
            cart.splice(idx, 1);
            localStorage.setItem('hn_cart', JSON.stringify(cart));
            renderCart();
        });
    });

    document.getElementById('total').textContent = total.toFixed(2);
}

document.getElementById('clear').addEventListener('click', () => {
    if (confirm('¿Vaciar carrito?')) {
        localStorage.removeItem('hn_cart');
        renderCart();
    }
});

document.getElementById('generate').addEventListener('click', () => {
    const cart = JSON.parse(localStorage.getItem('hn_cart') || '[]');
    if (cart.length === 0) {
        alert('Carrito vacío');
        return;
    }

    const mesa = document.getElementById('mesa').value.trim();
    if (!mesa) {
        alert('Ingresa el número de mesa');
        return;
    }

    const ubicacion = document.getElementById('ubicacion').value.trim() || '';

    const payload = {
        id_mesero: window.id_mesero || 'M01',
        nombre_mesero: window.nombre_mesero || 'Mesero',
        mesa_num: mesa,
        ubicacion: ubicacion,
        telefono: '777-123-4567',
        items: cart
    };

    fetch('../php/save_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                alert('Ticket generado y enviado al administrador.\nRuta: ' + res.ticket_path);
                localStorage.removeItem('hn_cart');
                renderCart();
            } else {
                alert('Error al generar ticket: ' + (res.error || 'Desconocido'));
            }
        })
        .catch(e => {
            console.error(e);
            alert('Error en la petición');
        });
});

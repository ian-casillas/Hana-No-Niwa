const params = new URLSearchParams(window.location.search);
//En esta línea deberemos cambiar el parametro de entrada
const cat = params.get('cat') || 'Bebidas Tradicionales'; 
document.getElementById('cat-title').textContent = cat;
//Aqui busca la data de los productos segun la categoria
fetch('../data/products.json')
    .then(r => r.json())
    .then(data => {
        const grid = document.getElementById('grid');
        const items = data.filter(p => p.category === cat);
        // si no hay mostramos todos 
        const list = items.length ? items : data.filter(p => p.category === cat);
        grid.innerHTML = '';
        for (const p of list) {
            const card = document.createElement('div'); card.className = 'product-card';
            card.innerHTML = `
        <div class="img" style="background-image:url('${p.image}')"></div>
        <div class="info">
            <div class="row">
            <div class="name">${p.name}</div>
            <div class="price">$${p.price.toFixed(2)}</div>
            </div>
            <div class="accordion">Ingredientes <span class="arrow">▾</span></div>
            <div class="panel">${p.ingredients}</div>
            <div class="add-area">
            <textarea placeholder="Notas / especificaciones (ej. sin cebolla)"></textarea>
            <div class="actions">
                <div style="display:flex;gap:8px;align-items:center">
                <button class="btn secondary dec">-</button>
                <span class="qty">1</span>
                <button class="btn secondary inc">+</button>
            </div>
            <button class="btn add">Añadir</button>
            </div>
            </div>
        </div>
    `;
            grid.appendChild(card);
            const acc = card.querySelector('.accordion');
            const panel = card.querySelector('.panel');
            acc.addEventListener('click', () => {
                const showing = panel.style.display === 'block';
                panel.style.display = showing ? 'none' : 'block';
                acc.querySelector('.arrow').textContent = showing ? '▾' : '▴';
            });

            const qtyEl = card.querySelector('.qty');
            card.querySelector('.inc').addEventListener('click', () => qtyEl.textContent = parseInt(qtyEl.textContent) + 1);
            card.querySelector('.dec').addEventListener('click', () => { if (parseInt(qtyEl.textContent) > 1) qtyEl.textContent = parseInt(qtyEl.textContent) - 1; });

            card.querySelector('.add').addEventListener('click', () => {
                const notes = card.querySelector('textarea').value.trim();
                const qty = parseInt(qtyEl.textContent);
                const item = {
                    product_id: p.id,
                    name: p.name,
                    price: p.price,
                    qty,
                    notes,
                    image: p.image
                };
                const cart = JSON.parse(localStorage.getItem('hn_cart') || '[]');
                cart.push(item);
                localStorage.setItem('hn_cart', JSON.stringify(cart));
                alert(`${p.name} (${qty}) agregado al carrito`);
            });
        }
    })
    .catch(e => { console.error(e); alert('Error cargando productos') });

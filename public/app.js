const state = {
    products: [],
    categories: [],
    cart: loadCart(),
    history: [],
};

const $ = (selector) => document.querySelector(selector);
const money = (value) => new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 }).format(value);

function loadCart() {
    try {
        return JSON.parse(localStorage.getItem('shopsmart-cart') || '[]');
    } catch {
        return [];
    }
}

function saveCart() {
    localStorage.setItem('shopsmart-cart', JSON.stringify(state.cart));
}

function showToast(message) {
    const toast = $('#toast');
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(showToast.timer);
    showToast.timer = setTimeout(() => toast.classList.remove('show'), 2400);
}

async function api(url, options = {}) {
    const response = await fetch(url, {
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', ...(options.headers || {}) },
        ...options,
    });
    const payload = await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(payload.message || 'Something went wrong.');
    return payload;
}

async function loadProducts() {
    const search = $('#search').value.trim();
    const category = $('#categoryFilter').value;
    const maxPrice = $('#priceFilter').value;
    const params = new URLSearchParams();
    if (search) params.set('search', search);
    if (category) params.set('category', category);
    if (maxPrice) params.set('max_price', maxPrice);

    try {
        const payload = await api(`/api/products?${params}`);
        state.products = payload.data;
        state.categories = payload.categories;
        renderCategories();
        renderProducts();
    } catch (error) {
        $('#productGrid').innerHTML = '<div class="empty-state">Products could not be loaded.</div>';
        showToast(error.message);
    }
}

function renderCategories() {
    const select = $('#categoryFilter');
    const selected = select.value;
    select.innerHTML = '<option value="">All categories</option>' +
        state.categories.map(category => `<option value="${escapeHtml(category)}">${escapeHtml(category)}</option>`).join('');
    select.value = selected;
}

function renderProducts() {
    $('#resultCount').textContent = `${state.products.length} product${state.products.length === 1 ? '' : 's'}`;
    $('#productGrid').innerHTML = state.products.length
        ? state.products.map(product => `
            <article class="product-card">
                <img class="product-image" src="${escapeAttribute(product.image)}" alt="${escapeAttribute(product.name)}" loading="lazy">
                <div class="product-content">
                    <span class="product-category">${escapeHtml(product.category)}</span>
                    <h3>${escapeHtml(product.name)}</h3>
                    <p>${escapeHtml(product.description)}</p>
                    <div class="product-bottom">
                        <div><span class="price">${money(product.price)}</span><span class="availability">${product.available ? 'In stock' : 'Out of stock'}</span></div>
                        <div class="card-actions">
                            <button class="small-button" data-details="${product.id}">Details</button>
                            <button class="small-button add" data-add="${product.id}" ${product.available ? '' : 'disabled'}>Add</button>
                        </div>
                    </div>
                </div>
            </article>`).join('')
        : '<div class="empty-state">No products match those filters.</div>';
}

async function syncCart() {
    if (!state.cart.length) {
        const summary = {
            items: [],
            subtotal: 0,
            shipping: 0,
            total: 0,
            currency: 'INR',
        };
        saveCart();
        renderCart(summary);
        return summary;
    }

    const payload = await api('/api/cart/calculate', {
        method: 'POST',
        body: JSON.stringify({ items: state.cart }),
    });
    saveCart();
    renderCart(payload.data);
    return payload.data;
}

function renderCart(summary) {
    const count = state.cart.reduce((total, item) => total + Number(item.quantity), 0);
    $('#cartCount').textContent = count;
    $('#cartItems').innerHTML = state.cart.length
        ? state.cart.map(item => {
            const product = summary.items.find(line => line.product_id === item.product_id);
            if (!product) return '';
            return `
                <div class="cart-item">
                    <img src="${escapeAttribute(product.product.image)}" alt="">
                    <div>
                        <h4>${escapeHtml(product.product.name)}</h4>
                        <span>${money(product.product.price)}</span>
                        <div class="quantity-controls">
                            <button data-quantity="${item.product_id}" data-change="-1" aria-label="Decrease quantity">−</button>
                            <span>${item.quantity}</span>
                            <button data-quantity="${item.product_id}" data-change="1" aria-label="Increase quantity">+</button>
                            <button data-remove="${item.product_id}" aria-label="Remove item">Remove</button>
                        </div>
                    </div>
                    <strong>${money(product.line_total)}</strong>
                </div>`;
        }).join('')
        : '<div class="empty-state">Your cart is empty.</div>';
    $('#cartSummary').innerHTML = `
        <div class="summary-row"><span>Subtotal</span><span>${money(summary.subtotal)}</span></div>
        <div class="summary-row"><span>Shipping</span><span>${summary.shipping === 0 ? 'Free' : money(summary.shipping)}</span></div>
        <div class="summary-row total"><span>Total</span><span>${money(summary.total)}</span></div>`;
    $('#checkoutSummary').innerHTML = `
        <div class="summary-row"><span>Subtotal</span><span>${money(summary.subtotal)}</span></div>
        <div class="summary-row"><span>Shipping</span><span>${summary.shipping === 0 ? 'Free' : money(summary.shipping)}</span></div>
        <div class="summary-row total"><span>Total</span><span>${money(summary.total)}</span></div>`;
}

async function addToCart(id) {
    const existing = state.cart.find(item => item.product_id === String(id));
    if (existing) existing.quantity = Math.min(existing.quantity + 1, 10);
    else state.cart.push({ product_id: String(id), quantity: 1 });
    try {
        await syncCart();
        showToast('Added to your cart');
    } catch (error) {
        showToast(error.message);
        await syncCart();
    }
};

async function openProduct(id) {
    try {
        const payload = await api(`/api/products/${id}`);
        const product = payload.data;
        $('#productModalBody').innerHTML = `
            <div class="product-detail">
                <img src="${escapeAttribute(product.image)}" alt="${escapeAttribute(product.name)}">
                <div>
                    <span class="product-category">${escapeHtml(product.category)}</span>
                    <h2 id="productModalTitle">${escapeHtml(product.name)}</h2>
                    <strong class="price">${money(product.price)}</strong>
                    <span class="availability">${product.available ? 'In stock' : 'Out of stock'}</span>
                    <p>${escapeHtml(product.description)}</p>
                    <ul class="spec-list">${Object.entries(product.specifications).map(([key, value]) => `<li><span>${escapeHtml(key)}</span><strong>${escapeHtml(value)}</strong></li>`).join('')}</ul>
                    <button class="primary-button" data-add="${product.id}" ${product.available ? '' : 'disabled'}>Add to cart</button>
                    <button class="small-button" id="explainProduct" data-explain="${product.id}">Explain with AI</button>
                </div>
            </div>
            <div class="ai-explanation" id="productExplanation" hidden></div>`;
        showModal($('#productModal'));
    } catch (error) {
        showToast(error.message);
    }
}

async function explainProduct(id) {
    const box = $('#productExplanation');
    box.hidden = false;
    box.textContent = 'Getting a simple explanation...';
    try {
        const payload = await api(`/api/ai/products/${id}/explain`);
        box.textContent = payload.data.answer;
    } catch (error) {
        box.textContent = error.message;
    }
}

function showModal(modal) {
    $('#overlay').hidden = false;
    modal.hidden = false;
}

function hideModals() {
    $('#overlay').hidden = true;
    $('#checkoutModal').hidden = true;
    $('#productModal').hidden = true;
}

function togglePanel(panel, open) {
    $('#overlay').hidden = !open;
    panel.classList.toggle('open', open);
    panel.setAttribute('aria-hidden', String(!open));
}

async function sendChat(message) {
    const bubble = document.createElement('div');
    bubble.className = 'chat-message assistant';
    bubble.textContent = 'Thinking...';
    $('#chatMessages').appendChild(bubble);
    $('#chatMessages').scrollTop = $('#chatMessages').scrollHeight;
    try {
        const payload = await api('/api/ai/assistant', {
            method: 'POST',
            body: JSON.stringify({ message, history: state.history }),
        });
        bubble.textContent = payload.data.answer;
        state.history.push({ role: 'user', content: message });
        state.history.push({ role: 'model', content: payload.data.answer });
        state.history = state.history.slice(-4);
        if (payload.data.products.length) {
            const links = document.createElement('div');
            links.innerHTML = payload.data.products.map(product =>
                `<button class="small-button" data-details="${product.id}">${escapeHtml(product.name)}</button>`
            ).join(' ');
            bubble.appendChild(links);
        }
    } catch (error) {
        bubble.textContent = error.message;
    }
    $('#chatMessages').scrollTop = $('#chatMessages').scrollHeight;
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, character => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
    }[character]));
}

function escapeAttribute(value) {
    return escapeHtml(value).replace(/`/g, '&#096;');
}

document.addEventListener('click', async (event) => {
    const add = event.target.closest('[data-add]');
    const details = event.target.closest('[data-details]');
    const explain = event.target.closest('[data-explain]');
    const quantity = event.target.closest('[data-quantity]');
    const remove = event.target.closest('[data-remove]');

    if (add) await addToCart(add.dataset.add);
    if (details) await openProduct(details.dataset.details);
    if (explain) await explainProduct(explain.dataset.explain);
    if (quantity) {
        const item = state.cart.find(line => line.product_id === quantity.dataset.quantity);
        if (item) item.quantity = Math.max(1, Math.min(10, item.quantity + Number(quantity.dataset.change)));
        await syncCart();
    }
    if (remove) {
        state.cart = state.cart.filter(line => line.product_id !== remove.dataset.remove);
        await syncCart();
    }
});

let searchTimer;
$('#search').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(loadProducts, 250);
});
$('#categoryFilter').addEventListener('change', loadProducts);
$('#priceFilter').addEventListener('change', loadProducts);
$('#cartToggle').addEventListener('click', async () => {
    await syncCart().catch(error => showToast(error.message));
    togglePanel($('#cartDrawer'), true);
});
$('#cartClose').addEventListener('click', () => togglePanel($('#cartDrawer'), false));
$('#assistantToggle').addEventListener('click', () => togglePanel($('#assistantPanel'), true));
$('#heroAssistant').addEventListener('click', () => togglePanel($('#assistantPanel'), true));
$('#assistantClose').addEventListener('click', () => togglePanel($('#assistantPanel'), false));
$('#checkoutOpen').addEventListener('click', async () => {
    if (!state.cart.length) return showToast('Add a product before checkout.');
    togglePanel($('#cartDrawer'), false);
    await syncCart().catch(error => showToast(error.message));
    showModal($('#checkoutModal'));
});
$('#checkoutClose').addEventListener('click', hideModals);
$('#productModalClose').addEventListener('click', hideModals);
$('#overlay').addEventListener('click', () => {
    togglePanel($('#cartDrawer'), false);
    togglePanel($('#assistantPanel'), false);
    hideModals();
});
$('#chatForm').addEventListener('submit', async (event) => {
    event.preventDefault();
    const input = $('#chatInput');
    const message = input.value.trim();
    if (!message) return;
    input.value = '';
    const bubble = document.createElement('div');
    bubble.className = 'chat-message user';
    bubble.textContent = message;
    $('#chatMessages').appendChild(bubble);
    await sendChat(message);
});
$('#checkoutForm').addEventListener('submit', async (event) => {
    event.preventEventDefault();
    const form = new FormData(event.target);
    const customer = Object.fromEntries(form.entries());
    try {
        const payload = await api('/api/checkout', {
            method: 'POST',
            body: JSON.stringify({ customer, items: state.cart }),
        });
        state.cart = [];
        saveCart();
        await syncCart();
        hideModals();
        showToast(payload.data.message);
    } catch (error) {
        showToast(error.message);
    }
});

loadProducts();
syncCart().catch(() => {});

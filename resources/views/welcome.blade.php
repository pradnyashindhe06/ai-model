<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ShopSmart AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/app.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/" aria-label="ShopSmart home">
            <span class="brand-mark">S</span>
            <span>ShopSmart <b>AI</b></span>
        </a>
        <div class="header-actions">
            <button class="icon-button" id="assistantToggle" aria-label="Open AI shopping assistant">
                <span aria-hidden="true">✦</span> AI Assistant
            </button>
            <button class="cart-button" id="cartToggle" aria-label="Open shopping cart">
                Cart <span id="cartCount">0</span>
            </button>
        </div>
    </header>

    <main>
        <section class="hero">
            <div>
                <p class="eyebrow">SMARTER SHOPPING, SIMPLIFIED</p>
                <h1>Find what fits your life.</h1>
                <p>Explore verified products and get clear, AI-powered guidance without the guesswork.</p>
                <button class="primary-button" id="heroAssistant">Ask the AI assistant</button>
            </div>
            <div class="hero-card" aria-label="Featured product">
                <span class="hero-label">AI PICK</span>
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80" alt="Wireless headphones">
                <strong>UrbanBeat Wireless Headphones</strong>
                <span>Comfortable sound for every day</span>
            </div>
        </section>

        <section class="catalogue" id="products">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">CURATED FOR EVERYDAY LIFE</p>
                    <h2>Explore the collection</h2>
                </div>
                <p id="resultCount" aria-live="polite"></p>
            </div>
            <div class="catalogue-controls">
                <label class="search-field">
                    <span aria-hidden="true">⌕</span>
                    <input id="search" type="search" placeholder="Search products..." autocomplete="off">
                </label>
                <select id="categoryFilter" aria-label="Filter by category">
                    <option value="">All categories</option>
                </select>
                <select id="priceFilter" aria-label="Filter by maximum price">
                    <option value="">Any price</option>
                    <option value="1500">Up to ₹1,500</option>
                    <option value="2000">Up to ₹2,000</option>
                    <option value="3000">Up to ₹3,000</option>
                    <option value="5000">Up to ₹5,000</option>
                </select>
            </div>
            <div class="product-grid" id="productGrid">
                <div class="loading">Loading products...</div>
            </div>
        </section>
    </main>

    <div class="overlay" id="overlay" hidden></div>

    <aside class="cart-drawer" id="cartDrawer" aria-label="Shopping cart" aria-hidden="true">
        <div class="drawer-header">
            <div>
                <p class="eyebrow">YOUR SELECTION</p>
                <h2>Shopping cart</h2>
            </div>
            <button class="close-button" id="cartClose" aria-label="Close cart">×</button>
        </div>
        <div id="cartItems" class="cart-items"></div>
        <div class="cart-summary" id="cartSummary"></div>
        <button class="primary-button full-width" id="checkoutOpen">Continue to checkout</button>
    </aside>

    <aside class="assistant-panel" id="assistantPanel" aria-label="AI shopping assistant" aria-hidden="true">
        <div class="drawer-header">
            <div>
                <p class="eyebrow">POWERED BY GEMINI</p>
                <h2>AI shopping assistant</h2>
            </div>
            <button class="close-button" id="assistantClose" aria-label="Close assistant">×</button>
        </div>
        <div class="assistant-notice">Answers use only verified product information from this store.</div>
        <div class="chat-messages" id="chatMessages">
            <div class="chat-message assistant">Hi! I can help compare products, find options within a budget, or explain features.</div>
        </div>
        <form id="chatForm" class="chat-form">
            <input id="chatInput" type="text" placeholder="Ask about products..." maxlength="1800" required>
            <button type="submit" aria-label="Send message">→</button>
        </form>
    </aside>

    <div class="modal" id="checkoutModal" role="dialog" aria-modal="true" aria-labelledby="checkoutTitle" hidden>
        <button class="close-button modal-close" id="checkoutClose" aria-label="Close checkout">×</button>
        <p class="eyebrow">DUMMY CHECKOUT</p>
        <h2 id="checkoutTitle">Complete your order</h2>
        <form id="checkoutForm">
            <div class="form-grid">
                <label>Full name<input name="name" required maxlength="100"></label>
                <label>Email<input name="email" type="email" required maxlength="150"></label>
                <label>Phone<input name="phone" required maxlength="20" pattern="[0-9+() -]{7,20}"></label>
                <label class="span-two">Address<textarea name="address" required maxlength="300"></textarea></label>
            </div>
            <div class="checkout-summary" id="checkoutSummary"></div>
            <button class="primary-button full-width" type="submit">Confirm dummy order</button>
            <p class="fine-print">No payment is collected. This demonstration uses verified backend calculations.</p>
        </form>
    </div>

    <div class="modal product-modal" id="productModal" role="dialog" aria-modal="true" aria-labelledby="productModalTitle" hidden>
        <button class="close-button modal-close" id="productModalClose" aria-label="Close product details">×</button>
        <div id="productModalBody"></div>
    </div>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>
    <script src="/app.js" defer></script>
</body>
</html>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sklep — Lab 6 (JavaScript + Fetch API)</title>
    <!--
        ╔══════════════════════════════════════════════════════════╗
        ║  LABORATORIUM 6: JavaScript + Fetch API                 ║
        ║  Cel: Komunikacja frontend ↔ backend BEZ przeładowania  ║
        ║  Frontend: ten plik (HTML + JS)                         ║
        ║  Backend:  api.php (REST API, zwraca JSON)              ║
        ╚══════════════════════════════════════════════════════════╝

        ZADANIA:
        1. Dodaj wyszukiwarkę "na żywo" (input event + fetch z ?search=...)
        2. Dodaj edycję produktu (PUT/PATCH do api.php)
        3. Dodaj sortowanie klikając w nagłówki tabeli (sort w JS)
        4. Wydziel kod JS do osobnego pliku app.js (moduły)
        5. Dodaj localStorage: zapamiętaj wybrany filtr kategorii
    -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .loading { text-align: center; padding: 40px; color: #94a3b8; }
        .fade-in { animation: fadeIn 0.3s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        #status { transition: opacity 0.3s; }
    </style>
</head>
<body class="bg-light">

<div class="container mt-4 mb-5">

    <header class="text-center mb-4">
        <h1 class="display-6 fw-bold text-primary">⚡ CorpoShop <small class="text-info">JS</small></h1>
        <p class="text-muted">Lab 6: JavaScript — wszystko działa BEZ przeładowania strony</p>
    </header>

    <!-- Status (komunikaty JS) -->
    <div id="status"></div>

    <div class="row g-4">

        <!-- ===== FORMULARZ (obsługiwany przez JS, nie PHP!) ===== -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3">
                    <h5 class="mb-0">➕ Dodaj produkt</h5>
                </div>
                <div class="card-body">
                    <!-- BEZ action="" i method="" — JS przejmuje kontrolę -->
                    <form id="add-form">
                        <div class="mb-3">
                            <label for="name" class="form-label small fw-bold text-muted">Nazwa</label>
                            <input type="text" class="form-control" id="name" required placeholder="np. Monitor LG 32&quot;">
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label small fw-bold text-muted">Cena (zł)</label>
                            <input type="number" class="form-control" id="price" required min="0.01" step="0.01" placeholder="1299.99">
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label small fw-bold text-muted">Kategoria</label>
                            <select class="form-select" id="category" required>
                                <option value="">-- wybierz --</option>
                                <option value="elektronika">Elektronika</option>
                                <option value="audio">Audio</option>
                                <option value="peryferia">Peryferia</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="in_stock" class="form-label small fw-bold text-muted">Ilość w magazynie</label>
                            <input type="number" class="form-control" id="in_stock" min="0" value="0">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold" id="submit-btn">
                            Dodaj do bazy
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ===== TABELA PRODUKTÓW (renderowana przez JS) ===== -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">📋 Produkty <small class="text-muted" id="count-badge"></small></h5>
                    <!-- Filtry (obsługiwane JS) -->
                    <div id="filters">
                        <button class="btn btn-sm btn-primary" data-category="all">Wszystkie</button>
                        <button class="btn btn-sm btn-outline-primary" data-category="elektronika">Elektronika</button>
                        <button class="btn btn-sm btn-outline-primary" data-category="audio">Audio</button>
                        <button class="btn btn-sm btn-outline-primary" data-category="peryferia">Peryferia</button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <!-- Tu JS wstawi tabelę -->
                    <div id="products-container">
                        <div class="loading">⏳ Ładowanie...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== LOG ŻĄDAŃ HTTP (edukacyjne) ===== -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between">
            <h5 class="mb-0">📡 Log żądań HTTP</h5>
            <button class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('log').innerHTML = ''">Wyczyść</button>
        </div>
        <div class="card-body">
            <div id="log" style="font-family: monospace; font-size: 0.8rem; max-height: 200px; overflow-y: auto;"></div>
        </div>
    </div>

</div>

<script>
// ═══════════════════════════════════════════════════════════════
// KONFIGURACJA
// ═══════════════════════════════════════════════════════════════
const API_URL = '/lab6/api.php';
let currentCategory = 'all';

// ═══════════════════════════════════════════════════════════════
// FUNKCJE POMOCNICZE
// ═══════════════════════════════════════════════════════════════

// Logowanie żądań HTTP (edukacyjne — student widzi co się dzieje)
function logRequest(method, url, status, data = null) {
    const log = document.getElementById('log');
    const time = new Date().toLocaleTimeString();
    const color = status < 300 ? '#10b981' : '#ef4444';
    const dataStr = data ? ` → ${JSON.stringify(data).substring(0, 80)}...` : '';
    log.innerHTML += `<div><span style="color:#94a3b8">[${time}]</span> <strong style="color:${color}">${method} ${status}</strong> ${url}${dataStr}</div>`;
    log.scrollTop = log.scrollHeight;
}

// Pokaż komunikat
function showStatus(message, type = 'success') {
    const el = document.getElementById('status');
    el.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show fade-in">${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
    setTimeout(() => { el.innerHTML = ''; }, 4000);
}

// Formatuj cenę
function formatPrice(price) {
    return parseFloat(price).toLocaleString('pl-PL', { minimumFractionDigits: 2 }) + ' zł';
}

// ═══════════════════════════════════════════════════════════════
// POBIERANIE PRODUKTÓW (GET)
// ═══════════════════════════════════════════════════════════════
async function loadProducts(category = 'all') {
    const container = document.getElementById('products-container');
    container.innerHTML = '<div class="loading">⏳ Ładowanie...</div>';

    try {
        const url = category !== 'all' 
            ? `${API_URL}?category=${encodeURIComponent(category)}` 
            : API_URL;

        const response = await fetch(url);
        const products = await response.json();
        
        logRequest('GET', url, response.status, products);

        if (!response.ok) {
            throw new Error(products.error || `HTTP ${response.status}`);
        }

        renderProducts(products);
        document.getElementById('count-badge').textContent = `(${products.length})`;

    } catch (error) {
        container.innerHTML = `<div class="alert alert-danger m-3">Błąd: ${error.message}</div>`;
        logRequest('GET', API_URL, 0);
    }
}

// ═══════════════════════════════════════════════════════════════
// RENDEROWANIE TABELI (DOM manipulation)
// ═══════════════════════════════════════════════════════════════
function renderProducts(products) {
    const container = document.getElementById('products-container');

    if (products.length === 0) {
        container.innerHTML = '<p class="text-center text-muted py-4">Brak produktów</p>';
        return;
    }

    // Budujemy HTML z tablicy danych (map → join)
    const rows = products.map(p => `
        <tr class="fade-in ${p.in_stock == 0 ? 'table-warning' : ''}">
            <td class="text-muted">#${p.id}</td>
            <td class="fw-bold">${escapeHtml(p.name)}</td>
            <td><span class="badge bg-primary bg-opacity-10 text-primary">${escapeHtml(p.category)}</span></td>
            <td>${formatPrice(p.price)}</td>
            <td>${p.in_stock > 0 
                ? `<span class="text-success">${p.in_stock} szt.</span>` 
                : '<span class="text-danger fw-bold">Brak</span>'}</td>
            <td>
                <button class="btn btn-outline-danger btn-sm" onclick="deleteProduct(${p.id}, '${escapeHtml(p.name)}')">
                    🗑️ Usuń
                </button>
            </td>
        </tr>
    `).join('');

    container.innerHTML = `
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>ID</th><th>Nazwa</th><th>Kategoria</th><th>Cena</th><th>Magazyn</th><th>Akcje</th></tr>
            </thead>
            <tbody>${rows}</tbody>
        </table>
    `;
}

// Zabezpieczenie przed XSS (odpowiednik htmlspecialchars z PHP)
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ═══════════════════════════════════════════════════════════════
// DODAWANIE PRODUKTU (POST)
// ═══════════════════════════════════════════════════════════════
async function addProduct(event) {
    event.preventDefault(); // ← Nie przeładowuj strony!

    const submitBtn = document.getElementById('submit-btn');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Dodawanie...';

    // Zbierz dane z formularza
    const data = {
        name:     document.getElementById('name').value.trim(),
        price:    parseFloat(document.getElementById('price').value),
        category: document.getElementById('category').value,
        in_stock: parseInt(document.getElementById('in_stock').value) || 0,
    };

    try {
        const response = await fetch(API_URL, {
            method: 'POST',                              // ← POST, nie GET!
            headers: { 'Content-Type': 'application/json' }, // ← "Lecą dane JSON"
            body: JSON.stringify(data),                    // ← Obiekt JS → tekst JSON
        });

        const result = await response.json();
        logRequest('POST', API_URL, response.status, result);

        if (!response.ok) {
            throw new Error(result.error || `HTTP ${response.status}`);
        }

        showStatus(`✅ Dodano: ${escapeHtml(data.name)}`);
        document.getElementById('add-form').reset();
        loadProducts(currentCategory); // Odśwież listę

    } catch (error) {
        showStatus(`❌ Błąd: ${error.message}`, 'danger');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Dodaj do bazy';
    }
}

// ═══════════════════════════════════════════════════════════════
// USUWANIE PRODUKTU (DELETE)
// ═══════════════════════════════════════════════════════════════
async function deleteProduct(id, name) {
    if (!confirm(`Na pewno usunąć "${name}"?`)) return;

    try {
        const url = `${API_URL}?id=${id}`;
        const response = await fetch(url, { method: 'DELETE' });
        const result = await response.json();

        logRequest('DELETE', url, response.status, result);

        if (!response.ok) {
            throw new Error(result.error || `HTTP ${response.status}`);
        }

        showStatus(`🗑️ Usunięto: ${escapeHtml(name)}`);
        loadProducts(currentCategory);

    } catch (error) {
        showStatus(`❌ Błąd: ${error.message}`, 'danger');
    }
}

// ═══════════════════════════════════════════════════════════════
// FILTRY KATEGORII (event delegation)
// ═══════════════════════════════════════════════════════════════
document.getElementById('filters').addEventListener('click', (e) => {
    if (e.target.tagName !== 'BUTTON') return;

    currentCategory = e.target.dataset.category;

    // Aktualizuj wygląd przycisków
    document.querySelectorAll('#filters button').forEach(btn => {
        btn.className = btn.dataset.category === currentCategory
            ? 'btn btn-sm btn-primary'
            : 'btn btn-sm btn-outline-primary';
    });

    loadProducts(currentCategory);
});

// ═══════════════════════════════════════════════════════════════
// INICJALIZACJA
// ═══════════════════════════════════════════════════════════════
document.getElementById('add-form').addEventListener('submit', addProduct);

// Załaduj produkty przy starcie strony
loadProducts();
</script>

</body>
</html>
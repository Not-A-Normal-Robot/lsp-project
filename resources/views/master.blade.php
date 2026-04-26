<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master - {{ config('app.name') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body>
    <x-header />
    <main class="p-6">
        <!-- Tabs -->
        <div class="mb-6 border-b">
            <nav class="flex gap-4">
                <button class="tab-btn px-4 py-2 border-b-2 border-blue-500" data-tab="transactions">Transactions</button>
                <button class="tab-btn px-4 py-2 border-b-2" data-tab="items">Items</button>
                <button class="tab-btn px-4 py-2 border-b-2" data-tab="categories">Categories</button>
            </nav>
        </div>

        <!-- ================= TRANSACTIONS ================= -->
        <div class="tab-content" id="transactions">
            <h2 class="text-xl font-semibold mb-4">Transactions</h2>

            <form id="transaction-form" class="bg-white p-4 rounded shadow mb-6">
                <div class="grid grid-cols-2 gap-4">
                    <input type="date" name="date" class="border p-2 rounded" required>
                    <input type="number" name="pay_total" placeholder="Pay Total" class="border p-2 rounded" required>
                </div>

                <div class="mt-4">
                    <h3 class="font-medium mb-2">Items</h3>
                    <div id="transaction-items"></div>
                    <button type="button" onclick="addTransactionItem()" class="mt-2 px-3 py-1 bg-blue-500 text-white rounded">
                        + Add Item
                    </button>
                </div>

                <button class="mt-4 bg-green-500 text-white px-4 py-2 rounded">Save</button>
            </form>

            <table class="w-full text-sm bg-white rounded shadow">
                <thead>
                    <tr class="border-b">
                        <th>ID</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Pay</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="transaction-table"></tbody>
            </table>
        </div>

        <!-- ================= ITEMS ================= -->
        <div class="tab-content hidden" id="items">
            <h2 class="text-xl font-semibold mb-4">Items</h2>

            <form id="item-form" class="bg-white p-4 rounded shadow mb-6">
                <div class="grid grid-cols-2 gap-4">
                    <input type="text" name="name" placeholder="Item Name" class="border p-2 rounded" required>
                    <input type="number" name="price" placeholder="Price" class="border p-2 rounded" required>
                    <input type="number" name="stock" placeholder="Stock" class="border p-2 rounded" required>

                    <select name="category_id" id="category-select" class="border p-2 rounded" required></select>
                </div>

                <button class="mt-4 bg-green-500 text-white px-4 py-2 rounded">Save</button>
            </form>

            <table class="w-full text-sm bg-white rounded shadow">
                <thead>
                    <tr class="border-b">
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="item-table"></tbody>
            </table>
        </div>

        <!-- ================= CATEGORIES ================= -->
        <div class="tab-content hidden" id="categories">
            <h2 class="text-xl font-semibold mb-4">Categories</h2>

            <form id="category-form" class="bg-white p-4 rounded shadow mb-6">
                <input type="text" name="name" placeholder="Category Name" class="border p-2 rounded w-full" required>
                <button class="mt-4 bg-green-500 text-white px-4 py-2 rounded">Save</button>
            </form>

            <table class="w-full text-sm bg-white rounded shadow">
                <thead>
                    <tr class="border-b">
                        <th>ID</th>
                        <th>Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="category-table"></tbody>
            </table>
        </div>
        <script>
            const CSRF_TOKEN = '{{ csrf_token() }}';

            // ================= API =================
            const API = {
                transactions: '/api/master/transaction',
                items: '/api/master/item',
                categories: '/api/master/category',
            };

            // ================= STATE =================
            let itemsData = [];
            let categoriesData = [];

            // ================= HELPERS =================
            const qs = (s) => document.querySelector(s);
            const qsa = (s) => document.querySelectorAll(s);

            async function fetchJSON(url) {
                const res = await fetch(url);
                return res.json();
            }

            async function sendRequest(url, method = 'GET', body = null, isJSON = false) {
                const options = {
                    method,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    }
                };

                if (body) {
                    if (isJSON) {
                        options.headers['Content-Type'] = 'application/json';
                        options.body = JSON.stringify(body);
                    } else {
                        options.body = body;
                    }
                }

                await fetch(url, options);
            }

            function createCell(text) {
                const td = document.createElement('td');
                td.textContent = text ?? '';
                return td;
            }

            function createDeleteButton(onClick) {
                const btn = document.createElement('button');
                btn.textContent = 'Delete';
                btn.className = 'text-red-500';
                btn.addEventListener('click', onClick);
                return btn;
            }

            // ================= TAB =================
            function initTabs() {
                qsa('.tab-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        qsa('.tab-content').forEach(c => c.classList.add('hidden'));
                        qs(`#${btn.dataset.tab}`).classList.remove('hidden');

                        qsa('.tab-btn').forEach(b => b.classList.remove('border-blue-500'));
                        btn.classList.add('border-blue-500');
                    });
                });
            }

            // ================= LOAD =================
            async function loadAll() {
                const [transactions, items, categories] = await Promise.all([
                    fetchJSON(API.transactions),
                    fetchJSON(API.items),
                    fetchJSON(API.categories),
                ]);

                itemsData = items;
                categoriesData = categories;

                renderTransactions(transactions);
                renderItems(items);
                renderCategories(categories);
                populateDropdowns();
            }

            // ================= RENDER =================
            function renderTransactions(data) {
                const table = qs('#transaction-table');
                table.innerHTML = '';

                data.forEach(t => {
                    const tr = document.createElement('tr');
                    tr.className = 'border-b';

                    tr.append(
                        createCell(t.id),
                        createCell(t.date),
                        createCell(t.total),
                        createCell(t.pay_total)
                    );

                    const actionTd = document.createElement('td');
                    actionTd.appendChild(
                        createDeleteButton(() => deleteTransaction(t.id))
                    );

                    tr.appendChild(actionTd);
                    table.appendChild(tr);
                });
            }

            function renderItems(data) {
                const table = qs('#item-table');
                table.innerHTML = '';

                data.forEach(i => {
                    const tr = document.createElement('tr');
                    tr.className = 'border-b';

                    tr.append(
                        createCell(i.id),
                        createCell(i.name),
                        createCell(i.price),
                        createCell(i.stock)
                    );

                    const actionTd = document.createElement('td');
                    actionTd.appendChild(
                        createDeleteButton(() => deleteItem(i.id))
                    );

                    tr.appendChild(actionTd);
                    table.appendChild(tr);
                });
            }

            function renderCategories(data) {
                const table = qs('#category-table');
                table.innerHTML = '';

                data.forEach(c => {
                    const tr = document.createElement('tr');
                    tr.className = 'border-b';

                    tr.append(
                        createCell(c.id),
                        createCell(c.name)
                    );

                    const actionTd = document.createElement('td');
                    actionTd.appendChild(
                        createDeleteButton(() => deleteCategory(c.id))
                    );

                    tr.appendChild(actionTd);
                    table.appendChild(tr);
                });
            }

            // ================= DROPDOWN =================
            function populateDropdowns() {
                const select = qs('#category-select');
                select.innerHTML = '';

                categoriesData.forEach(c => {
                    const opt = document.createElement('option');
                    opt.value = c.id;
                    opt.textContent = c.name;
                    select.appendChild(opt);
                });
            }

            // ================= TRANSACTION ITEMS =================
            function addTransactionItem() {
                const div = document.createElement('div');
                div.className = "grid grid-cols-2 gap-2 mb-2";

                const select = document.createElement('select');
                select.className = "border p-2 rounded item-id";

                itemsData.forEach(i => {
                    const opt = document.createElement('option');
                    opt.value = i.id;
                    opt.textContent = i.name;
                    select.appendChild(opt);
                });

                const input = document.createElement('input');
                input.type = 'number';
                input.className = "border p-2 rounded qty";
                input.placeholder = "Qty";

                div.append(select, input);
                qs('#transaction-items').appendChild(div);
            }

            // ================= FORMS =================
            function initForms() {
                qs('#category-form').addEventListener('submit', async e => {
                    e.preventDefault();
                    await sendRequest(API.categories, 'POST', new FormData(e.target));
                    e.target.reset();
                    loadAll();
                });

                qs('#item-form').addEventListener('submit', async e => {
                    e.preventDefault();
                    await sendRequest(API.items, 'POST', new FormData(e.target));
                    e.target.reset();
                    loadAll();
                });

                qs('#transaction-form').addEventListener('submit', async e => {
                    e.preventDefault();

                    const form = e.target;

                    const payload = {
                        date: form.date.value,
                        pay_total: form.pay_total.value,
                        items: [...qs('#transaction-items').children].map(d => ({
                            item_id: d.querySelector('.item-id').value,
                            qty: d.querySelector('.qty').value
                        }))
                    };

                    await sendRequest(API.transactions, 'POST', payload, true);

                    form.reset();
                    qs('#transaction-items').innerHTML = '';
                    loadAll();
                });
            }

            // ================= DELETE =================
            async function deleteCategory(id) {
                await sendRequest(`${API.categories}/${id}`, 'DELETE');
                loadAll();
            }

            async function deleteItem(id) {
                await sendRequest(`${API.items}/${id}`, 'DELETE');
                loadAll();
            }

            async function deleteTransaction(id) {
                await sendRequest(`${API.transactions}/${id}`, 'DELETE');
                loadAll();
            }

            // ================= INIT =================
            function init() {
                initTabs();
                initForms();
                loadAll();
            }

            init();
        </script>
    </main>
    <x-footer />
</body>

</html>
(function () {
    const productsEl = document.getElementById('products');
    const sortEl = document.getElementById('sort');
    const categoryItems = document.querySelectorAll('#categories li[data-category-id]');
    const modal = new bootstrap.Modal(document.getElementById('productModal'));
    const modalTitle = document.getElementById('productModalTitle');
    const modalBody = document.getElementById('productModalBody');

    function getSelectedCategoryId() {
        const active = document.querySelector('#categories li.active');
        return active ? parseInt(active.dataset.categoryId, 10) : '';
    }

    function loadProducts() {
        const categoryId = getSelectedCategoryId();
        const sort = sortEl.value;
        const params = new URLSearchParams();
        if (categoryId !== '') params.set('category_id', categoryId);
        params.set('sort', sort);
        params.set('action', 'products');

        fetch('?' + params.toString(), {
            headers: { 'Content-Type': 'application/json' }
        })
            .then(r => r.json())
            .then(products => {
                productsEl.innerHTML = products.map(p => {
                    const data = JSON.stringify(p);
                    return `<div class="col"><div class="card h-100"><div class="card-body">
                        <h6 class="card-title">${escapeHtml(p.name)}</h6>
                        <p class="card-text">${Number(p.price).toFixed(2)} грн</p>
                        <button type="button" class="btn btn-primary btn-sm btn-buy" data-product='${escapeAttr(data)}'>Купити</button>
                    </div></div></div>`;
                }).join('');
                updateUrl(categoryId, sort);
                bindBuyButtons();
            });
    }

    function updateUrl(categoryId, sort) {
        const params = new URLSearchParams(window.location.search);
        if (categoryId !== '') params.set('category_id', categoryId); else params.delete('category_id');
        params.set('sort', sort);
        const url = window.location.pathname + '?' + params.toString();
        window.history.replaceState({}, '', url);
    }

    function escapeHtml(s) {
        const div = document.createElement('div');
        div.textContent = s;
        return div.innerHTML;
    }
    function escapeAttr(s) {
        return s.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function bindBuyButtons() {
        productsEl.querySelectorAll('.btn-buy').forEach(btn => {
            btn.addEventListener('click', function () {
                const product = JSON.parse(this.dataset.product);
                modalTitle.textContent = product.name;
                modalBody.innerHTML = `<p>Ціна: ${Number(product.price).toFixed(2)} грн</p><p>Дата: ${product.created_at}</p>`;
                modal.show();
            });
        });
    }

    categoryItems.forEach(li => {
        li.addEventListener('click', function () {
            categoryItems.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            loadProducts();
        });
    });
    sortEl.addEventListener('change', loadProducts);

    const urlParams = new URLSearchParams(window.location.search);
    const urlCategoryId = urlParams.get('category_id');
    if (urlCategoryId !== null) {
        const li = document.querySelector(`#categories li[data-category-id="${urlCategoryId}"]`);
        if (li) {
            categoryItems.forEach(l => l.classList.remove('active'));
            li.classList.add('active');
        }
    } else if (window.INITIAL_DATA && window.INITIAL_DATA.category_id) {
        const li = document.querySelector(`#categories li[data-category-id="${window.INITIAL_DATA.category_id}"]`);
        if (li) {
            categoryItems.forEach(l => l.classList.remove('active'));
            li.classList.add('active');
        }
    }

    bindBuyButtons();
})();
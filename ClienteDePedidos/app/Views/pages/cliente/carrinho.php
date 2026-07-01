<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/public') ?>

<?= $this->section('title') ?>Carrinho<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="mb-0">Seu carrinho</h3>
                    <a href="<?= site_url('cardapio') ?>" class="btn btn-sm btn-outline-secondary">Continuar comprando</a>
                </div>
                <div id="cartItems"></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h4 class="mb-3">Resumo</h4>
                <div class="d-flex justify-content-between text-muted">
                    <span>Itens</span>
                    <span id="summaryCount">0</span>
                </div>
                <div class="d-flex justify-content-between fw-bold fs-5 mt-2">
                    <span>Total</span>
                    <span id="summaryTotal">R$ 0,00</span>
                </div>
                <a href="<?= site_url('checkout') ?>" class="btn btn-primary w-100 mt-4">Finalizar pedido</a>
            </div>
        </div>
    </div>
</div>

<script>
    function getCart() {
        return JSON.parse(localStorage.getItem('cantinaCart') || '[]');
    }

    function saveCart(cart) {
        localStorage.setItem('cantinaCart', JSON.stringify(cart));
        renderCart();
    }

    function formatCurrency(value) {
        return value.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }

    function renderCart() {
        const cart = getCart();
        const container = document.getElementById('cartItems');
        const summaryCount = document.getElementById('summaryCount');
        const summaryTotal = document.getElementById('summaryTotal');

        if (!cart.length) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <p class="text-muted mb-3">Seu carrinho está vazio.</p>
                    <a href="<?= site_url('cardapio') ?>" class="btn btn-primary">Voltar ao cardápio</a>
                </div>
            `;
            summaryCount.textContent = '0';
            summaryTotal.textContent = 'R$ 0,00';
            return;
        }

        let total = 0;
        container.innerHTML = '';
        cart.forEach(item => {
            const subtotal = item.price * item.quantity;
            total += subtotal;
            const row = document.createElement('div');
            row.className = 'd-flex align-items-center gap-3 border-bottom py-3';
            row.innerHTML = `
                <img src="${item.image}" alt="${item.name}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px;">
                <div class="flex-grow-1">
                    <h6 class="mb-1">${item.name}</h6>
                    <p class="mb-0 text-muted">${formatCurrency(item.price)}</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm" data-action="decrease" data-id="${item.id}">-</button>
                    <span class="fw-bold">${item.quantity}</span>
                    <button class="btn btn-outline-secondary btn-sm" data-action="increase" data-id="${item.id}">+</button>
                </div>
                <div class="text-end">
                    <strong>${formatCurrency(subtotal)}</strong>
                    <button class="btn btn-link text-danger p-0 d-block ms-auto" data-action="remove" data-id="${item.id}">Remover</button>
                </div>
            `;
            container.appendChild(row);
        });

        summaryCount.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);
        summaryTotal.textContent = formatCurrency(total);

        document.querySelectorAll('[data-action]').forEach(button => {
            button.addEventListener('click', () => {
                const id = Number(button.dataset.id);
                let updated = getCart();
                if (button.dataset.action === 'remove') {
                    updated = updated.filter(item => item.id !== id);
                } else if (button.dataset.action === 'increase') {
                    updated = updated.map(item => item.id === id ? { ...item, quantity: item.quantity + 1 } : item);
                } else {
                    updated = updated
                        .map(item => item.id === id ? { ...item, quantity: Math.max(0, item.quantity - 1) } : item)
                        .filter(item => item.quantity > 0);
                }
                saveCart(updated);
            });
        });
    }

    renderCart();
</script>
<?= $this->endSection() ?>

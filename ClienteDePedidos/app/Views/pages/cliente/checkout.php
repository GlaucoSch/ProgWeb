<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/public') ?>

<?= $this->section('title') ?>Checkout<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h3 class="mb-3">Finalizar pedido</h3>
                <!-- formulário HTML usado para enviar dados ao servidor -->
                <form id="checkoutForm">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="nome" required>
                    </div>
                    <div class="mb-3">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" class="form-control" id="telefone" required>
                    </div>
                    <div class="mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea class="form-control" id="observacoes" rows="4"></textarea>
                    </div>
                    <div class="d-flex">
                        <button type="button" class="btn btn-secondary me-2" onclick="window.location.href='<?= site_url('carrinho') ?>'">Voltar ao carrinho</button>
                        <button type="submit" class="btn btn-primary">Confirmar pedido</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h4 class="mb-3">Resumo</h4>
                <div id="checkoutItems"></div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total</span>
                    <span id="checkoutTotal">R$ 0,00</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function getCart() {
        return JSON.parse(localStorage.getItem('cantinaCart') || '[]');
    }

    function formatCurrency(value) {
        return value.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }

    function renderCheckoutSummary() {
        const cart = getCart();
        const container = document.getElementById('checkoutItems');
        const totalEl = document.getElementById('checkoutTotal');

        if (!cart.length) {
            container.innerHTML = '<p class="text-muted">Seu carrinho está vazio.</p>';
            totalEl.textContent = 'R$ 0,00';
            return;
        }

        let total = 0;
        container.innerHTML = '';
        cart.forEach(item => {
            const subtotal = item.price * item.quantity;
            total += subtotal;
            const row = document.createElement('div');
            row.className = 'd-flex justify-content-between align-items-center mb-2';
            row.innerHTML = `
                <span>${item.quantity}x ${item.name}</span>
                <span>${formatCurrency(subtotal)}</span>
            `;
            container.appendChild(row);
        });
        totalEl.textContent = formatCurrency(total);
    }

    document.getElementById('checkoutForm').addEventListener('submit', async function (event) {
        event.preventDefault();

        const cart = getCart();
        if (!cart.length) {
            alert('Adicione itens ao carrinho antes de finalizar.');
            return;
        }

        const payload = {
            status: 'novo',
            nome: document.getElementById('nome').value,
            telefone: document.getElementById('telefone').value,
            observacoes: document.getElementById('observacoes').value,
            produtos: cart.map(item => ({
                id_produto: item.id,
                quantidade: item.quantity,
                preco_unitario: item.price
            }))
        };

        try {
            const response = await fetch('<?= site_url('api/checkout') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.messages?.error || 'Erro ao finalizar pedido.');
            }

            localStorage.removeItem('cantinaCart');
            window.location.href = `<?= site_url('pedido') ?>/${data.id_pedido}`;
        } catch (error) {
            alert(error.message);
        }
    });

    renderCheckoutSummary();
</script>
<?= $this->endSection() ?>

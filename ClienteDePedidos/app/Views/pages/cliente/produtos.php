<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/public') ?>

<?= $this->section('title') ?>Cardápio<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p class="text-muted mb-1">Escolha o que deseja</p>
            <h2 class="fw-bold mb-0">Cardápio</h2>
        </div>
        <a href="<?= site_url('carrinho') ?>" class="btn btn-outline-primary position-relative">
            Carrinho
            <span class="badge bg-primary ms-2" id="cartCount">0</span>
        </a>
    </div>

    <div class="mb-4" id="categoryFilters">
        <button class="btn btn-sm btn-primary filter-btn active" data-filter="all">Todos</button>
    </div>

    <div id="productContainer" class="row g-4">
        <div class="col-12 text-center text-muted">Carregando produtos...</div>
    </div>
</div>

<script>
    function getCart() {
        return JSON.parse(localStorage.getItem('cantinaCart') || '[]');
    }

    function saveCart(cart) {
        localStorage.setItem('cantinaCart', JSON.stringify(cart));
        updateCartBadge();
    }

    function updateCartBadge() {
        const cart = getCart();
        const count = cart.reduce((sum, item) => sum + item.quantity, 0);
        document.getElementById('cartCount').textContent = count;
    }

    function setFilterButtons(categories) {
        const container = document.getElementById('categoryFilters');
        container.innerHTML = '<button class="btn btn-sm btn-primary filter-btn active" data-filter="all">Todos</button>';

        categories.forEach(category => {
            const button = document.createElement('button');
            button.className = 'btn btn-sm btn-outline-secondary filter-btn';
            button.dataset.filter = category;
            button.textContent = category;
            container.appendChild(button);
        });

        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active', 'btn-primary'));
                document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.add('btn-outline-secondary'));
                button.classList.add('active', 'btn-primary');
                button.classList.remove('btn-outline-secondary');
                const filter = button.dataset.filter;
                document.querySelectorAll('.product-card').forEach(card => {
                    const matches = filter === 'all' || card.dataset.category === filter;
                    card.style.display = matches ? '' : 'none';
                });
            });
        });
    }

    function renderProducts(produtos) {
        const container = document.getElementById('productContainer');
        container.innerHTML = '';

        if (!produtos.length) {
            container.innerHTML = '<div class="col-12 text-center text-muted">Nenhum produto disponível no momento.</div>';
            return;
        }

        const categories = [...new Set(produtos.map(p => p.categoria || 'Outros'))];
        setFilterButtons(categories);

        produtos.forEach(produto => {
            const card = document.createElement('div');
            card.className = 'col-12 col-sm-6 col-lg-4 product-card';
            card.dataset.category = produto.categoria || 'Outros';

            card.innerHTML = `
                <div class="card h-100 shadow-sm border-0">
                    <img src="${produto.imagem_url}" class="card-img-top" alt="${produto.nome}" style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="badge text-bg-light mb-2">${produto.categoria || 'Outros'}</span>
                                <h5 class="card-title mb-1">${produto.nome}</h5>
                            </div>
                            <strong class="text-primary">R$ ${Number(produto.preco || 0).toFixed(2).replace('.', ',')}</strong>
                        </div>
                        <p class="text-muted small mb-3">Estoque: ${Number(produto.estoque || 0)}</p>
                        <button class="btn btn-primary mt-auto add-to-cart"
                                data-id="${produto.id}"
                                data-name="${produto.nome}"
                                data-price="${produto.preco}"
                                data-image="${produto.imagem_url}">
                            Adicionar ao carrinho
                        </button>
                    </div>
                </div>
            `;

            container.appendChild(card);
        });

        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', () => {
                const cart = getCart();
                const item = {
                    id: Number(button.dataset.id),
                    name: button.dataset.name,
                    price: Number(button.dataset.price),
                    image: button.dataset.image,
                    quantity: 1
                };

                const existing = cart.find(product => product.id === item.id);
                if (existing) {
                    existing.quantity += 1;
                } else {
                    cart.push(item);
                }

                saveCart(cart);
                alert('Produto adicionado ao carrinho!');
            });
        });
    }

    async function loadProducts() {
        try {
            const response = await fetch('<?= site_url('api/produtos') ?>');
            if (!response.ok) {
                throw new Error('Não foi possível carregar os produtos.');
            }

            const data = await response.json();
            renderProducts(data.data || []);
        } catch (error) {
            document.getElementById('productContainer').innerHTML = `<div class="col-12 text-center text-danger">${error.message}</div>`;
        }
    }

    updateCartBadge();
    loadProducts();
</script>
<?= $this->endSection() ?>

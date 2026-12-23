<?php
require_once __DIR__ . '/../include/Auth.php';
requireLogin();

require_once __DIR__ . '/../backend/products.php';

$pageTitle = 'Products';
$root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

include __DIR__ . '/../include/header.php';
?>
<div class="portal-shell">
    <?php include __DIR__ . '/../include/sidebar.php'; ?>

    <div class="portal-main">
        <?php include __DIR__ . '/../include/navbar.php'; ?>

        <div class="portal-content">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h1 class="h3 mb-1">Products</h1>
                    <p class="text-muted mb-0">Manage products shown in the public catalog.</p>
                </div>
                <?php if ($canCreateProducts && !$editingProduct): ?>
                    <button class="btn-portal-gold" type="button" data-bs-toggle="modal" data-bs-target="#add-product-modal">
                        <i class="bi bi-plus-lg me-1"></i> Add product
                    </button>
                <?php endif; ?>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?>" role="status">
                    <?= htmlspecialchars($flash['msg'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if ($productLoadError): ?>
                <div class="alert alert-danger" role="alert">Products could not be loaded. Please try again later.</div>
            <?php endif; ?>
            <?php if ($categoriesLoadError): ?>
                <div class="alert alert-danger" role="alert">Product categories could not be loaded. Please try again later.</div>
            <?php endif; ?>

            <?php if ($editingProduct || $canCreateProducts): ?>
                <?php if ($editingProduct): ?>
                    <div class="p-card mb-4">
                        <div class="p-card-title">
                            Edit product
                            <a class="btn-portal-outline btn btn-sm" href="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>">Cancel</a>
                        </div>
                <?php else: ?>
                    <div class="modal fade" id="add-product-modal" tabindex="-1" aria-labelledby="add-product-modal-title" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h2 class="modal-title fs-5" id="add-product-modal-title">Add product</h2>
                                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                <?php endif; ?>
                    <form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="action" value="<?= $editingProduct ? 'update' : 'create' ?>">
                        <?php if ($editingProduct): ?>
                            <input type="hidden" name="id" value="<?= (int)$editingProduct['id'] ?>">
                        <?php endif; ?>

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="product-name" class="form-label fw-bold">Product name</label>
                                <input id="product-name" class="form-control" type="text" name="name" maxlength="200" value="<?= htmlspecialchars($editingProduct['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="product-category-toggle" class="form-label fw-bold">Category</label>
                                <div class="dropdown w-100">
                                    <button
                                        id="product-category-toggle"
                                        class="form-select text-start"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        data-bs-auto-close="outside"
                                        aria-expanded="false"
                                        aria-controls="product-category-menu"
                                    >Choose a category</button>
                                    <div id="product-category-menu" class="dropdown-menu w-100 p-2">
                                        <label class="visually-hidden" for="product-category-search">Search product categories</label>
                                        <input
                                            id="product-category-search"
                                            class="form-control form-control-sm"
                                            type="search"
                                            placeholder="Type to search categories..."
                                            autocomplete="off"
                                        >
                                        <div id="product-category-options" class="mt-2 overflow-auto" style="max-height:260px">
                                            <?php foreach ($productCategories as $category): ?>
                                                <button
                                                    class="dropdown-item"
                                                    type="button"
                                                    data-category-option
                                                    data-category-value="<?= (int)$category['id'] ?>"
                                                >
                                                    <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?><?= (int)$category['is_active'] === 1 ? '' : ' (Inactive category)' ?>
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                        <div id="product-category-empty" class="small text-muted px-2 py-2" hidden>No matching categories found.</div>
                                    </div>
                                </div>
                                <input
                                    id="product-category"
                                    type="hidden"
                                    name="category_id"
                                    value="<?= $editingProduct ? (int)$editingProduct['category_id'] : '' ?>"
                                >
                                <div id="product-category-feedback" class="invalid-feedback d-block" hidden>Please choose a category.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="product-slug" class="form-label fw-bold">URL slug</label>
                                <input id="product-slug" class="form-control" type="text" name="slug" maxlength="220" value="<?= htmlspecialchars($editingProduct['slug'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Generated from product name if blank">
                            </div>
                            <div class="col-md-6">
                                <label for="product-sort-order" class="form-label fw-bold">Display order</label>
                                <input id="product-sort-order" class="form-control" type="number" name="sort_order" min="0" step="1" value="<?= (int)($editingProduct['sort_order'] ?? 0) ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="product-short-description" class="form-label fw-bold">Short description</label>
                                <input id="product-short-description" class="form-control" type="text" name="short_description" maxlength="255" value="<?= htmlspecialchars($editingProduct['short_description'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="product-description" class="form-label fw-bold">Description</label>
                                <textarea id="product-description" class="form-control" name="description" rows="4"><?= htmlspecialchars($editingProduct['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="product-specifications" class="form-label fw-bold">Specifications</label>
                                <textarea id="product-specifications" class="form-control" name="specifications" rows="4"><?= htmlspecialchars($editingProduct['specifications'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>
                            <div class="col-12">
                                <label for="product-image" class="form-label fw-bold">Product photo <span class="text-muted fw-normal">(optional)</span></label>
                                <input id="product-image" class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                                <div class="form-text">JPG, PNG, or WebP; maximum 5 MB.</div>
                                <?php if ($editingProduct && !empty($editingProduct['image'])): ?>
                                    <div class="mt-3">
                                        <img
                                            class="img-fluid rounded mb-2"
                                            src="<?= htmlspecialchars($root, ENT_QUOTES, 'UTF-8') ?>/views/uploads/products/<?= rawurlencode($editingProduct['image']) ?>"
                                            alt="<?= htmlspecialchars($editingProduct['name'], ENT_QUOTES, 'UTF-8') ?>"
                                            style="max-height:220px;width:100%;object-fit:contain;background:var(--warm-white)"
                                        >
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="remove-product-image" name="remove_image" value="1">
                                            <label class="form-check-label" for="remove-product-image">Remove current photo</label>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12 d-flex flex-wrap gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="product-featured" name="is_featured" value="1" <?= !$editingProduct || (int)$editingProduct['is_featured'] === 1 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="product-featured">Featured product</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="product-active" name="is_active" value="1" <?= !$editingProduct || (int)$editingProduct['is_active'] === 1 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="product-active">Visible in public catalog</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn-portal-gold" type="submit">
                                    <i class="bi bi-box-seam me-1"></i> <?= $editingProduct ? 'Save changes' : 'Add product' ?>
                                </button>
                            </div>
                        </div>
                    </form>
                <?php if ($editingProduct): ?>
                    </div>
                <?php else: ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h2 class="h5 mb-0">Product list</h2>
                <span class="text-muted small"><?= count($products) ?> total</span>
            </div>

            <div class="p-card">
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="visually-hidden" for="product-search">Search products</label>
                        <input class="form-control" id="product-search" type="search" placeholder="Search products">
                    </div>
                    <div class="col-md-3">
                        <label class="visually-hidden" for="product-category-filter-toggle">Filter by category</label>
                        <div class="dropdown w-100">
                            <button
                                id="product-category-filter-toggle"
                                class="form-select text-start"
                                type="button"
                                data-bs-toggle="dropdown"
                                data-bs-auto-close="outside"
                                aria-expanded="false"
                                aria-controls="product-category-filter-menu"
                            >All categories</button>
                            <div id="product-category-filter-menu" class="dropdown-menu w-100 p-2">
                                <label class="visually-hidden" for="product-category-filter-search">Search categories</label>
                                <input
                                    id="product-category-filter-search"
                                    class="form-control form-control-sm"
                                    type="search"
                                    placeholder="Type to search categories..."
                                    autocomplete="off"
                                >
                                <div id="product-category-filter-options" class="mt-2 overflow-auto" style="max-height:260px">
                                    <button class="dropdown-item" type="button" data-category-option data-category-value="">All categories</button>
                                    <?php foreach ($productCategories as $category): ?>
                                        <button
                                            class="dropdown-item"
                                            type="button"
                                            data-category-option
                                            data-category-value="<?= (int)$category['id'] ?>"
                                        ><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></button>
                                    <?php endforeach; ?>
                                </div>
                                <div id="product-category-filter-empty" class="small text-muted px-2 py-2" hidden>No matching categories found.</div>
                            </div>
                        </div>
                        <select class="visually-hidden" id="product-category-filter" aria-hidden="true" tabindex="-1">
                            <option value="">All categories</option>
                            <?php foreach ($productCategories as $category): ?>
                                <option value="<?= (int)$category['id'] ?>"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="visually-hidden" for="product-status-filter">Filter by status</label>
                        <select class="form-select" id="product-status-filter">
                            <option value="">All statuses</option>
                            <option value="1">Visible</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>

                <?php if (!$products && !$productLoadError): ?>
                    <div class="portal-empty">No products have been added yet.</div>
                <?php elseif ($products): ?>
                    <div class="product-admin-grid" id="product-list">
                        <?php foreach ($products as $product): ?>
                            <article
                                class="p-card product-admin-card"
                                data-search="<?= htmlspecialchars(strtolower($product['name'] . ' ' . $product['slug'] . ' ' . ($product['category_name'] ?? '')), ENT_QUOTES, 'UTF-8') ?>"
                                data-category="<?= (int)$product['category_id'] ?>"
                                data-status="<?= (int)$product['is_active'] ?>"
                            >
                                <button
                                    class="product-admin-open"
                                    type="button"
                                    data-product-detail
                                    data-product-name="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-product-category="<?= htmlspecialchars($product['category_name'] ?? 'Uncategorized', ENT_QUOTES, 'UTF-8') ?>"
                                    data-product-slug="<?= htmlspecialchars($product['slug'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-product-short-description="<?= htmlspecialchars($product['short_description'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    data-product-description="<?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    data-product-specifications="<?= htmlspecialchars($product['specifications'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    data-product-image="<?= !empty($product['image']) ? htmlspecialchars($root . '/views/uploads/products/' . rawurlencode($product['image']), ENT_QUOTES, 'UTF-8') : '' ?>"
                                    data-product-featured="<?= (int)$product['is_featured'] ?>"
                                    data-product-status="<?= (int)$product['is_active'] ?>"
                                    data-product-order="<?= (int)$product['sort_order'] ?>"
                                >
                                    <span class="product-admin-image">
                                        <?php if (!empty($product['image'])): ?>
                                            <img
                                                src="<?= htmlspecialchars($root, ENT_QUOTES, 'UTF-8') ?>/views/uploads/products/<?= rawurlencode($product['image']) ?>"
                                                alt=""
                                                loading="lazy"
                                            >
                                        <?php else: ?>
                                            <i class="bi bi-box-seam" aria-hidden="true"></i>
                                        <?php endif; ?>
                                    </span>
                                    <span class="product-admin-card-body">
                                        <strong class="product-admin-card-title"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <span class="text-muted small"><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized', ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="product-admin-card-description"><?= htmlspecialchars($product['short_description'] ?: 'Click to view product details.', ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="d-flex flex-wrap gap-2 mt-1">
                                            <span class="badge <?= (int)$product['is_active'] === 1 ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                                <?= (int)$product['is_active'] === 1 ? 'Visible' : 'Inactive' ?>
                                            </span>
                                            <?php if ((int)$product['is_featured'] === 1): ?>
                                                <span class="badge text-bg-warning">Featured</span>
                                            <?php endif; ?>
                                        </span>
                                        <span class="small text-primary mt-2">View full details <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                                    </span>
                                </button>
                                <?php if ($canEditProducts || $canDeleteProducts): ?>
                                    <div class="product-admin-actions">
                                        <?php if ($canEditProducts): ?>
                                            <a class="btn-portal-outline btn btn-sm" href="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>?edit=<?= (int)$product['id'] ?>">
                                                <i class="bi bi-pencil me-1"></i> Edit
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($canDeleteProducts): ?>
                                            <form method="post" action="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>" onsubmit="return confirm('<?= (int)$product['is_active'] === 1 ? 'Hide' : 'Restore' ?> this product?');">
                                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="action" value="toggle_status">
                                                <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                                <button class="btn btn-sm <?= (int)$product['is_active'] === 1 ? 'btn-outline-danger' : 'btn-outline-success' ?>" type="submit">
                                                    <?= (int)$product['is_active'] === 1 ? 'Deactivate' : 'Activate' ?>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="product-admin-actions">
                                        <?php if ($canViewMessages): ?>
                                            <a class="btn-portal-gold btn btn-sm" href="<?= htmlspecialchars($messagesUrl, ENT_QUOTES, 'UTF-8') ?>?product=<?= rawurlencode($product['name']) ?>">
                                                Ask for Quotation / Inquire
                                            </a>
                                        <?php else: ?>
                                            <button class="btn-portal-gold btn btn-sm" type="button" disabled title="You do not have access to Messages">
                                                Ask for Quotation / Inquire
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <div id="product-empty-filtered" class="portal-empty" hidden>No products match these filters.</div>
                <?php endif; ?>
            </div>

            <div class="modal fade" id="product-details-modal" tabindex="-1" aria-labelledby="product-detail-title" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title fs-5" id="product-detail-title">Product details</h2>
                            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <img id="product-detail-image" class="img-fluid rounded mb-3" alt="" style="max-height:320px;width:100%;object-fit:contain;background:var(--warm-white)" hidden>
                            <p id="product-detail-category" class="text-muted mb-1"></p>
                            <p id="product-detail-slug" class="small text-muted mb-3"></p>
                            <div class="mb-3">
                                <h3 class="h6">Short description</h3>
                                <p id="product-detail-short-description" class="fw-bold mb-0"></p>
                            </div>
                            <div class="mb-3">
                                <h3 class="h6">Description</h3>
                                <p id="product-detail-description" class="mb-0" style="white-space:pre-wrap"></p>
                            </div>
                            <div id="product-detail-specifications-wrap">
                                <h3 class="h6 mt-3">Specifications</h3>
                                <p id="product-detail-specifications" style="white-space:pre-wrap"></p>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <span id="product-detail-featured" class="badge text-bg-warning"></span>
                                <span id="product-detail-status" class="badge"></span>
                                <span id="product-detail-order" class="badge text-bg-secondary"></span>
                            </div>
                        </div>
                        <?php if (!$canEditProducts && !$canDeleteProducts): ?>
                            <div class="modal-footer">
                                <?php if ($canViewMessages): ?>
                                    <a id="product-detail-inquire" class="btn-portal-gold btn" href="<?= htmlspecialchars($messagesUrl, ENT_QUOTES, 'UTF-8') ?>">
                                        Ask for Quotation / Inquire
                                    </a>
                                <?php else: ?>
                                    <button class="btn-portal-gold btn" type="button" disabled title="You do not have access to Messages">
                                        Ask for Quotation / Inquire
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <style>
                .product-admin-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; }
                .product-admin-card { padding: 0; overflow: hidden; display: flex; flex-direction: column; min-width: 0; }
                .product-admin-open { display: block; width: 100%; border: 0; padding: 0; background: transparent; color: inherit; text-align: left; cursor: pointer; }
                .product-admin-image { display: grid; place-items: center; aspect-ratio: 4 / 3; background: var(--warm-white); color: var(--muted); font-size: 2rem; overflow: hidden; }
                .product-admin-image img { width: 100%; height: 100%; object-fit: contain; padding: 12px; }
                .product-admin-card-body { display: flex; flex-direction: column; align-items: flex-start; padding: 16px 18px 10px; }
                .product-admin-card-title { color: var(--navy); font-size: 1rem; }
                .product-admin-card-description { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 3; overflow: hidden; color: var(--muted); font-size: .84rem; margin-top: 6px; }
                .product-admin-actions { display: flex; flex-wrap: wrap; gap: 8px; padding: 0 18px 18px; margin-top: auto; }
                .product-admin-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
                .product-admin-card, .product-admin-open { transition: box-shadow .2s, transform .2s; }
            </style>
        </div>

        <?php include __DIR__ . '/../include/footer.php'; ?>
    </div>
</div>

<script>
(() => {
    const search = document.getElementById('product-search');
    const category = document.getElementById('product-category-filter');
    const status = document.getElementById('product-status-filter');
    const productCategory = document.getElementById('product-category');
    const categoryToggle = document.getElementById('product-category-toggle');
    const categorySearch = document.getElementById('product-category-search');
    const categoryOptions = Array.from(document.querySelectorAll('#product-category-options [data-category-option]'));
    const categoryEmpty = document.getElementById('product-category-empty');
    const categoryFilterToggle = document.getElementById('product-category-filter-toggle');
    const categoryFilterSearch = document.getElementById('product-category-filter-search');
    const categoryFilterOptions = Array.from(document.querySelectorAll('#product-category-filter-options [data-category-option]'));
    const categoryFilterEmpty = document.getElementById('product-category-filter-empty');
    const rows = Array.from(document.querySelectorAll('#product-list [data-search]'));
    const empty = document.getElementById('product-empty-filtered');

    function setupCategoryDropdown(toggle, input, options, emptyState, onSelect) {
        const dropdown = bootstrap.Dropdown.getOrCreateInstance(toggle);
        const filterOptions = () => {
            const query = input.value.trim().toLowerCase();
            const hasPrefixMatch = query && options.some((option) => (
                option.dataset.categoryValue
                && option.textContent.trim().toLowerCase().startsWith(query)
            ));
            let matchingOptions = 0;
            options.forEach((option) => {
                const label = option.textContent.trim().toLowerCase();
                const isAllCategories = option.dataset.categoryValue === '';
                const matches = !query
                    || (isAllCategories
                        ? query.length > 1 && 'all categories'.startsWith(query)
                        : (hasPrefixMatch ? label.startsWith(query) : label.includes(query)));
                option.hidden = !matches;
                if (matches) matchingOptions += 1;
            });
            emptyState.hidden = matchingOptions > 0;
        };

        toggle.addEventListener('shown.bs.dropdown', () => {
            input.value = '';
            filterOptions();
            input.focus();
        });
        input.addEventListener('input', filterOptions);
        input.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') event.preventDefault();
        });
        options.forEach((option) => {
            option.addEventListener('click', () => {
                onSelect(option);
                input.value = '';
                filterOptions();
                dropdown.hide();
            });
        });
    }

    if (categoryToggle && categorySearch && productCategory) {
        setupCategoryDropdown(categoryToggle, categorySearch, categoryOptions, categoryEmpty, (option) => {
            productCategory.value = option.dataset.categoryValue;
            categoryToggle.textContent = option.textContent.trim();
            categoryToggle.classList.remove('is-invalid');
            document.getElementById('product-category-feedback').hidden = true;
        });

        const selectedProductCategory = categoryOptions.find((option) => option.dataset.categoryValue === productCategory.value);
        if (selectedProductCategory) categoryToggle.textContent = selectedProductCategory.textContent.trim();

        const productForm = productCategory.closest('form');
        productForm.addEventListener('submit', (event) => {
            if (productCategory.value) return;
            event.preventDefault();
            categoryToggle.classList.add('is-invalid');
            document.getElementById('product-category-feedback').hidden = false;
            bootstrap.Dropdown.getOrCreateInstance(categoryToggle).show();
            categorySearch.focus();
        });
    }

    if (categoryFilterToggle && categoryFilterSearch && category) {
        setupCategoryDropdown(categoryFilterToggle, categoryFilterSearch, categoryFilterOptions, categoryFilterEmpty, (option) => {
            category.value = option.dataset.categoryValue;
            categoryFilterToggle.textContent = option.textContent.trim();
            category.dispatchEvent(new Event('change', { bubbles: true }));
        });
    }

    const detailsModalElement = document.getElementById('product-details-modal');
    if (detailsModalElement) {
        const detailsModal = bootstrap.Modal.getOrCreateInstance(detailsModalElement);
        const detailImage = document.getElementById('product-detail-image');
        document.querySelectorAll('[data-product-detail]').forEach((button) => {
            button.addEventListener('click', () => {
                const product = button.dataset;
                document.getElementById('product-detail-title').textContent = product.productName;
                document.getElementById('product-detail-category').textContent = product.productCategory;
                document.getElementById('product-detail-slug').textContent = product.productSlug;

                const shortDescription = document.getElementById('product-detail-short-description');
                shortDescription.textContent = product.productShortDescription || 'No short description provided.';

                const description = document.getElementById('product-detail-description');
                description.textContent = product.productDescription || 'No description provided.';

                const specifications = document.getElementById('product-detail-specifications');
                specifications.textContent = product.productSpecifications || 'No specifications provided.';

                detailImage.hidden = !product.productImage;
                if (product.productImage) {
                    detailImage.src = product.productImage;
                    detailImage.alt = product.productName;
                } else {
                    detailImage.removeAttribute('src');
                    detailImage.alt = '';
                }

                const featured = document.getElementById('product-detail-featured');
                featured.textContent = product.productFeatured === '1' ? 'Featured' : 'Not featured';
                featured.classList.toggle('text-bg-warning', product.productFeatured === '1');
                featured.classList.toggle('text-bg-light', product.productFeatured !== '1');

                const status = document.getElementById('product-detail-status');
                status.textContent = product.productStatus === '1' ? 'Visible' : 'Inactive';
                status.classList.toggle('text-bg-success', product.productStatus === '1');
                status.classList.toggle('text-bg-secondary', product.productStatus !== '1');
                document.getElementById('product-detail-order').textContent = `Display order: ${product.productOrder}`;

                const inquireLink = document.getElementById('product-detail-inquire');
                if (inquireLink) {
                    const target = new URL(inquireLink.href);
                    target.searchParams.set('product', product.productName);
                    inquireLink.href = target.toString();
                }

                detailsModal.show();
            });
        });
    }

    function filterProducts() {
        const query = search.value.trim().toLowerCase();
        let visibleCount = 0;
        rows.forEach((row) => {
            const matches = row.dataset.search.includes(query)
                && (!category.value || row.dataset.category === category.value)
                && (!status.value || row.dataset.status === status.value);
            row.hidden = !matches;
            if (matches) visibleCount += 1;
        });
        if (empty) empty.hidden = visibleCount > 0;
    }

    search.addEventListener('input', filterProducts);
    category.addEventListener('change', filterProducts);
    status.addEventListener('change', filterProducts);
})();
</script>
<?php if (!$editingProduct && $canCreateProducts && $flash && $flash['type'] === 'error'): ?>
<script>
bootstrap.Modal.getOrCreateInstance(document.getElementById('add-product-modal')).show();
</script>
<?php endif; ?>

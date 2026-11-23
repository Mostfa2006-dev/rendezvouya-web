<?php
$e = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
/** @var ProductModel[] $products */
/** @var OrderModel[] $orders */
$categories = $categories ?? [];
$products = $products ?? [];
$selectedCategory = (int) ($selectedCategory ?? 0);
$cart = $cart ?? ['items' => [], 'total' => 0.0, 'count' => 0];
$orders = $orders ?? [];
$govs = $governorates ?? [];
$errors = $errors ?? [];
$flashSuccess = $flashSuccess ?? '';
?>
<div class="page-banner">
    <div>
        <span class="module-pill">Modules 4 &amp; 5 &bull; Produits / Catégories // Panier / Carte / Paiement</span>
        <h1>Parapharmacie &amp; Équipements Médicaux</h1>
        <p>Parcourez nos appareils certifiés par catégorie, ajoutez au panier et réglez par Carte Bancaire, e-Dinar ou à la livraison.</p>
    </div>
</div>

<?php if ($flashSuccess !== ''): ?>
    <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= $e($flashSuccess) ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $err): ?>
            <div><i class="fa-solid fa-circle-exclamation"></i> <?= $e($err) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="quick-filter-pills mb-24">
    <a href="index.php?action=store" class="quick-pill <?= $selectedCategory === 0 ? 'active' : '' ?>">Toutes les catégories</a>
    <?php foreach ($categories as $cat): ?>
        <a href="index.php?action=store&category=<?= (int) $cat['id'] ?>" class="quick-pill <?= $selectedCategory === (int) $cat['id'] ? 'active' : '' ?>">
            <?= $e($cat['name']) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="grid-2-uneven">
    <div class="products-grid">
        <?php foreach ($products as $prod): ?>
            <article class="card product-card">
                <div class="card-header">
                    <span class="spec-badge"><?= $e($prod->getCategoryName()) ?></span>
                    <?php if ($prod->isCnamReimbursable()): ?>
                        <span class="badge-cnam">Éligible CNAM</span>
                    <?php endif; ?>
                </div>
                <h3><?= $e($prod->getName()) ?></h3>
                <small class="muted">Réf : <?= $e($prod->getSku()) ?> &bull; Stock : <strong><?= $prod->getStock() ?></strong></small>
                <p><?= $e($prod->getDescription()) ?></p>
                <div class="product-buy-row">
                    <strong class="price-tnd"><?= number_format($prod->getPriceTnd(), 2) ?> TND</strong>
                    <?php if ($prod->getStock() > 0): ?>
                        <form method="POST" action="index.php?action=cart_add" class="inline-form">
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                            <input type="hidden" name="product_id" value="<?= $prod->getId() ?>">
                            <input type="number" name="qty" value="1" min="1" max="<?= $prod->getStock() ?>" class="qty-input" aria-label="Quantité">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-cart-plus"></i> Ajouter
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="status-pill status-cancelled">Rupture</span>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- PANIER + PAIEMENT CARTE / E-DINAR / LIVRAISON -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-basket-shopping"></i> Mon Panier (<?= (int) $cart['count'] ?>)</h2>
            <strong class="price-tnd"><?= number_format((float) $cart['total'], 2) ?> TND</strong>
        </div>

        <?php if (empty($cart['items'])): ?>
            <p class="muted">Votre panier est vide. Ajoutez un dispositif médical depuis le catalogue.</p>
        <?php else: ?>
            <ul class="cart-list">
                <?php foreach ($cart['items'] as $item): ?>
                    <li>
                        <div>
                            <strong><?= $e($item['name']) ?></strong>
                            <small class="muted">Quantité : <?= (int) $item['qty'] ?> &times; <?= number_format((float) $item['price_tnd'], 2) ?> TND</small>
                        </div>
                        <div class="cart-line-right">
                            <strong><?= number_format((float) $item['line_total'], 2) ?> TND</strong>
                            <form method="POST" action="index.php?action=cart_remove" class="inline-form">
                                <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                                <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>">
                                <button type="submit" class="btn-icon-del" title="Retirer">&times;</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>

            <hr class="divider">

            <h3><i class="fa-regular fa-credit-card"></i> Validation &amp; Paiement</h3>
            <form method="POST" action="index.php?action=checkout" class="form-stack" data-validate="true" id="checkout-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">

                <div class="form-group">
                    <label for="chk_name">Nom du destinataire *</label>
                    <input type="text" id="chk_name" name="customer_name" value="<?= $e($_SESSION['full_name'] ?? '') ?>" required data-validate-minlen="3">
                    <small class="field-error"></small>
                </div>

                <div class="form-group">
                    <label for="chk_phone">Téléphone Tunisie (8 chiffres) *</label>
                    <input type="text" id="chk_phone" name="customer_phone" placeholder="22345678" required data-validate-type="phone">
                    <small class="field-error"></small>
                </div>

                <div class="form-group">
                    <label for="chk_gov">Gouvernorat</label>
                    <select id="chk_gov" name="governorate">
                        <?php foreach ($govs as $gov): ?>
                            <option value="<?= $e($gov) ?>"><?= $e($gov) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="chk_addr">Adresse complète de livraison *</label>
                    <input type="text" id="chk_addr" name="delivery_address" placeholder="Rue, Immeuble, Ville..." required data-validate-minlen="8">
                    <small class="field-error"></small>
                </div>

                <div class="form-group">
                    <label for="chk_method">Mode de paiement *</label>
                    <select id="chk_method" name="payment_method">
                        <option value="card">Carte Bancaire (CIB / Visa / Mastercard)</option>
                        <option value="edinar">Carte e-Dinar Poste Tunisienne</option>
                        <option value="cash_on_delivery">Paiement en espèces à la livraison</option>
                    </select>
                </div>

                <div id="card-fields-block" class="card-payment-box">
                    <div class="form-group">
                        <label for="chk_holder">Titulaire de la carte *</label>
                        <input type="text" id="chk_holder" name="card_holder" placeholder="YOUSSEF BEN ALI">
                        <small class="field-error"></small>
                    </div>
                    <div class="form-group">
                        <label for="chk_number">Numéro de carte (12-19 chiffres) *</label>
                        <input type="text" id="chk_number" name="card_number" placeholder="4242 4242 4242 4242">
                        <small class="field-error"></small>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="chk_exp">Expiration (MM/AA) *</label>
                            <input type="text" id="chk_exp" name="card_expiry" placeholder="08/28">
                            <small class="field-error"></small>
                        </div>
                        <div class="form-group">
                            <label for="chk_cvv">CVV *</label>
                            <input type="password" id="chk_cvv" name="card_cvv" maxlength="4" placeholder="123">
                            <small class="field-error"></small>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fa-solid fa-lock"></i> Payer &amp; Confirmer (<?= number_format((float) $cart['total'], 2) ?> TND)
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="card mt-24">
    <div class="card-header">
        <h2><i class="fa-solid fa-receipt"></i> Mes Commandes Récentes</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Articles</th>
                    <th>Livraison</th>
                    <th>Paiement</th>
                    <th>Total</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="6" class="muted">Aucune commande enregistrée.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= $order->getId() ?></td>
                            <td><?= $e($order->getItemsSummary()) ?></td>
                            <td><?= $e($order->getGovernorate()) ?> &mdash; <small><?= $e($order->getDeliveryAddress()) ?></small></td>
                            <td>
                                <?= strtoupper($e($order->getPaymentMethod())) ?>
                                <?php if ($order->getCardLast4() !== ''): ?>
                                    <small class="muted">(**** <?= $e($order->getCardLast4()) ?>)</small>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= number_format($order->getTotalTnd(), 2) ?> TND</strong></td>
                            <td><span class="status-pill status-<?= $e($order->getStatus()) ?>"><?= $e($order->getStatus()) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

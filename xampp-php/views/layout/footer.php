<?php
$footerPhones = is_array($siteBusiness['phones'] ?? null) ? $siteBusiness['phones'] : [];
$footerSocials = ['Facebook' => $siteSocial['facebook'] ?? '#', 'Instagram' => $siteSocial['instagram'] ?? '#', 'X' => $siteSocial['twitter'] ?? '#'];
?>
</main>
<footer class="site-footer">
    <div class="container footer-main">
        <div class="footer-brand-column">
            <a class="brand brand-inverse" href="<?= e(url()) ?>">
                <img class="brand-logo" src="<?= e(asset('assets/images/ngurdam-logo.png')) ?>" alt="Ngurdam Honey logo" width="58" height="58">
                <span class="brand-copy"><strong><?= e($siteBusiness['productName'] ?? 'NGURDAM HONEY') ?></strong><small><?= e($siteBusiness['legalName'] ?? 'AB SARDAUNA NGURDAM VENTURES') ?></small></span>
            </a>
            <p class="footer-note"><?= e($siteFooter['note'] ?? '') ?></p>
            <p class="footer-registration">NAFDAC Reg. No. <strong><?= e($siteBusiness['nafdacNumber'] ?? 'A8-121062L') ?></strong></p>
            <div class="social-links" aria-label="Social media">
                <?php foreach ($footerSocials as $label => $href): ?>
                    <?php if (is_string($href) && $href !== '' && $href !== '#'): ?>
                        <a href="<?= e(safe_external_url($href)) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($label) ?>"><?= e($label) ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="footer-column">
            <h2>Explore</h2>
            <a href="<?= e(url('products')) ?>">All honey</a>
            <a href="<?= e(url('about')) ?>">Our story</a>
            <a href="<?= e(url('blog')) ?>">Journal</a>
            <a href="<?= e(url('contact')) ?>">Contact</a>
        </div>
        <div class="footer-column">
            <h2>Help</h2>
            <a href="<?= e(url('faq')) ?>">Frequently asked questions</a>
            <a href="<?= e(url('shipping')) ?>">Shipping &amp; delivery</a>
            <a href="<?= e(url('returns')) ?>">Returns &amp; refunds</a>
            <a href="<?= e(url('privacy')) ?>">Privacy policy</a>
            <a href="<?= e(url('terms')) ?>">Terms &amp; conditions</a>
        </div>
        <div class="footer-column footer-contact">
            <h2>Visit &amp; contact</h2>
            <p><span>Honey origin</span><?= e($siteBusiness['origin'] ?? 'Gembu, Taraba State, Nigeria') ?></p>
            <p><span>Packaging &amp; office</span><?= e($siteBusiness['addressLine1'] ?? '') ?>, <?= e($siteBusiness['addressLine2'] ?? '') ?>, <?= e($siteBusiness['addressLine3'] ?? '') ?></p>
            <?php foreach ($footerPhones as $phone): ?>
                <a href="<?= e(storefront_phone_href((string) $phone)) ?>"><?= e((string) $phone) ?></a>
            <?php endforeach; ?>
            <a class="footer-whatsapp" href="<?= e(storefront_whatsapp_url('Hello Ngurdam Honey, I have an enquiry.')) ?>" target="_blank" rel="noopener noreferrer">Chat with us on WhatsApp <span aria-hidden="true">↗</span></a>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>© <?= e(date('Y')) ?> <?= e($siteBusiness['legalName'] ?? 'AB SARDAUNA NGURDAM VENTURES') ?>. All rights reserved.</p>
        <p>Harvested in Gembu · Carefully packaged in Sokoto</p>
    </div>
</footer>
</body>
</html>
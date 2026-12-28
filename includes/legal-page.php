<?php
/**
 * Shared shell for /privacy-policy/ and /terms/.
 * Expects $legal: title, intro, updated (Y-m-d), canonical, description, body (trusted HTML).
 */

declare(strict_types=1);

$isGlobal = true;
$country  = get_country((string) cfg('app.default_country', 'in'));
if (!$country) {
    http_response_code(404);
    exit('Country not configured.');
}

$seo = [
    'title'       => $legal['title'] . ' | Corediva Tech Solutions',
    'description' => $legal['description'],
    'canonical'   => $legal['canonical'],
];

include __DIR__ . '/header.php';
?>

    <section class="hero-service-wrap hero-section-wrap">
        <div class="hero-section-content-wrap">
            <div class="custom-container">
                <div class="hero-section-content text-center">
                    <h1 class="section-title"><?= esc($legal['title']) ?></h1>
                    <p><?= esc($legal['intro']) ?></p>
                    <p>Last updated <?= esc(date('j F Y', strtotime($legal['updated']))) ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="cd-article">
        <div class="custom-container cd-svc-richtext-inner cd-svc-prose">
            <?= $legal['body'] ?>
        </div>
    </section>

<?php
render_schema_breadcrumbs(['Home' => '', $legal['title'] => $legal['canonical']]);
include __DIR__ . '/footer.php';

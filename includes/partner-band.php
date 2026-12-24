<?php
/**
 * Logo strip under the hero: named clients and alliances first, then the
 * platforms builds run on. Used by the global page and every country home.
 *
 * Two labelled rows rather than one mixed strip: a technology vendor whose
 * platform we build on is not a "trusted partner", and saying so would be
 * a claim we can't back.
 */

declare(strict_types=1);

$bandClients = get_partners('client');
$bandNames   = array_column($bandClients, 'name');
foreach (get_partners('alliance') as $row) {
    // Several clients are alliances too; list each organisation once.
    if ($row['logo'] && !in_array($row['name'], $bandNames, true)) {
        $bandClients[] = $row;
    }
}
$bandRows = [
    ['Trusted by', $bandClients, false],
    ['Payments, cloud and technology platforms we build on', array_merge(get_partners('homepage'), get_partners('technology')), true],
];
?>
    <section class="cd-partner-band" id="partners">
        <div class="cd-container">
<?php foreach ($bandRows as [$bandLabel, $bandItems, $bandShowName]): ?>
            <p class="cd-partner-lead"><?= esc($bandLabel) ?></p>
            <div class="cd-marquee<?= $bandShowName ? ' cd-marquee-slow' : '' ?>">
                <ul class="cd-marquee-track">
<?php for ($pass = 0; $pass < 2; $pass++): ?>
<?php foreach ($bandItems as $partner): ?>
                    <li class="cd-partner simple-shadow"<?= $pass ? ' aria-hidden="true"' : '' ?>>
<?php $bandTag = $partner['url'] ? 'a' : 'div'; ?>
                        <<?= $bandTag ?> class="cd-partner-link"<?php if ($partner['url']): ?> href="<?= esc($partner['url']) ?>" target="_blank" rel="noopener"<?= $pass ? ' tabindex="-1"' : '' ?><?php endif; ?>>
<?php if ($partner['logo']): ?>
                            <img class="<?= $bandShowName ? 'cd-partner-mark' : 'cd-client-logo' ?>" src="<?= esc(asset($partner['logo'])) ?>"
                                 alt="<?= $bandShowName ? '' : esc($partner['name']) ?>" <?= $bandShowName ? 'width="36" height="36"' : 'width="150" height="48"' ?>>
<?php endif; ?>
<?php if ($bandShowName || !$partner['logo']): ?>
                            <span class="cd-partner-name"><?= esc($partner['name']) ?></span>
<?php endif; ?>
                        </<?= $bandTag ?>>
                    </li>
<?php endforeach; ?>
<?php endfor; ?>
                </ul>
            </div>
<?php endforeach; ?>
        </div>
    </section>

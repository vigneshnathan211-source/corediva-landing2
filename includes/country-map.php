<?php
/**
 * Country-presence data visualization + keyless Google Maps embed.
 *
 * Reused across every /contact/ page rather than duplicated seven times --
 * same reasoning as lead-form.php. Plots all seven markets as pins on the
 * theme's existing dotted world map (assets/imgs/map.svg) via
 * map_projection(), draws one connecting line from the India HQ to
 * whichever market is selected, and swaps a keyless Google Maps iframe
 * (`output=embed`, no API key/billing needed) to that market's coordinates.
 *
 * Expects in scope:
 *   $country  array   row from `countries` -- the page's own market,
 *                      selected by default.
 */

declare(strict_types=1);

$mapCountries = array_values(array_filter(
    get_countries(),
    static fn (array $c): bool => $c['lat'] !== null && $c['lng'] !== null
));

$mapHq = null;
foreach ($mapCountries as $c) {
    if ((int) $c['id'] === 6) { // India -- the physical HQ this map radiates from.
        $mapHq = $c;
        break;
    }
}

/** 'Headquarters' / 'Regional office' / 'Primary market' / 'Served remotely',
 *  same physical-presence rule render_schema_localbusiness() already
 *  enforces -- never claim an office that doesn't exist. */
$mapRole = static function (array $c): string {
    $offices = get_offices((int) $c['id']);
    foreach ($offices as $office) {
        if ($office['is_hq']) {
            return 'Headquarters';
        }
    }
    if ($offices) {
        return 'Regional office';
    }
    return $c['is_primary'] ? 'Primary market' : 'Served remotely';
};

$flagIso = static fn (string $code): string => $code === 'uk' ? 'gb' : $code;
?>
<section class="cd-presence-map-area" id="presence-map">
    <div class="custom-container">
        <div class="section-header text-center">
            <div class="section-subtitle">Where We Operate</div>
            <h2 class="section-title">Seven markets, one accountable team</h2>
            <p>Headquartered in India, engineered for every timezone we serve. Select a market to see it on the map.</p>
        </div>

        <div class="cd-presence-map">
            <div class="cd-presence-map-visual" style="aspect-ratio: 663 / 345;">
                <img src="<?= esc(asset('imgs/map.svg')) ?>" alt="" aria-hidden="true" class="cd-presence-map-base">

                <svg class="cd-presence-lines" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                    <line id="cd-presence-line" x1="0" y1="0" x2="0" y2="0"></line>
                </svg>

<?php foreach ($mapCountries as $c): ?>
<?php
    $pos      = map_projection((float) $c['lat'], (float) $c['lng']);
    $isActive = $c['code'] === $country['code'];
    $isHq     = $mapHq && (int) $c['id'] === (int) $mapHq['id'];
?>
                <button type="button" class="cd-presence-pin<?= $isActive ? ' is-active' : '' ?><?= $isHq ? ' cd-presence-pin-hq' : '' ?>"
                        style="left: <?= round($pos['x'], 3) ?>%; top: <?= round($pos['y'], 3) ?>%;"
                        data-map-code="<?= esc($c['code']) ?>"
                        data-map-lat="<?= esc((string) $c['lat']) ?>"
                        data-map-lng="<?= esc((string) $c['lng']) ?>"
                        data-map-x="<?= round($pos['x'], 3) ?>"
                        data-map-y="<?= round($pos['y'], 3) ?>"
                        aria-pressed="<?= $isActive ? 'true' : 'false' ?>">
                    <span class="cd-presence-pin-ring" aria-hidden="true"></span>
                    <span class="cd-presence-pin-dot" aria-hidden="true"></span>
                    <span class="cd-presence-pin-label"><?= esc($c['name']) ?></span>
                </button>
<?php endforeach; ?>
            </div>

            <div class="cd-presence-map-panel">
                <ul class="cd-presence-list" role="list">
<?php foreach ($mapCountries as $c): ?>
<?php $isActive = $c['code'] === $country['code']; ?>
                    <li>
                        <button type="button" class="cd-presence-item<?= $isActive ? ' is-active' : '' ?>"
                                data-map-code="<?= esc($c['code']) ?>"
                                data-map-lat="<?= esc((string) $c['lat']) ?>"
                                data-map-lng="<?= esc((string) $c['lng']) ?>"
                                aria-pressed="<?= $isActive ? 'true' : 'false' ?>">
                            <span class="fi fi-<?= esc($flagIso($c['code'])) ?> cd-presence-flag" aria-hidden="true"></span>
                            <span class="cd-presence-item-body">
                                <span class="cd-presence-item-name"><?= esc($c['name']) ?></span>
                                <span class="cd-presence-item-role"><?= esc($mapRole($c)) ?></span>
                            </span>
                            <i class="las la-angle-right cd-presence-item-arrow" aria-hidden="true"></i>
                        </button>
                    </li>
<?php endforeach; ?>
                </ul>

                <div class="cd-map-embed">
                    <iframe class="cd-map-embed-frame" id="cd-presence-iframe"
                            src="https://www.google.com/maps?q=<?= esc((string) $country['lat']) ?>,<?= esc((string) $country['lng']) ?>&z=11&output=embed"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            title="Map of Corediva Tech Solutions' presence in <?= esc($country['name']) ?>"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

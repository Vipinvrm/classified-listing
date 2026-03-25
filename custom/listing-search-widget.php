<?php
/**
 * Home search widget — BuyOrLease
 * Fields: Intent tabs → Location → Property Type → BHK → Budget → Search
 *
 * @var array $data
 * @since 2.0
 */

namespace radiustheme\HomListi;

use Rtcl\Helpers\Functions;

$listing_opt = Functions::get_option( 'rtcl_general_settings' );
extract( $data ); // provides $can_search_by_*, $min_price, $max_price, etc.

// ── Current filter values (used to re-populate the form on results pages) ─────
$cur_ad_type  = isset( $_GET['filters']['ad_type'] ) ? sanitize_text_field( wp_unslash( $_GET['filters']['ad_type'] ) ) : '';
$cur_location = get_query_var( 'rtcl_location', '' );
$cur_category = get_query_var( 'rtcl_category', '' );

// ── Location terms: build a flat list with parent city for JS autocomplete ────
$_loc_terms = get_terms( [
    'taxonomy'   => 'rtcl_location',
    'hide_empty' => false,
    'orderby'    => 'name',
    'order'      => 'ASC',
] );

// Build a term-ID → { name, slug } map for all terms first (one pass, no extra queries).
$_loc_id_to_name = [];
$_loc_id_to_slug = [];
if ( ! is_wp_error( $_loc_terms ) ) {
    foreach ( $_loc_terms as $t ) {
        $_loc_id_to_name[ $t->term_id ] = $t->name;
        $_loc_id_to_slug[ $t->term_id ] = $t->slug;
    }
}

$_loc_data = [];
if ( ! is_wp_error( $_loc_terms ) ) {
    foreach ( $_loc_terms as $t ) {
        if ( $t->parent === 0 ) continue; // skip top-level city terms

        // Walk up the ancestry to find the root city name and slug.
        $city      = '';
        $city_slug = '';
        $pid       = $t->parent;
        while ( $pid && isset( $_loc_id_to_name[ $pid ] ) ) {
            $city      = $_loc_id_to_name[ $pid ];
            $city_slug = $_loc_id_to_slug[ $pid ];
            // Check if this ancestor itself has a parent to keep climbing.
            $anc  = get_term( $pid, 'rtcl_location' );
            $pid  = ( $anc && ! is_wp_error( $anc ) && $anc->parent ) ? $anc->parent : 0;
        }

        $_loc_data[] = [
            'name'      => $t->name,
            'slug'      => $t->slug,
            'city'      => $city,       // e.g. "Gurugram"
            'city_slug' => $city_slug,  // e.g. "gurugram"
        ];
    }
}
$_loc_json = wp_json_encode( $_loc_data );

// Resolve current location display name from slug for input pre-fill.
$cur_location_name = '';
if ( $cur_location ) {
    $cur_loc_term = get_term_by( 'slug', $cur_location, 'rtcl_location' );
    if ( $cur_loc_term ) {
        // Show "Locality, City" in the text input when pre-filling.
        $cur_loc_parent = $cur_loc_term->parent ? get_term( $cur_loc_term->parent, 'rtcl_location' ) : null;
        $cur_location_name = $cur_loc_term->name . ( $cur_loc_parent && ! is_wp_error( $cur_loc_parent ) ? ', ' . $cur_loc_parent->name : '' );
    }
}
// Listing types from RTCL settings (Buy / Sell / Rent).
$listing_types = Functions::get_listing_types();
$listing_types = empty( $listing_types ) ? [] : $listing_types;

// ── Category tree for Property Type panel ─────────────────────────────────────
// Build parents → children structure in two passes (no DB extra queries).
$_cat_terms = get_terms( [
    'taxonomy'   => rtcl()->category,
    'hide_empty' => false,
    'orderby'    => 'term_order',
    'order'      => 'ASC',
] );

$_cat_parents  = [];   // term_id → [ name, slug, children[] ]
$_cat_orphans  = [];   // child terms whose parent wasn't found (safety net)

if ( ! is_wp_error( $_cat_terms ) ) {
    // Pass 1: index top-level parents.
    foreach ( $_cat_terms as $t ) {
        if ( $t->parent === 0 ) {
            $_cat_parents[ $t->term_id ] = [
                'name'     => $t->name,
                'slug'     => $t->slug,
                'children' => [],
            ];
        }
    }
    // Pass 2: attach children.
    foreach ( $_cat_terms as $t ) {
        if ( $t->parent === 0 ) continue;
        if ( isset( $_cat_parents[ $t->parent ] ) ) {
            $_cat_parents[ $t->parent ]['children'][] = [
                'name' => $t->name,
                'slug' => $t->slug,
            ];
        } else {
            // Orphan child (parent not top-level) — surface it as its own group.
            $_cat_orphans[] = [ 'name' => $t->name, 'slug' => $t->slug, 'children' => [] ];
        }
    }
}
$_cat_tree = array_values( array_merge( $_cat_parents, $_cat_orphans ) );
$_cat_json = wp_json_encode( $_cat_tree );

// Resolve display name of currently selected category for button label.
$cur_category_name = '';
if ( $cur_category ) {
    $cur_cat_term = get_term_by( 'slug', $cur_category, rtcl()->category );
    if ( $cur_cat_term ) {
        $cur_category_name = $cur_cat_term->name;
    }
}
?>

<style>
/* ── BuyOrLease Home Search ─────────────────────────────────────── */
.bol-search-wrap *,
.bol-search-wrap *::before,
.bol-search-wrap *::after { box-sizing: border-box; }

.bol-search-wrap {
    width: 100%;
    max-width: 980px;
    margin: 0 auto;
    font-family: inherit;
    position: relative;
    z-index: 100;
}

/* ── Intent tab row ─────────────────────────────────────────────── */
.bol-tabs-row {
    display: flex;
    align-items: flex-end;
    gap: 2px;
    margin-left: 0;
    flex-wrap: nowrap;
}

.bol-tab-label {
    display: inline-flex;
    align-items: center;
    padding: 7px 20px 8px;
    font-size: 13px;
    font-weight: 500;
    color: #fff;
    background: #265380;
    cursor: pointer;
    border-radius: 6px 6px 0 0;
    border-bottom: 3px solid transparent;
    transition: background 0.2s, color 0.2s;
    line-height: 1.4;
    white-space: nowrap;
    user-select: none;
}
.bol-tab-label input[type="radio"] { display: none; }
.bol-tab-label:hover { background: #1e4268; }
.bol-tab-label.is-active {
    background: #fff;
    color: #111;
    border-bottom-color: #fff;
}

.bol-tab-link {
    display: inline-flex;
    align-items: center;
    padding: 7px 18px 8px;
    font-size: 13px;
    font-weight: 500;
    color: #fff;
    background: #265380;
    text-decoration: none;
    border-radius: 6px 6px 0 0;
    white-space: nowrap;
    transition: background 0.2s;
    line-height: 1.4;
}
.bol-tab-link:hover { background: #1e4268; color: #fff; }

/* ── Search box ─────────────────────────────────────────────────── */
.bol-search-box {
    display: flex;
    align-items: flex-end;
    gap: 10px;
    flex-wrap: wrap;
    background: #fff;
    border-radius: 0 8px 8px 8px;
    padding: 14px 16px 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,.12);
    position: relative;
}

/* ── Individual fields ──────────────────────────────────────────── */
.bol-field {
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1 1 160px;
    min-width: 0;
}
.bol-field--category  { flex: 2 1 180px; }
.bol-field--location  { flex: 3 1 240px; }
.bol-field--submit    { flex: 0 0 auto; align-self: flex-end; }

.bol-field__label {
    font-size: 11px;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: .6px;
    line-height: 1;
}

/* Select2 overrides scoped to our widget */
.bol-search-box .select2-container {
    width: 100% !important;
}
.bol-search-box .select2-container--classic .select2-selection--single,
.bol-search-box .select2-container--default .select2-selection--single {
    height: 38px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    padding: 0 8px;
    background: #f9fafb;
    font-size: 13px;
}
.bol-search-box .select2-container--classic .select2-selection--single .select2-selection__rendered,
.bol-search-box .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
    color: #111;
    padding-left: 4px;
}
.bol-search-box .select2-container--classic .select2-selection--single .select2-selection__arrow,
.bol-search-box .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px;
}

/* ── Submit button ──────────────────────────────────────────────── */
.bol-submit-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 42px;
    padding: 0 22px;
    background: #265380;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s;
    white-space: nowrap;
}
.bol-submit-btn:hover { background: #1e4268; }

/* ── Location autocomplete ──────────────────────────────────────── */
.bol-loc-wrap { position: relative; }

.bol-loc-input {
    width: 100%;
    height: 38px;
    padding: 0 34px 0 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    background: #f9fafb;
    font-size: 13px;
    color: #111;
    outline: none;
    transition: border-color .15s;
}
.bol-loc-input:focus { border-color: #265380; background: #fff; }
.bol-loc-input::placeholder { color: #9ca3af; }

/* clear button rendered by JS */
.bol-loc-clear {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    padding: 2px 4px;
    cursor: pointer;
    color: #9ca3af;
    font-size: 14px;
    line-height: 1;
    display: none;
}
.bol-loc-clear:hover { color: #374151; }

.bol-loc-list {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    box-shadow: 0 8px 24px rgba(0,0,0,.12);
    max-height: 220px;
    overflow-y: auto;
    z-index: 9999;
    margin: 0;
    padding: 4px 0;
    list-style: none;
}
.bol-loc-list[hidden] { display: none; }

.bol-loc-list li {
    padding: 9px 14px;
    font-size: 13px;
    color: #111;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}
.bol-loc-list li::before {
    content: '\f3c5'; /* fa-map-marker-alt */
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    font-size: 11px;
    color: #265380;
    flex-shrink: 0;
}
.bol-loc-list li:hover,
.bol-loc-list li[aria-selected="true"] {
    background: #f0f4f8;
    color: #265380;
}
.bol-loc-list li mark {
    background: none;
    color: #265380;
    font-weight: 700;
}
.bol-loc-name { flex: 1 1 auto; min-width: 0; }
.bol-loc-city {
    flex-shrink: 0;
    font-size: 11px;
    color: #9ca3af;
    white-space: nowrap;
    margin-left: auto;
    padding-left: 8px;
}
.bol-loc-list .bol-loc-empty {
    color: #9ca3af;
    cursor: default;
    font-style: italic;
}
.bol-loc-list .bol-loc-empty:hover { background: none; }
.bol-loc-list .bol-loc-empty::before { display: none; }

/* ── Property Type panel ────────────────────────────────────────── */
.bol-cat-wrap { position: relative; }

.bol-cat-trigger {
    width: 100%;
    height: 38px;
    padding: 0 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    background: #f9fafb;
    font-size: 13px;
    color: #111;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    text-align: left;
    transition: border-color .15s, background .15s;
}
.bol-cat-trigger:hover,
.bol-cat-trigger[aria-expanded="true"] {
    border-color: #265380;
    background: #fff;
}
.bol-cat-arrow {
    color: #9ca3af;
    flex-shrink: 0;
    transition: transform .2s;
}
.bol-cat-trigger[aria-expanded="true"] .bol-cat-arrow { transform: rotate(180deg); }

.bol-cat-panel {
    position: absolute;
    /* top/left/right are set dynamically by JS to span full search-box width */
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0,0,0,.13);
    padding: 14px 16px;
    z-index: 9999;
}
.bol-cat-panel[hidden] { display: none; }

.bol-cat-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.bol-cat-pill {
    padding: 5px 14px;
    font-size: 12px;
    font-weight: 500;
    color: #374151;
    background: #f3f4f6;
    border: 1px solid #d1d5db;
    border-radius: 20px;
    cursor: pointer;
    transition: background .15s, color .15s, border-color .15s;
    white-space: nowrap;
    line-height: 1.5;
}
.bol-cat-pill:hover    { background: #e5e7eb; border-color: #9ca3af; }
.bol-cat-pill.is-active { background: #265380; color: #fff; border-color: #265380; }

.bol-cat-clear {
    display: block;
    width: 100%;
    padding: 7px 0 4px;
    background: none;
    border: none;
    border-top: 1px solid #f3f4f6;
    font-size: 12px;
    color: #9ca3af;
    cursor: pointer;
    text-align: center;
    margin-top: 4px;
}
.bol-cat-clear:hover { color: #374151; }

/* ── Mobile ─────────────────────────────────────────────────────── */
@media (max-width: 768px) {
    .bol-tabs-row { gap: 0; }
    .bol-tab-label,
    .bol-tab-link  { font-size: 12px; padding: 6px 12px 7px; border-radius: 4px 4px 0 0; }

    .bol-search-box {
        border-radius: 0 0 8px 8px;
        gap: 12px;
        padding: 12px;
    }
    .bol-field,
    .bol-field--location,
    .bol-field--category { flex: 1 1 100%; }
    .bol-field--submit { width: 100%; }
    .bol-submit-btn { width: 100%; justify-content: center; }
}
</style>

<div class="bol-search-wrap">
    <form
        action="<?php echo esc_url( Functions::get_filter_form_url() ); ?>"
        id="bolSearchForm"
        class="bol-search-form rtcl-widget-search-form is-preloader"
        method="get"
    >
        <?php if ( ! get_option( 'permalink_structure' ) ): ?>
            <input type="hidden" name="post_type" value="rtcl_listing">
        <?php endif; ?>

        <!-- ── Intent tabs: Buy / Sell / Rent ──────────────────────────── -->
        <div class="bol-tabs-row" role="tablist">
            <?php foreach ( $listing_types as $key => $label ): ?>
                <label
                    class="bol-tab-label<?php echo $cur_ad_type === $key ? ' is-active' : ''; ?>"
                    role="tab"
                    aria-selected="<?php echo $cur_ad_type === $key ? 'true' : 'false'; ?>"
                >
                    <input
                        type="radio"
                        name="filters[ad_type]"
                        value="<?php echo esc_attr( $key ); ?>"
                        <?php checked( $cur_ad_type, $key ); ?>
                    >
                    <?php echo esc_html( $label ); ?>
                </label>
            <?php endforeach; ?>
            <a class="bol-tab-link" href="https://buyorlease.in/home-loans/">Home Loans</a>
            <a class="bol-tab-link" href="https://buyorlease.in/nri-services/">NRI Services</a>
        </div><!-- /.bol-tabs-row -->

        <!-- ── Main search box ─────────────────────────────────────────── -->
        <div class="bol-search-box">

            <!-- 1. Property Type — single trigger → floating grouped-pill panel -->
            <?php if ( $can_search_by_category ): ?>
            <div class="bol-field bol-field--category">
                <span class="bol-field__label">Property Type</span>
                <div class="bol-cat-wrap">
                    <button
                        type="button"
                        id="bolCatTrigger"
                        class="bol-cat-trigger"
                        aria-haspopup="true"
                        aria-expanded="false"
                        aria-controls="bolCatPanel"
                    >
                        <span id="bolCatLabel"><?php echo $cur_category_name ? esc_html( $cur_category_name ) : 'All Properties'; ?></span>
                        <svg class="bol-cat-arrow" width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true">
                            <path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <input type="hidden" id="bolCatHidden" name="rtcl_category" value="<?php echo esc_attr( $cur_category ); ?>">
                    <div id="bolCatPanel" class="bol-cat-panel" role="dialog" aria-label="Select property type" hidden></div>
                </div>
            </div>
            <?php endif; ?>

            <!-- 2. Location autocomplete -->
            <div class="bol-field bol-field--location">
                <span class="bol-field__label">Location / Area</span>
                <div class="bol-loc-wrap">
                    <input
                        type="text"
                        id="bolLocInput"
                        class="bol-loc-input"
                        placeholder="Search locality, sector…"
                        value="<?php echo esc_attr( $cur_location_name ); ?>"
                        autocomplete="off"
                        aria-label="Search location"
                        aria-autocomplete="list"
                        aria-controls="bolLocList"
                    >
                    <input
                        type="hidden"
                        id="bolLocHidden"
                        name="rtcl_location"
                        value="<?php echo esc_attr( $cur_location ); ?>"
                    >
                    <ul id="bolLocList" class="bol-loc-list" role="listbox" hidden></ul>
                </div>
            </div>

            <!-- 3. Submit -->
            <div class="bol-field bol-field--submit">
                <button type="submit" class="bol-submit-btn">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <span>Search</span>
                </button>
            </div>

        </div><!-- /.bol-search-box -->
    </form>
</div><!-- /.bol-search-wrap -->

<script>
(function () {
    'use strict';

    // Data injected from PHP.
    var BOL_LOCATIONS   = <?php echo $_loc_json; ?>;
    var BOL_CATEGORIES  = <?php echo $_cat_json; ?>;

    document.addEventListener('DOMContentLoaded', function () {
        syncTabs();
        initLocAutocomplete();
        initCategoryPanel();
        initSeoRedirect();
    });

    // ── Intent tabs ───────────────────────────────────────────────────────
    function syncTabs() {
        var labels = document.querySelectorAll('.bol-tabs-row .bol-tab-label');
        labels.forEach(function (label) {
            var radio = label.querySelector('input[type="radio"]');
            if ( ! radio ) return;
            label.classList.toggle('is-active', radio.checked);
            radio.addEventListener('change', function () {
                labels.forEach(function (l) {
                    var r = l.querySelector('input[type="radio"]');
                    l.classList.toggle('is-active', r && r.checked);
                });
            });
        });
        // Default to first tab (Buy) if none pre-selected.
        var radios = document.querySelectorAll('.bol-tabs-row input[type="radio"]');
        if ( ! Array.from(radios).some(function (r) { return r.checked; }) && radios.length ) {
            radios[0].checked = true;
            radios[0].dispatchEvent(new Event('change'));
        }
    }

    // ── Location autocomplete ─────────────────────────────────────────────
    function initLocAutocomplete() {
        var input   = document.getElementById('bolLocInput');
        var hidden  = document.getElementById('bolLocHidden');
        var list    = document.getElementById('bolLocList');
        if ( ! input || ! hidden || ! list ) return;

        // Add a clear (×) button inside the input wrapper.
        var clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.className = 'bol-loc-clear';
        clearBtn.innerHTML = '&times;';
        clearBtn.setAttribute('aria-label', 'Clear location');
        input.parentNode.appendChild(clearBtn);

        var activeIdx = -1;

        function showClear() {
            clearBtn.style.display = input.value ? 'block' : 'none';
        }

        function closeList() {
            list.hidden = true;
            list.innerHTML = '';
            activeIdx = -1;
        }

        function highlight(text, query) {
            var idx = text.toLowerCase().indexOf(query.toLowerCase());
            if ( idx === -1 ) return document.createTextNode(text);
            var frag = document.createDocumentFragment();
            frag.appendChild(document.createTextNode(text.slice(0, idx)));
            var mark = document.createElement('mark');
            mark.textContent = text.slice(idx, idx + query.length);
            frag.appendChild(mark);
            frag.appendChild(document.createTextNode(text.slice(idx + query.length)));
            return frag;
        }

        function selectLocation(name, city, slug, citySlug) {
            // Show "Locality, City" in the visible text input.
            input.value  = name + ( city ? ', ' + city : '' );
            hidden.value = slug;
            hidden.setAttribute('data-city-slug', citySlug || '');
            showClear();
            closeList();
        }

        function renderList(matches, query) {
            list.innerHTML = '';
            activeIdx = -1;

            if ( ! matches.length ) {
                var empty = document.createElement('li');
                empty.className = 'bol-loc-empty';
                empty.textContent = 'No matching localities found';
                list.appendChild(empty);
                list.hidden = false;
                return;
            }

            matches.forEach(function (item) {
                var li = document.createElement('li');
                li.setAttribute('role', 'option');
                li.setAttribute('data-slug', item.slug);
                li.setAttribute('data-name', item.name);
                li.setAttribute('data-city', item.city || '');
                li.setAttribute('data-city-slug', item.city_slug || '');

                // Main locality name with highlight.
                var nameSpan = document.createElement('span');
                nameSpan.className = 'bol-loc-name';
                nameSpan.appendChild(highlight(item.name, query));

                // City label (greyed, smaller).
                var citySpan = document.createElement('span');
                citySpan.className = 'bol-loc-city';
                citySpan.textContent = item.city || '';

                li.appendChild(nameSpan);
                if ( item.city ) li.appendChild(citySpan);

                li.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    selectLocation(item.name, item.city, item.slug, item.city_slug);
                });
                list.appendChild(li);
            });
            list.hidden = false;
        }

        function setActive(idx) {
            var items = list.querySelectorAll('li:not(.bol-loc-empty)');
            items.forEach(function (li) { li.removeAttribute('aria-selected'); });
            if ( idx >= 0 && idx < items.length ) {
                items[idx].setAttribute('aria-selected', 'true');
                items[idx].scrollIntoView({ block: 'nearest' });
            }
            activeIdx = idx;
        }

        input.addEventListener('input', function () {
            var q = this.value.trim();
            showClear();
            // Clear the hidden slug when user edits the text manually.
            hidden.value = '';

            if ( q.length < 1 ) { closeList(); return; }

            var ql = q.toLowerCase();
            var matches = BOL_LOCATIONS.filter(function (item) {
                // Match against locality name OR parent city name.
                return item.name.toLowerCase().indexOf(ql) !== -1
                    || ( item.city && item.city.toLowerCase().indexOf(ql) !== -1 );
            }).slice(0, 8); // cap at 8 suggestions

            renderList(matches, q);
        });

        input.addEventListener('keydown', function (e) {
            var items = list.querySelectorAll('li:not(.bol-loc-empty)');
            if ( list.hidden || ! items.length ) return;

            if ( e.key === 'ArrowDown' ) {
                e.preventDefault();
                setActive(Math.min(activeIdx + 1, items.length - 1));
            } else if ( e.key === 'ArrowUp' ) {
                e.preventDefault();
                setActive(Math.max(activeIdx - 1, 0));
            } else if ( e.key === 'Enter' ) {
                if ( activeIdx >= 0 ) {
                    e.preventDefault();
                    var active = items[activeIdx];
                    selectLocation(
                        active.getAttribute('data-name'),
                        active.getAttribute('data-city'),
                        active.getAttribute('data-slug'),
                        active.getAttribute('data-city-slug')
                    );
                }
            } else if ( e.key === 'Escape' ) {
                closeList();
            }
        });

        input.addEventListener('blur', function () {
            // Short delay so mousedown on a list item fires first.
            setTimeout(closeList, 150);
        });

        clearBtn.addEventListener('click', function () {
            input.value  = '';
            hidden.value = '';
            showClear();
            input.focus();
            closeList();
        });

        // Pre-show clear button if location already set (results page).
        showClear();
    }

    // ── Property Type panel ───────────────────────────────────────────────
    function initCategoryPanel() {
        var trigger = document.getElementById('bolCatTrigger');
        var hidden  = document.getElementById('bolCatHidden');
        var panel   = document.getElementById('bolCatPanel');
        var label   = document.getElementById('bolCatLabel');
        if ( ! trigger || ! hidden || ! panel || ! label ) return;

        var selectedSlug = hidden.value || ''; // '' = "All Properties" (default)

        function buildPanel() {
            panel.innerHTML = '';

            var cfg         = window.bolSeoUrls || {};
            var restricted  = cfg.catTypeAllowed || {};  // slug → [allowed types]
            var adTypeEl    = document.querySelector('input[name="filters[ad_type]"]:checked');
            var activeType  = adTypeEl ? adTypeEl.value : '';

            function isAllowedForType( slug ) {
                if ( ! slug || ! restricted[ slug ] ) return true;
                if ( ! activeType ) return true;
                return restricted[ slug ].indexOf( activeType ) !== -1;
            }

            // Single flat pills container.
            var pillsWrap = document.createElement('div');
            pillsWrap.className = 'bol-cat-pills';

            function makeBtn( slug, name ) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'bol-cat-pill' + ( selectedSlug === slug ? ' is-active' : '' );
                btn.textContent = name;
                btn.setAttribute('data-slug', slug);
                btn.addEventListener('click', function () {
                    selectCategory( slug, name );
                    closePanel();
                });
                return btn;
            }

            // "All Properties" pill — always first.
            pillsWrap.appendChild( makeBtn( '', 'All Properties' ) );

            BOL_CATEGORIES.forEach(function (parent) {
                var rawPills = parent.children && parent.children.length
                    ? parent.children
                    : [ { name: parent.name, slug: parent.slug } ];

                rawPills.filter(function (item) {
                    return isAllowedForType( item.slug );
                }).forEach(function (item) {
                    pillsWrap.appendChild( makeBtn( item.slug, item.name ) );
                });
            });

            panel.appendChild( pillsWrap );
        }

        function selectCategory( slug, name ) {
            selectedSlug    = slug;
            hidden.value    = slug;
            label.textContent = name || 'All Properties';
            // Sync active state on already-rendered pills.
            // data-slug="" matches the "All Properties" pill when slug is ''.
            panel.querySelectorAll('.bol-cat-pill').forEach(function (p) {
                p.classList.toggle('is-active', p.getAttribute('data-slug') === slug);
            });
        }

        function openPanel()  {
            buildPanel();

            // Stretch panel to full width of .bol-search-box.
            var searchBox = trigger.closest('.bol-search-box');
            var catWrap   = trigger.closest('.bol-cat-wrap');
            if ( searchBox && catWrap ) {
                var boxRect  = searchBox.getBoundingClientRect();
                var wrapRect = catWrap.getBoundingClientRect();
                panel.style.left  = ( boxRect.left  - wrapRect.left  ) + 'px';
                panel.style.right = ( wrapRect.right - boxRect.right  ) + 'px';
                panel.style.top   = ( wrapRect.bottom - wrapRect.top + 6 ) + 'px';
            }

            panel.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
        }
        function closePanel() {
            panel.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
        }

        trigger.addEventListener('click', function () {
            panel.hidden ? openPanel() : closePanel();
        });

        // When the ad-type tab changes: reset category if now disallowed, rebuild open panel.
        document.querySelectorAll('input[name="filters[ad_type]"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                var cfg        = window.bolSeoUrls || {};
                var restricted = cfg.catTypeAllowed || {};
                var newType    = this.value;
                // If the currently selected category is restricted and doesn't allow newType → reset.
                if ( selectedSlug && restricted[ selectedSlug ] &&
                     restricted[ selectedSlug ].indexOf( newType ) === -1 ) {
                    selectCategory( '', 'All Properties' );
                }
                if ( ! panel.hidden ) buildPanel();
            });
        });

        // Close when clicking outside the widget.
        document.addEventListener('click', function (e) {
            if ( ! panel.hidden && ! trigger.contains(e.target) && ! panel.contains(e.target) ) {
                closePanel();
            }
        });

        // Close on Escape.
        document.addEventListener('keydown', function (e) {
            if ( e.key === 'Escape' && ! panel.hidden ) closePanel();
        });
    }

    // ── SEO URL redirect ──────────────────────────────────────────────────
    // Registered in CAPTURE phase (3rd arg = true) so it fires BEFORE
    // RTCL/jQuery bubble-phase handlers that may stopPropagation().
    function initSeoRedirect() {
        var form  = document.getElementById('bolSearchForm');
        var catEl = document.getElementById('bolCatHidden');
        var locEl = document.getElementById('bolLocHidden');
        if ( ! form || ! catEl || ! locEl ) return;

        form.addEventListener('submit', function (e) {
            var catSlug  = catEl.value;
            var locSlug  = locEl.value;
            var citySlug = locEl.getAttribute('data-city-slug') || '';
            if ( ! locSlug ) return; // location is always required

            var cfg         = window.bolSeoUrls || {};
            var allCatsSlug = cfg.allCatsSlug || 'properties';
            // Empty catSlug = "All Properties" — use the reserved slug.
            var catPart     = catSlug || allCatsSlug;

            var adTypeEl  = form.querySelector('input[type="radio"][name="filters[ad_type]"]:checked');
            var adType    = adTypeEl ? adTypeEl.value : '';
            var adTypes   = cfg.adTypes || [ 'buy', 'rent' ];
            var validType = adTypes.indexOf( adType ) !== -1 ? adType : '';

            // Append city slug so "new-palam-vihar" becomes "new-palam-vihar-gurugram".
            var locPart = locSlug + ( citySlug && citySlug !== locSlug ? '-' + citySlug : '' );

            var base   = cfg.homeUrl || ( window.location.origin + '/' );
            var seoUrl = base + ( validType ? validType + '-' : '' ) + catPart + '-in-' + locPart + '/';

            e.preventDefault();
            e.stopImmediatePropagation();
            window.location.href = seoUrl;
        }, true); // true = capture phase
    }

}());
</script>

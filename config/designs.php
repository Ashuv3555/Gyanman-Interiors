<?php

/*
|--------------------------------------------------------------------------
| Design Studio — 20 Homepage + 20 Header + 20 Footer designs
|--------------------------------------------------------------------------
| Each entry is selectable from the floating "Design Studio" button that
| appears on the homepage for logged-in admins. Selections are stored in
| the site_settings table (group = design) and rendered via CSS classes
| + Blade conditionals. No build step required.
*/

$homeOrders = [
    // O1 — services first (classic editorial flow)
    ['services', 'before_after', 'projects', 'timeline', 'testimonials', 'instagram'],
    // O2 — projects first
    ['projects', 'services', 'before_after', 'timeline', 'testimonials', 'instagram'],
    // O3 — services → projects → process
    ['services', 'projects', 'timeline', 'before_after', 'testimonials', 'instagram'],
    // O4 — transformations first
    ['before_after', 'services', 'projects', 'timeline', 'testimonials', 'instagram'],
    // O5 — services → process → projects
    ['services', 'timeline', 'projects', 'before_after', 'instagram', 'testimonials'],
    // O6 — compact flow (no Instagram block)
    ['projects', 'before_after', 'services', 'timeline', 'testimonials'],
];

return [

    /*
    |------------------------------------------------------------------
    | HOMEPAGE DESIGNS (20)
    |------------------------------------------------------------------
    | hero    : split | full | centered | minimal | reverse | panel
    | order   : section render order (see $homeOrders)
    | style   : default | boxed | flip | ruled
    */
    'home' => [
        1  => ['key' => 'editorial-split',   'name' => 'Editorial Split',    'desc' => 'Classic split hero, services first',              'hero' => 'split',    'order' => $homeOrders[0], 'style' => 'default'],
        2  => ['key' => 'grand-fullbleed',   'name' => 'Grand Full-Bleed',   'desc' => 'Immersive full-screen hero image',                'hero' => 'full',     'order' => $homeOrders[0], 'style' => 'default'],
        3  => ['key' => 'center-stage',      'name' => 'Center Stage',       'desc' => 'Centered hero, symmetric layout',                 'hero' => 'centered', 'order' => $homeOrders[0], 'style' => 'default'],
        4  => ['key' => 'type-first',        'name' => 'Type First',         'desc' => 'Minimal typographic hero, no imagery',            'hero' => 'minimal',  'order' => $homeOrders[0], 'style' => 'default'],
        5  => ['key' => 'gallery-reverse',   'name' => 'Gallery Reverse',    'desc' => 'Image card left, copy right',                     'hero' => 'reverse',  'order' => $homeOrders[0], 'style' => 'default'],
        6  => ['key' => 'overlap-panel',     'name' => 'Overlap Panel',      'desc' => 'Copy card overlapping hero image',                'hero' => 'panel',    'order' => $homeOrders[0], 'style' => 'default'],
        7  => ['key' => 'portfolio-first',   'name' => 'Portfolio First',    'desc' => 'Projects lead the page',                          'hero' => 'split',    'order' => $homeOrders[1], 'style' => 'default'],
        8  => ['key' => 'bold-projects',     'name' => 'Bold Projects',      'desc' => 'Full-bleed hero, flipped sections',               'hero' => 'full',     'order' => $homeOrders[1], 'style' => 'flip'],
        9  => ['key' => 'centered-portfolio','name' => 'Centered Portfolio', 'desc' => 'Centered hero, services → process flow',          'hero' => 'centered', 'order' => $homeOrders[2], 'style' => 'default'],
        10 => ['key' => 'minimal-process',   'name' => 'Minimal Process',    'desc' => 'Typographic hero, ruled sections',                'hero' => 'minimal',  'order' => $homeOrders[2], 'style' => 'ruled'],
        11 => ['key' => 'reverse-showcase',  'name' => 'Reverse Showcase',   'desc' => 'Reversed hero, boxed content cards',              'hero' => 'reverse',  'order' => $homeOrders[1], 'style' => 'boxed'],
        12 => ['key' => 'panel-classic',     'name' => 'Panel Classic',      'desc' => 'Overlap panel hero, balanced flow',               'hero' => 'panel',    'order' => $homeOrders[2], 'style' => 'default'],
        13 => ['key' => 'boxed-editorial',   'name' => 'Boxed Editorial',    'desc' => 'Split hero, sections as cards',                   'hero' => 'split',    'order' => $homeOrders[0], 'style' => 'boxed'],
        14 => ['key' => 'full-bold-boxed',   'name' => 'Full Bold Boxed',    'desc' => 'Full-bleed hero, transformation lead, boxed',     'hero' => 'full',     'order' => $homeOrders[3], 'style' => 'boxed'],
        15 => ['key' => 'centered-luxe',     'name' => 'Centered Luxe',      'desc' => 'Centered hero, flipped alternating bands',        'hero' => 'centered', 'order' => $homeOrders[3], 'style' => 'flip'],
        16 => ['key' => 'minimal-mono',      'name' => 'Minimal Mono',       'desc' => 'Stripped hero, compact no-Instagram flow',       'hero' => 'minimal',  'order' => $homeOrders[5], 'style' => 'default'],
        17 => ['key' => 'reverse-compact',   'name' => 'Reverse Compact',    'desc' => 'Reversed hero, process-heavy ruled flow',         'hero' => 'reverse',  'order' => $homeOrders[4], 'style' => 'ruled'],
        18 => ['key' => 'panel-projects',    'name' => 'Panel Projects',     'desc' => 'Panel hero, projects up front, boxed',            'hero' => 'panel',    'order' => $homeOrders[1], 'style' => 'boxed'],
        19 => ['key' => 'ruled-classic',     'name' => 'Ruled Classic',      'desc' => 'Split hero, hairline-ruled sections',             'hero' => 'split',    'order' => $homeOrders[4], 'style' => 'ruled'],
        20 => ['key' => 'flip-featured',     'name' => 'Flip Featured',      'desc' => 'Full-bleed hero, compact flipped flow',           'hero' => 'full',     'order' => $homeOrders[5], 'style' => 'flip'],
    ],

    /*
    |------------------------------------------------------------------
    | HEADER DESIGNS (20)
    |------------------------------------------------------------------
    */
    'header' => [
        1  => ['key' => 'classic',   'name' => 'Classic Left',    'desc' => 'Logo left · nav · WhatsApp pill'],
        2  => ['key' => 'centered',  'name' => 'Centered Logo',   'desc' => 'Wordmark centered, nav underneath'],
        3  => ['key' => 'glass',     'name' => 'Glass Overlay',   'desc' => 'Translucent frosted bar'],
        4  => ['key' => 'bordered',  'name' => 'Crisp Bordered',  'desc' => 'Solid white, sharp rule, compact'],
        5  => ['key' => 'minimal',   'name' => 'Minimal Mono',    'desc' => 'Icon-only WhatsApp, quiet type'],
        6  => ['key' => 'pill',      'name' => 'Pill Nav',        'desc' => 'Rounded pills for buttons & hovers'],
        7  => ['key' => 'box',       'name' => 'Floating Box',    'desc' => 'Rounded floating bar with shadow'],
        8  => ['key' => 'dark',      'name' => 'Dark Bar',        'desc' => 'Ink-dark bar, white typography'],
        9  => ['key' => 'accent',    'name' => 'Accent Topline',  'desc' => 'Burgundy topline above the bar'],
        10 => ['key' => 'underline', 'name' => 'Underline Active','desc' => 'Thick terracotta active underline'],
        11 => ['key' => 'bigtype',   'name' => 'Big Wordmark',    'desc' => 'Oversized letterspaced wordmark'],
        12 => ['key' => 'duo',       'name' => 'Duo Tone',        'desc' => 'Logo on divided alt panel'],
        13 => ['key' => 'ghost',     'name' => 'Ghost Button',    'desc' => 'Outline WhatsApp button'],
        14 => ['key' => 'sticky',    'name' => 'Sticky Card',     'desc' => 'Sticky rounded card w/ shadow'],
        15 => ['key' => 'compact',   'name' => 'Compact Bar',     'desc' => 'Low-height dense bar'],
        16 => ['key' => 'elegant',   'name' => 'Elegant Serif',   'desc' => 'Refined serif small-caps, hairline'],
        17 => ['key' => 'bold',      'name' => 'Bold Sans',       'desc' => 'Heavy wordmark, ink button'],
        18 => ['key' => 'double',    'name' => 'Double Rule',     'desc' => 'Blue + hairline double border'],
        19 => ['key' => 'frostdark', 'name' => 'Frosted Dark',    'desc' => 'Dark frosted glass bar'],
        20 => ['key' => 'edgegreen', 'name' => 'Green Edge WA',   'desc' => 'Full-height green WhatsApp edge'],
    ],

    /*
    |------------------------------------------------------------------
    | FOOTER DESIGNS (20)
    |------------------------------------------------------------------
    */
    'footer' => [
        1  => ['key' => 'classic',    'name' => 'Classic Columns', 'desc' => 'Brand + links + CTA + quick strip'],
        2  => ['key' => 'centered',   'name' => 'Centered',        'desc' => 'Centered columns & socials'],
        3  => ['key' => 'minimal',    'name' => 'Minimal Row',     'desc' => 'Slim brand + links row'],
        4  => ['key' => 'dark',       'name' => 'Deep Dark',       'desc' => 'Near-black background'],
        5  => ['key' => 'blue',       'name' => 'Brand Blue',      'desc' => 'Primary blue background'],
        6  => ['key' => 'ctatop',     'name' => 'CTA On Top',      'desc' => 'Full-width CTA band above columns'],
        7  => ['key' => 'newsletter', 'name' => 'WhatsApp Band',   'desc' => 'Top consultation band + columns'],
        8  => ['key' => 'split',      'name' => 'Split Brand',     'desc' => 'Wide brand half, links half'],
        9  => ['key' => 'compact',    'name' => 'Compact',         'desc' => 'Tighter padding, no quick strip'],
        10 => ['key' => 'editorial',  'name' => 'Editorial Statement','desc' => 'Large serif brand statement'],
        11 => ['key' => 'dividers',   'name' => 'Divided Columns', 'desc' => 'Vertical rules between columns'],
        12 => ['key' => 'card',       'name' => 'Card Footer',     'desc' => 'Rounded card floating on canvas'],
        13 => ['key' => 'topline',    'name' => 'Accent Topline',  'desc' => 'Thick burgundy top rule'],
        14 => ['key' => 'fivecol',    'name' => 'Five Columns',    'desc' => 'Brand + 3 link groups + contact'],
        15 => ['key' => 'chips',      'name' => 'Chip Links',      'desc' => 'Links styled as pill chips'],
        16 => ['key' => 'luxury',     'name' => 'Luxury Gold',     'desc' => 'Dark with mustard-gold accents'],
        17 => ['key' => 'light',      'name' => 'Light Footer',    'desc' => 'Light theme with dark text'],
        18 => ['key' => 'bigsocial',  'name' => 'Big Socials',     'desc' => 'Oversized social row on top'],
        19 => ['key' => 'stacked',    'name' => 'Stacked',         'desc' => 'Statement top, links below'],
        20 => ['key' => 'bare',       'name' => 'Bare Bar',        'desc' => 'Copyright bar + tiny links only'],
    ],
];

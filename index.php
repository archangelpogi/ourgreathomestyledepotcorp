<?php
require_once __DIR__ . '/backend/index.php';

$quoteSubmitted = $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['inquiry_source'] ?? '') === 'product_quote';
$quoteFormValue = static function (string $key) use ($quoteSubmitted): string {
    return $quoteSubmitted && is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
};
$quoteProduct = $quoteSubmitted ? $quoteFormValue('product_or_service') : '';
$showQuoteResult = $quoteSubmitted && ($formSuccess !== '' || $formError !== '');
$quoteSubmissionSucceeded = $quoteSubmitted && $formSuccess !== '';

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
$baseUrl = $baseUrl === '//' ? '/' : $baseUrl;

function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function setting(string $key, string $default = ''): string { global $settings; return $settings[$key] ?? $default; }

$hotline = preg_replace('/[^0-9+]/', '', explode('/', setting('hotline'))[0]);
$logo    = $baseUrl . 'images/ourgreathome_logo.jpeg';
$portal  = $baseUrl . 'views/login';
$wa      = setting('whatsapp_link', 'https://wa.me/639950957540');
$viber   = setting('viber_link', 'viber://chat?number=%2B639950957540');
$email   = setting('contact_email', setting('email', 'corporatesalescaparal@gmail.com'));
$branches = array_values($branches);

$servicesByCat = [];
$groupOf = [
    'Furniture & Fabrication' => 'Furniture & Upholstery',
    'Installation & Support' => 'Installation & Maintenance', 'Maintenance' => 'Installation & Maintenance',
    'Industrial & Machining' => 'Technical Services', 'IT & Communication' => 'Technical Services', 'Testing & Calibration' => 'Technical Services',
    'Healthcare & Wellness' => 'Health & Wellness',
];
foreach ($services as $s) {
    $c = html_entity_decode($s['category'] ?? 'General Service');
    if ($s['title'] === '100% Easy Installation') $s['title'] = 'Delivery & Installation';
    $servicesByCat[$groupOf[$c] ?? $c][] = $s;
}
$order = array_values(array_unique($groupOf));
uksort($servicesByCat, fn($a, $b) => (($i = array_search($a, $order)) === false ? 99 : $i) <=> (($j = array_search($b, $order)) === false ? 99 : $j));

$productData = [];
foreach ($products as $p) {
    $has = !empty($p['image']) && file_exists(__DIR__ . '/views/uploads/products/' . $p['image']);
    $productData[(int)$p['id']] = [
        'name' => $p['name'], 'category' => $p['category_name'],
        'description' => $p['description'] ?: ($p['short_description'] ?: 'No description provided.'),
        'specs' => $p['specifications'] ?: 'No specifications provided.',
        'image' => $has ? $baseUrl . 'views/uploads/products/' . $p['image'] : '',
    ];
}
$nav = ['home'=>'Home','about'=>'About Us','catalog'=>'Products','services'=>'Services','branches'=>'Locations','news'=>'News','contact'=>'Contact Us'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title><?= e(setting('site_name')) ?> — <?= e(setting('brand_name')) ?></title>
<meta name="description" content="<?= e(setting('brand_name')) ?> — <?= e(setting('tagline')) ?>">
<link rel="icon" type="image/jpeg" href="<?= e($logo) ?>">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
:root{--navy:#101B3B;--gold:#F5C928;--warm:#F7F6F2;--text:#343A46;--muted:#646a74;--line:#E4E2DC}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font:400 16px/1.65 'DM Sans',system-ui,sans-serif;color:var(--text);background:var(--warm)}
h1,h2,h3,h4{font-family:Manrope,system-ui,sans-serif;color:var(--navy);line-height:1.2}
h2{font-size:clamp(1.6rem,3vw,2.2rem);margin-bottom:8px}
h3{font-size:1.05rem}
a{color:inherit;text-decoration:none}
img{max-width:100%;display:block}
ul{list-style:none}
[hidden]{display:none!important}
:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.wrap{max-width:1200px;margin:auto;padding:0 24px}
section{padding:clamp(52px,8vw,104px) 0;scroll-margin-top:76px}
.warm{background:#fff}
.lead{color:var(--muted);max-width:620px;margin-bottom:36px}
.btn{display:inline-block;padding:11px 20px;border:1px solid var(--navy);border-radius:4px;background:var(--navy);color:#fff;font:700 .9rem 'DM Sans',sans-serif;cursor:pointer}
.gold{background:var(--gold);border-color:var(--gold);color:var(--navy)}
.ghost{background:none;color:var(--navy)}
.top{background:var(--navy);color:#fff;font-size:.75rem;padding:6px 0}
.top .wrap,.row{display:flex;gap:16px;flex-wrap:wrap;align-items:center;justify-content:space-between}
header{position:sticky;top:0;z-index:1000;background:#fff;border-bottom:1px solid var(--line)}
header .wrap{display:flex;justify-content:space-between;align-items:center;min-height:72px}
.logo{width:180px;height:50px;overflow:hidden;display:flex;align-items:center}
.logo img{height:140px;max-width:none}
nav ul{display:flex;gap:20px;align-items:center;font-size:.88rem}
nav a.active{box-shadow:0 2px var(--gold);font-weight:700}
#toggle{display:none;font-size:1.5rem;background:none;border:0;color:var(--navy);padding:8px}
.hero{min-height:min(620px,78vh);display:flex;align-items:center;color:#fff;background:linear-gradient(90deg,rgba(16,27,59,.94) 35%,rgba(16,27,59,.45)),url('<?= e($baseUrl) ?>images/showroom.jpg') center/cover,var(--navy)}
.hero h1{color:#fff;font-size:clamp(2rem,5vw,3.5rem);max-width:15ch;margin:12px 0}
.hero p{max-width:540px;margin-bottom:24px}
.hero .ghost{color:#fff;border-color:#fff}
.split{display:grid;grid-template-columns:1fr 1fr;gap:56px}
.rule{border-top:1px solid var(--line);padding:18px 0}
.pills{display:flex;gap:8px;overflow-x:auto;max-width:100%}
.pills button{flex-shrink:0;padding:7px 14px;border:1px solid var(--line);border-radius:4px;background:#fff;cursor:pointer}
.pills button.active{background:var(--navy);color:#fff}
input,select,textarea{width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:4px;font:inherit;font-size:16px;background:#fff}
#search{max-width:280px}
.products{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;margin-top:28px}
.product{display:flex;background:#fff;border:1px solid var(--line);border-radius:8px;overflow:hidden;box-shadow:0 3px 14px rgba(16,27,59,.07);transition:transform .2s,box-shadow .2s}
.product:hover{transform:translateY(-3px);box-shadow:0 8px 22px rgba(16,27,59,.12)}
.product-open{display:flex;flex-direction:column;width:100%;height:100%;border:0;padding:0;background:transparent;color:inherit;text-align:left;cursor:pointer}
.media{aspect-ratio:4/3;background:#eeede9;display:grid;place-items:center;overflow:hidden;color:var(--muted);font-size:2rem}
.media img{width:100%;height:100%;object-fit:contain}
.product-info{display:flex;flex:1;flex-direction:column;align-items:flex-start;gap:8px;padding:16px}
.product-category{color:var(--muted);font-size:.72rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase}
.product-title{color:var(--navy);font:800 1rem/1.35 Manrope,system-ui,sans-serif}
.clamp{display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;color:var(--muted);font-size:.85rem}
.product-details-link{margin-top:auto;padding-top:6px;color:var(--navy);font-size:.85rem;font-weight:700}
.link{background:none;border:0;border-bottom:2px solid var(--gold);color:var(--navy);font:700 .85rem 'DM Sans',sans-serif;cursor:pointer;margin-top:8px}
.group{display:grid;grid-template-columns:1fr 2.4fr;gap:24px}
.two{display:grid;grid-template-columns:1fr 1fr;gap:20px 36px}
.brands{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:32px;align-items:center;text-align:center;font-weight:700}
.brands img{max-height:38px;margin:auto;filter:grayscale(1)}
.four{display:grid;grid-template-columns:repeat(4,1fr);gap:28px}
.four>div{border-top:2px solid var(--navy);padding-top:16px}
.locator{display:grid;grid-template-columns:340px minmax(0,1fr);gap:24px}
.list{display:flex;flex-direction:column;height:520px}
.scroll{overflow-y:auto;margin-top:8px}
.branch{padding:12px;border-bottom:1px solid var(--line);cursor:pointer}
.branch .more{display:none;font-size:.85rem}
.branch.active{background:#fff;box-shadow:inset 3px 0 var(--gold)}
.branch.active .more{display:block}
#map{height:520px;position:relative;z-index:0;border-radius:6px}
.news{display:grid;grid-template-columns:1.4fr 1fr;column-gap:56px;align-items:start}
.news article:first-child{grid-row:span 2;border-top:3px solid var(--navy)}
.news article:first-child h3{font-size:1.7rem}
.field{display:block;margin-bottom:12px;font-size:.85rem;font-weight:700}
.note{padding:12px;margin-bottom:14px;border-radius:4px;background:#ECFDF5}
.note.err{background:#FEF2F2}
.channels a{display:block;overflow-wrap:anywhere}
footer{background:var(--navy);color:#fff;padding:44px 0 24px;font-size:.88rem}
footer .flogo{background:#fff;padding:8px;border-radius:4px;height:60px;width:auto}
.modal{position:fixed;inset:0;z-index:2000;background:rgba(9,15,34,.7);display:grid;place-items:center;padding:16px}
.box{background:#fff;border-radius:8px;padding:24px;max-width:600px;width:100%;max-height:90vh;overflow:auto}
.box img{width:100%;max-height:280px;object-fit:contain;margin:10px 0}
.quick{display:none}
@media(max-width:1100px){
#toggle{display:block}
nav ul{display:none;position:absolute;top:100%;left:0;right:0;background:#fff;flex-direction:column;align-items:stretch;padding:16px 24px;border-bottom:1px solid var(--line);max-height:75vh;overflow:auto}
nav ul.open{display:flex}
.products{grid-template-columns:repeat(2,minmax(0,1fr))}
.brands{grid-template-columns:repeat(4,minmax(0,1fr))}
.four{grid-template-columns:1fr 1fr}
}
@media(max-width:860px){
.top{display:none}
.split,.group,.locator,.news,.two{grid-template-columns:minmax(0,1fr)}
.news article:first-child{grid-row:auto}
.products{grid-template-columns:repeat(2,minmax(0,1fr));gap:28px 12px}
#map{height:320px}
.list{height:400px}
body{padding-bottom:64px}
.quick{display:flex;position:fixed;bottom:0;left:0;right:0;z-index:990;background:#fff;border-top:1px solid var(--line);justify-content:space-around;padding:10px 8px calc(10px + env(safe-area-inset-bottom));font-size:.8rem;font-weight:700}
}
@media(max-width:560px){.four{grid-template-columns:1fr}.brands{grid-template-columns:repeat(3,minmax(0,1fr));gap:20px 12px}#search{max-width:none}}
.media img{transition:transform .3s}.media:hover img{transform:scale(1.03)}
.btn{transition:filter .2s}.btn:hover{filter:brightness(1.15)}.btn:disabled,.btn:disabled:hover{cursor:not-allowed;filter:none;opacity:.55}
.hero .wrap,.box,nav ul.open{animation:in .35s ease}
@keyframes in{from{opacity:0;transform:translateY(8px)}}
footer nav{display:flex;gap:18px;flex-wrap:wrap;margin-top:24px}
@media(max-width:380px){.products{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
.svc{display:grid;grid-template-columns:1fr 2fr;gap:40px;border-top:2px solid var(--navy);padding:28px 0}
.svc h3{font-size:1.35rem}.svc .rule:first-of-type{border-top:0;padding-top:0}.svc .rule:last-child{padding-bottom:0}
.svc.photo{grid-template-columns:1fr 1fr;align-items:center}.svc.photo:nth-of-type(even)>img{order:2}
.svc>img{width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:6px}
.brands>div{min-height:64px;display:grid;place-items:center}.brands img{height:36px;width:auto;max-width:100%;object-fit:contain;transition:filter .2s}.brands div:hover img{filter:none}
.news small{color:var(--muted)}.news h3{margin:4px 0}.feature{width:100%;aspect-ratio:16/9;object-fit:cover;margin-bottom:16px;border-radius:6px}
@media(max-width:860px){.svc,.svc.photo{grid-template-columns:minmax(0,1fr);gap:16px}.svc.photo:nth-of-type(even)>img{order:0}}
.quick a{flex:1;display:flex;flex-direction:column;align-items:center;gap:2px;font-size:.7rem;color:var(--navy)}.quick i{font-size:1.3rem;line-height:1.2}
@media(max-width:860px){body{padding-bottom:calc(72px + env(safe-area-inset-bottom))}}
.m-only{display:none}
@media(max-width:860px){footer{display:none}.m-only{display:list-item}}
</style>
</head>
<body>

<div class="top"><div class="wrap">
    <span><?= e(setting('location')) ?> | <?= e(setting('hotline')) ?></span>
    <a href="<?= e(setting('store_link')) ?>" target="_blank" rel="noopener">Online Store</a>
</div></div>

<header><div class="wrap">
    <a href="#home" class="logo"><img src="<?= e($logo) ?>" alt="<?= e(setting('site_name')) ?>"></a>
    <nav>
        <button id="toggle" aria-label="Toggle menu" aria-expanded="false"><i class="bi bi-list"></i></button>
        <ul id="menu">
            <?php foreach ($nav as $id => $label): ?><li><a href="#<?= $id ?>"><?= $label ?></a></li><?php endforeach; ?>
            <li class="m-only"><a href="<?= e(setting('store_link')) ?>" target="_blank" rel="noopener">Online Store</a></li>
            <li><a href="<?= e($portal) ?>" class="btn ghost">Employee Portal</a></li>
        </ul>
    </nav>
</div></header>

<section class="hero" id="home"><div class="wrap" style="width:100%">
    <span><?= e(setting('tagline')) ?></span>
    <h1><?= e(setting('hero_title')) ?></h1>
    <p><?= e(setting('hero_text')) ?></p>
    <a href="#catalog" class="btn gold">Browse Products</a>
    <a href="#contact" class="btn ghost">Request Quotation</a>
</div></section>

<section id="about"><div class="wrap split">
    <div><h2><?= e(setting('site_name')) ?></h2><p><?= e(setting('about_text')) ?></p></div>
    <div>
        <?php foreach (['mission'=>'Our Mission','vision'=>'Our Vision','values_text'=>'Our Values'] as $k => $t): ?>
            <div class="rule"><h3><?= $t ?></h3><p><?= e(setting($k)) ?></p></div>
        <?php endforeach; ?>
    </div>
</div></section>

<section class="warm" id="catalog"><div class="wrap">
    <h2>Products</h2>
    <p class="lead">Browse by category or search, then request a formal quotation.</p>
    <div class="row">
        <div class="pills">
            <button class="active" data-cat="all">All</button>
            <?php foreach ($productCategories as $c): ?><button data-cat="<?= e($c['slug']) ?>"><?= e($c['name']) ?></button><?php endforeach; ?>
        </div>
        <input type="search" id="search" placeholder="Search products" aria-label="Search products">
    </div>
    <?php if (empty($products)): ?><p>No products listed yet.</p><?php endif; ?>
    <div class="products">
        <?php foreach ($products as $p): $id = (int)$p['id']; ?>
            <article class="product" data-cat="<?= e($p['category_slug']) ?>" data-name="<?= e(strtolower($p['name'] . ' ' . $p['category_name'])) ?>">
                <button class="product-open" type="button" onclick="openProductModal(<?= $id ?>)" aria-label="View full details for <?= e($p['name']) ?>">
                    <span class="media" aria-hidden="true">
                        <?php if ($productData[$id]['image']): ?><img src="<?= e($productData[$id]['image']) ?>" alt="" loading="lazy">
                        <?php else: ?><i class="bi bi-box-seam"></i><?php endif; ?>
                    </span>
                    <span class="product-info">
                        <span class="product-category"><?= e($p['category_name']) ?></span>
                        <span class="product-title"><?= e($p['name']) ?></span>
                        <span class="clamp"><?= e($p['short_description'] ?: ($p['description'] ?? '')) ?></span>
                        <span class="product-details-link">View full details <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                    </span>
                </button>
            </article>
        <?php endforeach; ?>
    </div>
    <p id="noProducts" hidden>No products match your search.</p>
</div></section>

<section id="services"><div class="wrap">
    <h2>Services</h2>
    <p class="lead">Supply, fabrication and installation.</p>
    <?php if (empty($servicesByCat)): ?><p>No services listed yet.</p><?php endif; ?>
    <?php foreach ($servicesByCat as $cat => $items):
        $img = 'images/services/' . trim(preg_replace('/[^a-z]+/', '-', strtolower($cat)), '-') . '.jpg';
        $hasImg = file_exists(__DIR__ . '/' . $img); ?>
        <div class="svc <?= $hasImg ? 'photo' : '' ?>">
            <?php if ($hasImg): ?><img src="<?= e($baseUrl . $img) ?>" alt="<?= e($cat) ?>" loading="lazy"><?php else: ?><h3><?= e($cat) ?></h3><?php endif; ?>
            <div>
                <?php if ($hasImg): ?><h3><?= e($cat) ?></h3><?php endif; ?>
                <?php foreach ($items as $s): ?><div class="rule"><h4><?= e($s['title']) ?></h4><p><?= e($s['description']) ?></p></div><?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div></section>

<section class="warm" id="brands" aria-label="Brand partners"><div class="wrap">
    <h2>Brand Partners</h2>
    <p class="lead">Established brands we supply and coordinate with.</p>
    <?php if (empty($brands)): ?><p>No brand partners listed yet.</p><?php endif; ?>
    <div class="brands">
        <?php foreach ($brands as $b): ?>
            <div title="<?= e($b['description'] ?? $b['name']) ?>">
                <?php if (!empty($b['logo']) && file_exists(__DIR__ . '/images/brands/' . $b['logo'])): ?><img src="<?= e($baseUrl . 'images/brands/' . $b['logo']) ?>" alt="<?= e($b['name']) ?>">
                <?php else: ?><?= e($b['name']) ?><?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div></section>

<section id="branches"><div class="wrap">
    <h2>Our <?= count($branches) ?> Branches</h2>
    <p class="lead">Select a branch to see its details and location.</p>
    <?php if (empty($branches)): ?><p>No branches listed yet.</p><?php endif; ?>
    <div class="locator">
        <div class="list">
            <input type="search" id="branchSearch" placeholder="Search branch or town" aria-label="Search branches">
            <p id="noBranches" hidden>No branch matches. Try a town name.</p>
            <div class="scroll">
                <?php foreach ($branches as $i => $b): ?>
                    <div class="branch" tabindex="0" data-i="<?= $i ?>">
                        <h4><?= e($b['name']) ?></h4>
                        <div class="more">
                            <p><?= e($b['address']) ?></p>
                            <p><?= e($b['contact_number']) ?></p>
                            <?php if ((float)$b['lat'] && (float)$b['lng']): ?>
                                <a class="link" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= (float)$b['lat'] ?>,<?= (float)$b['lng'] ?>">Get directions</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div id="map"></div>
    </div>
</div></section>

<section class="warm" id="news"><div class="wrap">
    <h2>News and Promotions</h2>
    <p class="lead">Updates from our branches and departments.</p>
    <?php if (empty($announcements)): ?><p>No announcements yet.</p><?php endif; ?>
    <div class="news">
        <?php foreach (array_values($announcements) as $i => $a): ?>
            <article class="rule" <?= $i > 2 ? 'hidden' : '' ?>>
                <?php if ($i === 0 && file_exists(__DIR__ . '/images/news-featured.jpg')): ?><img class="feature" src="<?= e($baseUrl) ?>images/news-featured.jpg" alt=""><?php endif; ?>
                <small><?= e($a['type']) ?></small>
                <h3><?= e($a['title']) ?></h3>
                <p><?= e($a['excerpt']) ?></p>
                <small><?= date('M d, Y', strtotime($a['publish_at'])) ?> | <?= e($a['department_name']) ?></small>
                <?php if (stripos($a['title'], 'location') !== false): ?><br><a class="link" href="#branches">Find a branch</a><?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if (count($announcements) > 3): ?><button class="btn ghost" id="moreNews">Show all news</button><?php endif; ?>
</div></section>

<section id="serve"><div class="wrap">
    <h2>Who We Serve</h2>
    <p class="lead">Find the right channel.</p>
    <div class="four">
        <div><h3>Employees</h3><p>Updates and secure portal access.</p><a class="link" href="<?= e($portal) ?>">Sign in to portal</a></div>
        <div><h3>Business Partners</h3><p>Retail, furniture and service partnerships.</p><a class="link" href="#contact" onclick="prefillInquiry('Partnership Inquiry','')">Send partnership inquiry</a></div>
        <div><h3>Suppliers</h3><p>Procurement and logistics coordination.</p><a class="link" href="#contact" onclick="prefillInquiry('Supplier Inquiry','')">Send supplier inquiry</a></div>
        <div><h3>Clients</h3><p>Products and quotations.</p><a class="link" href="#catalog">Browse products</a></div>
    </div>
</div></section>

<section class="warm" id="contact"><div class="wrap">
    <h2>Request a Quotation or Send an Inquiry</h2>
    <p class="lead">Walang presyo online. I-submit ang detalye at bibigyan ka namin ng formal quotation.</p>
    <div class="split">
        <form method="POST" action="#contact">
            <?php if ($formSuccess && !$quoteSubmitted): ?><div class="note" role="status"><?= e($formSuccess) ?></div><?php endif; ?>
            <?php if ($formError && !$quoteSubmitted): ?><div class="note err" role="alert"><?= e($formError) ?></div><?php endif; ?>
            <input type="hidden" name="send_inquiry" value="1">
            <div class="two">
                <label class="field">Full Name *<input id="name" name="name" required></label>
                <label class="field">Company / Organization<input id="company" name="company"></label>
                <label class="field">Email Address *<input type="email" id="email" name="email" required></label>
                <label class="field">Phone / Mobile<input type="tel" id="phone" name="phone"></label>
                <label class="field">Inquiry Type<select id="inquiry_type" name="inquiry_type">
                    <?php foreach ($inquiryTypes as $t): ?><option value="<?= e($t['label']) ?>"><?= e($t['label']) ?></option><?php endforeach; ?>
                </select></label>
                <label class="field">Preferred Branch<select id="branch_id" name="branch_id">
                    <option value="">Any / Head Office</option>
                    <?php foreach ($branches as $b): ?><option value="<?= (int)$b['id'] ?>"><?= e($b['name']) ?></option><?php endforeach; ?>
                </select></label>
            </div>
            <label class="field">Product / Service Needed<input id="product_or_service" name="product_or_service"></label>
            <label class="field">Message / Specifications / Quantity *<textarea id="message" name="message" rows="4" required></textarea></label>
            <button class="btn" type="submit">Submit Inquiry</button>
        </form>
        <div class="channels">
            <h3>Contact us directly</h3>
            <a class="rule" href="<?= e($wa) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> WhatsApp</a>
            <a class="rule" href="<?= e($viber) ?>"><i class="bi bi-chat-dots"></i> Viber</a>
            <a class="rule" href="mailto:<?= e($email) ?>"><i class="bi bi-envelope"></i> <?= e($email) ?></a>
            <a class="rule" href="tel:<?= e($hotline) ?>"><i class="bi bi-telephone"></i> <?= e(setting('hotline')) ?></a>
        </div>
    </div>
</div></section>

<footer><div class="wrap">
    <div class="row">
        <img class="flogo" src="<?= e($logo) ?>" alt="<?= e(setting('site_name')) ?>">
        <span><?= e(setting('location')) ?><br><?= e($email) ?><br><?= e(setting('hotline')) ?></span>
        <span><a href="<?= e(setting('store_link')) ?>" target="_blank" rel="noopener">Online Store</a><br><a href="<?= e($portal) ?>">Employee Sign In</a></span>
    </div>
    <p style="margin-top:20px;max-width:640px"><?= e(setting('about_text')) ?></p>
    <nav aria-label="Footer"><?php foreach ($nav as $id => $label): ?><a href="#<?= $id ?>"><?= $label ?></a><?php endforeach; ?></nav>
    <p style="margin-top:20px">&copy; <?= date('Y') ?> <?= e(setting('site_name')) ?>. All rights reserved.</p>
</div></footer>

<div class="quick">
    <a href="tel:<?= e($hotline) ?>"><i class="bi bi-telephone-fill" aria-hidden="true"></i>Call</a>
    <a href="<?= e($wa) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i>WhatsApp</a>
    <a href="#catalog"><i class="bi bi-grid-fill" aria-hidden="true"></i>Products</a>
    <a href="#contact"><i class="bi bi-envelope-fill" aria-hidden="true"></i>Inquire</a>
</div>

<div class="modal" id="modal" hidden>
    <div class="box" role="dialog" aria-modal="true" aria-labelledby="mTitle">
        <small id="mCat"></small>
        <h3 id="mTitle"></h3>
        <img id="mImg" alt="">
        <h4>Description</h4>
        <p id="mDesc" style="white-space:pre-wrap"></p>
        <h4>Specifications</h4>
        <p class="rule" id="mSpecs" style="white-space:pre-wrap"></p>
        <button class="btn gold" id="mAsk" type="button">Ask for Quotation / Inquire</button>
        <button class="btn ghost" id="mClose" type="button" onclick="closeProductModal()">Close</button>
    </div>
</div>

<div class="modal" id="quote-modal" data-product="<?= e($quoteProduct) ?>" hidden>
    <div class="box" role="dialog" aria-modal="true" aria-labelledby="quote-title">
        <h3 id="quote-title">Request a Quotation</h3>
        <p class="lead">Tell us how to reach you and what you need. Our team will follow up with a quotation.</p>
        <?php if ($showQuoteResult && $formSuccess !== ''): ?>
            <div class="note" role="status"><?= e($formSuccess) ?></div>
        <?php elseif ($showQuoteResult && $formError !== ''): ?>
            <div class="note err" role="alert"><?= e($formError) ?></div>
        <?php endif; ?>

        <?php if (!$quoteSubmissionSucceeded): ?>
            <form method="POST" action="">
                <input type="hidden" name="send_inquiry" value="1">
                <input type="hidden" name="inquiry_source" value="product_quote">
                <input type="hidden" name="inquiry_type" value="Request a Quotation">
                <div class="two">
                    <label class="field" for="quote-name">Full Name *
                        <input id="quote-name" name="name" value="<?= e($quoteFormValue('name')) ?>" autocomplete="name" required>
                    </label>
                    <label class="field" for="quote-company">Company / Organization
                        <input id="quote-company" name="company" value="<?= e($quoteFormValue('company')) ?>" autocomplete="organization">
                    </label>
                    <label class="field" for="quote-email">Email Address *
                        <input id="quote-email" type="email" name="email" value="<?= e($quoteFormValue('email')) ?>" autocomplete="email" required>
                    </label>
                    <label class="field" for="quote-phone">Phone / Mobile
                        <input id="quote-phone" type="tel" name="phone" value="<?= e($quoteFormValue('phone')) ?>" autocomplete="tel">
                    </label>
                    <label class="field" for="quote-branch">Preferred Branch
                        <select id="quote-branch" name="branch_id">
                            <option value="" <?= $quoteFormValue('branch_id') === '' ? 'selected' : '' ?>>Any / Head Office</option>
                            <?php foreach ($branches as $branch): ?>
                                <option value="<?= (int)$branch['id'] ?>" <?= $quoteFormValue('branch_id') === (string)$branch['id'] ? 'selected' : '' ?>>
                                    <?= e($branch['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="field" for="quote-product">Product
                        <input id="quote-product" name="product_or_service" value="<?= e($quoteProduct) ?>" readonly required>
                    </label>
                </div>
                <label class="field" for="quote-message">Message / Specifications / Quantity *
                    <textarea id="quote-message" name="message" rows="4" required><?= e($quoteFormValue('message')) ?></textarea>
                </label>
                <button class="btn gold" type="submit">Submit Quotation Request</button>
                <button class="btn ghost" id="quote-cancel" type="button" onclick="closeQuoteModal()">Cancel</button>
            </form>
        <?php else: ?>
            <button class="btn ghost" id="quote-close" type="button" onclick="closeQuoteModal()">Close</button>
        <?php endif; ?>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const PRODUCTS = <?= json_encode((object)$productData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
const BRANCHES = <?= json_encode($branches, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];

let lastFocus;
function openProductModal(id) {
    const p = PRODUCTS[id];
    if (!p) return;
    $('#mCat').textContent = p.category;
    $('#mTitle').textContent = p.name;
    $('#mDesc').textContent = p.description;
    $('#mSpecs').textContent = p.specs;
    $('#mImg').hidden = !p.image;
    if (p.image) { $('#mImg').src = p.image; $('#mImg').alt = p.name; }
    lastFocus = document.activeElement;
    $('#modal').hidden = false;
    document.body.style.overflow = 'hidden';
    $('#mClose').focus();
}
function closeProductModal() { if ($('#modal').hidden) return; $('#modal').hidden = true; document.body.style.overflow = ''; lastFocus?.focus({ preventScroll: true }); }
function prefillInquiry(type, item) {
    const word = type.toLowerCase().split(' ')[0];
    const opt = [...$('#inquiry_type').options].find(o => o.value.toLowerCase().includes(word));
    if (opt) $('#inquiry_type').value = opt.value;
    if (item) $('#product_or_service').value = item;
    $('#contact').scrollIntoView();
    $('#name').focus({ preventScroll: true });
}
let quoteReturnFocus;
function openQuoteModal(product) {
    const productField = $('#quote-product');
    if (productField) productField.value = product;
    quoteReturnFocus = document.activeElement;
    $('#quote-modal').hidden = false;
    document.body.style.overflow = 'hidden';
    ($('#quote-name') || $('#quote-close')).focus();
}
function closeQuoteModal() {
    if ($('#quote-modal').hidden) return;
    $('#quote-modal').hidden = true;
    document.body.style.overflow = '';
    quoteReturnFocus?.focus({ preventScroll: true });
}
$('#mAsk').onclick = () => {
    const product = $('#mTitle').textContent.trim();
    closeProductModal();
    openQuoteModal(product);
};
$('#modal').onclick = e => { if (e.target.id === 'modal') closeProductModal(); };
$('#quote-modal').onclick = e => { if (e.target.id === 'quote-modal') closeQuoteModal(); };
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeQuoteModal();
        closeProductModal();
        $('#menu').classList.remove('open');
        $('#toggle').setAttribute('aria-expanded', 'false');
    }
    if (e.key !== 'Tab') return;
    const activeDialog = !$('#quote-modal').hidden
        ? $('#quote-modal [role="dialog"]')
        : !$('#modal').hidden ? $('#modal [role="dialog"]') : null;
    if (!activeDialog) return;
    const f = [...activeDialog.querySelectorAll('button:not(:disabled), input:not([type="hidden"]):not(:disabled), select:not(:disabled), textarea:not(:disabled)')];
    const first = f[0], last = f[f.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
});

// Menu and active link
const menu = $('#menu'), toggle = $('#toggle');
const setMenu = open => { menu.classList.toggle('open', open); toggle.setAttribute('aria-expanded', open); };
toggle.onclick = () => setMenu(!menu.classList.contains('open'));
menu.onclick = e => { if (e.target.closest('a')) setMenu(false); };
const spy = new IntersectionObserver(list => list.forEach(x => {
    if (x.isIntersecting) $$('#menu a').forEach(a => a.classList.toggle('active', a.hash === '#' + x.target.id));
}), { rootMargin: '-45% 0px -50% 0px' });
$$('section').forEach(s => spy.observe(s));

// Product filter and search
let cat = 'all';
function filterProducts() {
    const q = $('#search').value.toLowerCase().trim();
    let shown = 0;
    $$('.product').forEach(c => {
        c.hidden = !((cat === 'all' || c.dataset.cat === cat) && c.dataset.name.includes(q));
        if (!c.hidden) shown++;
    });
    $('#noProducts').hidden = shown > 0;
}
$$('.pills button').forEach(b => b.onclick = () => {
    $$('.pills button').forEach(x => x.classList.toggle('active', x === b));
    cat = b.dataset.cat;
    filterProducts();
});
$('#search').oninput = filterProducts;

if ($('#moreNews')) $('#moreNews').onclick = e => { $$('.news article').forEach(a => a.hidden = false); e.target.remove(); };

// Branch locator
let map;
const markers = [];
if (window.L) {
    map = L.map('map').setView([14.27, 120.94], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
    BRANCHES.forEach((b, i) => {
        if (!+b.lat || !+b.lng) return;
        const popup = document.createElement('div');
        popup.textContent = b.name + ', ' + b.address;
        markers[i] = L.circleMarker([+b.lat, +b.lng], { radius: 9, color: '#101B3B', fillColor: '#F5C928', fillOpacity: 1 }).addTo(map).bindPopup(popup);
    });
    const group = L.featureGroup(markers.filter(Boolean));
    if (group.getLayers().length) map.fitBounds(group.getBounds().pad(.15));
}
if (map) new ResizeObserver(() => map.invalidateSize()).observe($('#map'));
$$('.branch').forEach(el => {
    el.onclick = e => {
        if (e.target.closest('a')) return;
        $$('.branch').forEach(x => x.classList.toggle('active', x === el));
        const m = markers[el.dataset.i];
        if (m) { map.setView(m.getLatLng(), 14); m.openPopup(); $('#map').scrollIntoView({ block: 'nearest' }); }
    };
    el.onkeydown = e => { if (e.key === 'Enter' && e.target === el) el.click(); };
});
$('#branchSearch').oninput = e => {
    const q = e.target.value.toLowerCase().trim();
    $$('.branch').forEach(b => b.hidden = !b.textContent.toLowerCase().includes(q));
    $('#noBranches').hidden = $$('.branch').some(b => !b.hidden);
};
<?php if ($showQuoteResult): ?>
openQuoteModal($('#quote-modal').dataset.product);
<?php endif; ?>
</script>
</body>
</html>.
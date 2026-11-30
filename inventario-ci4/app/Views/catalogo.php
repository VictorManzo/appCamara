<?php
/** @var array $productos @var string $contacto @var bool $logueado */
$datos = array_map(static fn ($p) => $p + ['img' => $p['mini'], 'hw' => $p['esHotWheels']], $productos);
$json = json_encode(['productos' => $datos, 'contacto' => $contacto, 'fecha' => ''], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
?>
<?= view('_cabeza', ['titulo' => 'Catálogo · Juguetería PETUS']) ?>
<body style="background:#eceef1">
<div class="petus-cat" id="petusCat">
<style>
.petus-cat{--bg:#eceef1;--surface:#fff;--surface-2:#f5f6f8;--ink:#15181c;--muted:#5b636d;--line:#d6dae0;--accent:#e8550f;--blister:#1846c4;--flame:#ffb21a;--ok:#17804a;--danger:#c0352a;
  --f-display:"Barlow Condensed","Arial Narrow",system-ui,sans-serif;--f-body:"Barlow",system-ui,-apple-system,"Segoe UI",sans-serif;
  font-family:var(--f-body);color:var(--ink);background:var(--bg);font-size:16px;line-height:1.45;padding:16px max(16px,env(safe-area-inset-left,0px)) 32px;border-radius:0;max-width:1180px;margin:0 auto;display:flex;flex-direction:column;gap:16px;box-sizing:border-box}
.petus-cat *{box-sizing:border-box}
.petus-cat button,.petus-cat input{font:inherit;color:inherit}
.petus-cat [hidden]{display:none!important}
.petus-cat .hero{position:relative;overflow:hidden;border-radius:16px;background:var(--blister);color:#fff;padding:24px 20px 22px;display:flex;flex-direction:column;gap:6px}
.petus-cat .hero::after{content:"";position:absolute;right:-40px;top:0;bottom:0;width:200px;background:repeating-linear-gradient(115deg,rgba(255,255,255,.14) 0 10px,transparent 10px 22px);pointer-events:none}
.petus-cat .eyebrow{font-size:12px;font-weight:600;letter-spacing:.16em;text-transform:uppercase;opacity:.85;position:relative;z-index:1}
.petus-cat .hero h1{margin:0;font-family:var(--f-display);font-weight:700;font-size:clamp(36px,9vw,64px);line-height:.95;text-transform:uppercase;letter-spacing:.01em;color:#fff;position:relative;z-index:1}
.petus-cat .hero p{margin:4px 0 0;font-size:15px;opacity:.92;position:relative;z-index:1}
.petus-cat .count{align-self:flex-start;margin-top:6px;background:rgba(0,0,0,.25);border-radius:999px;padding:4px 12px;font-size:13px;font-weight:600;position:relative;z-index:1}
.petus-cat .fijo{display:flex;flex-direction:column;gap:8px;position:sticky;top:env(safe-area-inset-top,0px);z-index:20;background:var(--bg);padding-block:8px;margin-block:-8px;box-shadow:0 8px 8px -8px rgba(20,24,28,.18)}
.petus-cat .bar{display:flex;gap:8px}
.petus-cat .hacer{width:100%;background:#15181c;color:#fff;min-height:50px;font-size:17px}
.petus-cat .hacer.on{background:var(--surface);color:var(--ink);border:2px solid #15181c}
.petus-cat .nuevo{position:absolute;right:8px;top:8px;z-index:1;display:grid;place-items:center;width:30px;height:30px;border-radius:50%;background:#17804a;color:#fff;font-family:var(--f-display);font-weight:700;font-size:18px;border:2px solid #fff;box-shadow:0 1px 3px rgba(0,0,0,.25)}
.petus-cat .bubble[data-zoom]:not([data-zoom=""]){cursor:zoom-in}
.petus-zoom{position:fixed;inset:0;z-index:100000;background:rgba(0,0,0,.9);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;padding:max(16px,env(safe-area-inset-top,0px)) 16px max(16px,env(safe-area-inset-bottom,0px));cursor:zoom-out;font-family:"Barlow",system-ui,sans-serif}
.petus-zoom img{max-width:100%;max-height:76vh;object-fit:contain;border-radius:10px;background:#fff}
.petus-zoom p{color:#fff;margin:0;text-align:center;font-weight:600;font-size:17px}
.petus-zoom b{color:#ffb21a;font-family:"Barlow Condensed",sans-serif;font-size:26px}
.petus-zoom button{position:absolute;top:max(14px,env(safe-area-inset-top,0px));right:14px;width:44px;height:44px;border-radius:50%;border:0;background:rgba(255,255,255,.9);font-size:22px;cursor:pointer}
.petus-cat .legal{text-align:center;font-size:13px;margin:0}
.petus-cat .legal a{color:var(--muted)}
.petus-cat .inp{flex:1;min-width:0;background:var(--surface);border:1px solid var(--line);border-radius:10px;padding:12px;font-size:16px;min-height:48px}
.petus-cat .btn{appearance:none;border:1px solid transparent;border-radius:10px;padding:12px 16px;font-weight:600;font-size:16px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;line-height:1.1}
.petus-cat .btn.ghost{background:var(--surface);border-color:var(--line);color:var(--ink)}
.petus-cat .btn.primary{background:var(--accent);color:#fff}
.petus-cat .btn.outline{background:var(--surface);border:1.5px solid var(--muted);color:var(--ink)}
.petus-cat .btn.dark{background:var(--ink);color:#fff}
.petus-cat .btn:disabled{opacity:.6;cursor:default}
.petus-cat .btn:focus-visible,.petus-cat .inp:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
.petus-cat .fbadge{display:inline-grid;place-items:center;min-width:20px;height:20px;border-radius:999px;background:var(--accent);color:#fff;font-size:12px;padding:0 6px}
.petus-cat .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:12px}
.petus-cat .bl{position:relative;display:flex;flex-direction:column;background:var(--surface);border-radius:14px;overflow:hidden;border:1px solid var(--line);box-shadow:0 1px 2px rgba(20,24,28,.06),0 6px 18px rgba(20,24,28,.06)}
.petus-cat .band{display:flex;align-items:center;justify-content:space-between;gap:8px;background:var(--blister);color:#fff;padding:7px 10px;min-height:34px}
.petus-cat .band span{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;min-width:0}
.petus-cat .num{flex:none;background:var(--flame);color:#1a0d05;font-family:var(--f-display);font-weight:700;font-size:13px;border-radius:999px;padding:1px 8px}
.petus-cat .bubble{margin:10px;border-radius:18px;aspect-ratio:1/1;max-width:100%;overflow:hidden;background:repeating-linear-gradient(115deg,var(--surface-2) 0 12px,var(--bg) 12px 24px);border:2px solid var(--line);position:relative;display:grid;place-items:center}
.petus-cat .bubble img{width:100%;height:100%;object-fit:contain;display:block;padding:6px;margin:0;border:0;box-shadow:none}
.petus-cat .bubble svg{width:40%;height:40%;color:var(--muted)}
.petus-cat .own{position:absolute;left:8px;bottom:8px;z-index:1;display:grid;place-items:center;width:28px;height:28px;border-radius:50%;font-family:var(--f-display);font-weight:700;font-size:17px;line-height:1;color:#fff;border:2px solid #fff;box-shadow:0 1px 3px rgba(0,0,0,.25)}
.petus-cat .own-L{background:#c2185b}.petus-cat .own-V{background:#0f766e}
.petus-cat .off{position:absolute;left:8px;top:8px;background:var(--danger);color:#fff;font-weight:700;font-size:12px;padding:2px 8px;border-radius:999px;z-index:1}
.petus-cat .body{padding:0 12px 12px;display:flex;flex-direction:column;gap:8px;flex:1}
.petus-cat .name{font-family:var(--f-display);font-weight:700;font-size:20px;line-height:1.02;text-transform:uppercase;overflow-wrap:anywhere}
.petus-cat .meta{font-size:12px;color:var(--muted)}
.petus-cat .foot{margin-top:auto;display:flex;align-items:flex-end;justify-content:space-between;gap:8px;flex-wrap:wrap}
.petus-cat .was{color:var(--muted);text-decoration:line-through;font-size:13px;display:block}
.petus-cat .tag{display:inline-block;background:var(--flame);color:#1a0d05;font-family:var(--f-display);font-weight:700;font-size:22px;padding:2px 12px 2px 10px;transform:skewX(-10deg);border-radius:4px}
.petus-cat .tag b{display:inline-block;transform:skewX(10deg)}
.petus-cat .tag.ask{background:var(--surface-2);color:var(--muted);font-size:15px}
.petus-cat .stock{font-size:12px;font-weight:600;color:var(--ok)}
.petus-cat .more{grid-column:1/-1;justify-self:center}
.petus-cat .empty{background:var(--surface);border:1px dashed var(--line);border-radius:12px;padding:22px 16px;text-align:center;color:var(--muted)}
.petus-cat .note{text-align:center;color:var(--muted);font-size:13px;margin:0}
.petus-cat .spin{width:18px;height:18px;border-radius:50%;border:3px solid rgba(255,255,255,.4);border-top-color:#fff;animation:petusspin .8s linear infinite;flex:none}
@keyframes petusspin{to{transform:rotate(360deg)}}
.petus-sheet{position:fixed;inset:0;z-index:99999;background:rgba(10,12,14,.55);display:flex;align-items:flex-end;justify-content:center;font-family:"Barlow",system-ui,sans-serif;color:#15181c}
.petus-sheet[hidden]{display:none!important}
.petus-sheet .panel{background:#fff;width:100%;max-width:560px;max-height:92%;overflow:auto;border-radius:18px 18px 0 0;padding:12px 20px calc(20px + env(safe-area-inset-bottom,0px));display:flex;flex-direction:column;gap:8px}
.petus-sheet .grab{width:120px;height:4px;border-radius:9px;background:#15181c;align-self:center;opacity:.8}
.petus-sheet .head{display:flex;justify-content:flex-end}
.petus-sheet .x{width:44px;height:44px;border-radius:50%;border:0;background:#f0f1f3;font-size:22px;cursor:pointer}
.petus-sheet h3{font-size:22px;font-weight:600;margin:4px 0;font-family:inherit;color:#15181c}
.petus-sheet .opt{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 0;font-size:18px;cursor:pointer;margin:0}
.petus-sheet .opt input{width:24px;height:24px;accent-color:#15181c;margin:0;flex:none}
.petus-sheet .opt small{color:#5b636d;font-size:13px}
.petus-sheet hr{border:0;border-top:1px solid #d6dae0;margin:6px 0}
.petus-sheet .foot{display:grid;grid-template-columns:1fr 1fr;gap:12px;padding-top:10px}
.petus-sheet .btn{appearance:none;border-radius:10px;padding:12px 16px;font-weight:600;font-size:17px;cursor:pointer;min-height:52px;font-family:inherit}
.petus-sheet .outline{background:#fff;border:1.5px solid #5b636d;color:#15181c}
.petus-sheet .dark{background:#15181c;color:#fff;border:0}
.petus-cat .buy{margin-top:4px}
.petus-cat .add{width:100%;background:var(--accent);color:#fff;min-height:42px;font-size:15px}
.petus-cat .qbox{display:flex;align-items:center;justify-content:space-between;border:2px solid var(--accent);border-radius:10px;overflow:hidden;background:var(--surface)}
.petus-cat .qbox button{width:44px;height:40px;border:0;background:var(--accent);color:#fff;font-size:22px;font-weight:700;cursor:pointer}
.petus-cat .qbox span{font-family:var(--f-display);font-weight:700;font-size:20px}
.petus-cat{padding-bottom:110px}
.petus-cartbar{position:fixed;left:0;right:0;bottom:0;z-index:9999;padding:10px max(16px,env(safe-area-inset-left,0px)) calc(10px + env(safe-area-inset-bottom,0px));background:linear-gradient(rgba(236,238,241,0),#eceef1 30%);display:flex;justify-content:center;font-family:"Barlow",system-ui,sans-serif}
.petus-cartbar[hidden]{display:none!important}
.petus-cartbar button{width:100%;max-width:560px;display:flex;align-items:center;justify-content:space-between;gap:10px;background:#15181c;color:#fff;border:0;border-radius:14px;padding:14px 18px;font:600 17px "Barlow",system-ui,sans-serif;cursor:pointer;box-shadow:0 8px 24px rgba(0,0,0,.25)}
.petus-cartbar b{font-family:"Barlow Condensed","Arial Narrow",sans-serif;font-size:24px;color:#ffb21a}
.petus-cartbar .n{display:inline-grid;place-items:center;min-width:26px;height:26px;border-radius:999px;background:#e8550f;font-size:14px;margin-right:8px}
.petus-sheet .prow{display:grid;grid-template-columns:52px 1fr auto;gap:10px;align-items:center;padding:10px 0;border-top:1px solid #d6dae0}
.petus-sheet .prow img,.petus-sheet .prow .ph{width:52px;height:52px;border-radius:8px;object-fit:contain;background:#f5f6f8}
.petus-sheet .pname{font-weight:600;line-height:1.2;overflow-wrap:anywhere}
.petus-sheet .pline{display:flex;align-items:center;gap:8px;margin-top:6px;color:#5b636d;font-size:14px;flex-wrap:wrap}
.petus-sheet .mini{display:flex;border:1px solid #d6dae0;border-radius:8px;overflow:hidden}
.petus-sheet .mini button{width:34px;height:32px;border:0;background:#f5f6f8;font-size:18px;cursor:pointer}
.petus-sheet .mini span{min-width:30px;display:grid;place-items:center;font-weight:700}
.petus-sheet .psub{text-align:right;font:700 18px "Barlow Condensed",sans-serif;display:flex;flex-direction:column;align-items:flex-end;gap:4px}
.petus-sheet .quitar{border:0;background:none;color:#5b636d;text-decoration:underline;font-size:13px;cursor:pointer;padding:2px}
.petus-sheet .ptotal{display:flex;justify-content:space-between;align-items:baseline;border-top:2px dashed #d6dae0;padding-top:10px}
.petus-sheet .ptotal b{font:700 30px "Barlow Condensed",sans-serif;color:#e8550f}
.petus-sheet label.f{display:flex;flex-direction:column;gap:4px;font-size:13px;font-weight:600;color:#5b636d;text-transform:uppercase;letter-spacing:.05em}
.petus-sheet .inp{border:1px solid #d6dae0;border-radius:10px;padding:12px;font:16px "Barlow",system-ui,sans-serif;color:#15181c;text-transform:none;letter-spacing:0;font-weight:400}
.petus-sheet .orange{background:#e8550f;color:#fff;border:0}
.petus-sheet .wa{background:#1f9d55;color:#fff;border:0;text-decoration:none;display:flex;align-items:center;justify-content:center}
.petus-sheet .block{width:100%}
.petus-sheet .msg{background:#fdf1dc;color:#7a4a05;border:1px solid #efc77d;border-radius:10px;padding:10px 12px;font-size:14px}
.petus-sheet .acepto{display:flex;gap:10px;align-items:flex-start;font-size:14px;line-height:1.35;color:#15181c;cursor:pointer;background:#f5f6f8;border-radius:10px;padding:10px 12px}
.petus-sheet .acepto input{width:22px;height:22px;flex:none;margin:0;accent-color:#e8550f}
.petus-sheet .acepto a{color:#1846c4}
.petus-sheet .orange:disabled{opacity:.45;cursor:not-allowed}
.petus-sheet .hp{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}
.petus-sheet .monto{font:700 34px "Barlow Condensed",sans-serif;margin:0}
.petus-sheet p{margin:0;line-height:1.4}
@media (max-width:420px){.petus-cat .grid{grid-template-columns:1fr 1fr;gap:10px}.petus-cat .name{font-size:17px}.petus-cat .tag{font-size:19px}}
</style>
  <header class="hero">
    <span class="eyebrow">Catálogo</span>
    <h1>Juguetería PETUS</h1>
    <p class="contacto" hidden></p>
    <span class="count"></span>
  </header>
  <div class="fijo">
  <button class="btn hacer" type="button" aria-pressed="false">Hacer pedido</button>
  <div class="bar">
    <input class="inp q" type="search" placeholder="Buscar modelo, serie o color" aria-label="Buscar en el catálogo" autocomplete="off">
    <button class="btn ghost filt" type="button" aria-label="Ordenar y filtrar"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>Filtros <span class="fbadge" hidden></span></button>
  </div>
  </div>
  <button class="btn primary pdf" type="button">Descargar catálogo en PDF</button>
  <div class="grid"></div>
  <div class="empty" hidden>Por ahora no hay productos disponibles.</div>
  <p class="note"></p>
  <p class="legal"><a href="<?= site_url('aviso-de-privacidad') ?>">Aviso de privacidad</a></p>
  <script type="application/json" class="petus-data"><?= $json ?></script>
</div>
<div class="petus-cartbar" id="petusCartbar" hidden><button type="button"><span><span class="n"></span>Ver mi pedido</span><b></b></button></div>
<div class="petus-sheet" id="petusSheet" hidden><div class="panel" role="dialog" aria-modal="true" aria-label="Ordenar y filtrar"></div></div>
<script>
(function(){
  var root = document.getElementById('petusCat'); if(!root) return;
  var D = JSON.parse(root.querySelector('.petus-data').textContent);
  var P = D.productos || [];
  var $ = function(s){ return root.querySelector(s); };
  var MXN = new Intl.NumberFormat('es-MX',{style:'currency',currency:'MXN',minimumFractionDigits:0,maximumFractionDigits:2});
  var CAR = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true"><path d="M3 15v-3l2-1 2-4h8l3 4 3 1v3h-2"/><circle cx="7" cy="16" r="2"/><circle cx="17" cy="16" r="2"/><path d="M9 16h6"/></svg>';
  var PAGE = 36, limite = PAGE, orden = '', rangos = [];
  var MES = 30 * 24 * 3600 * 1000;
  function esNuevo(p){ return p.creado && (Date.now() - p.creado) < MES; }
  function esc(s){ return String(s == null ? '' : s).replace(/[&<>"']/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
  function norm(s){ return String(s == null ? '' : s).toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g,'').replace(/[^a-z0-9]+/g,' ').trim(); }
  function precio(p){ return (p.precio > 0) ? p.precio : null; }
  function antes(p){ return (p.precioAntes > 0 && precio(p) != null && p.precioAntes > p.precio) ? p.precioAntes : null; }
  function desc(p){ var a = antes(p); return a ? Math.round((1 - p.precio / a) * 100) : 0; }
  function fmt(v){ return MXN.format(v); }
  function score(p, q){
    var nq = norm(q), name = norm(p.nombre), hay = name + ' ' + norm(p.serie) + ' ' + norm(p.color);
    if(name === nq) return 3; if(name.indexOf(nq) === 0) return 2.5; if(hay.indexOf(nq) >= 0) return 2;
    var toks = nq.split(' '), words = hay.split(' '), hit = 0;
    toks.forEach(function(t){ if(words.some(function(w){ return w.indexOf(t) === 0 || (t.length > 3 && w.indexOf(t) >= 0); })) hit++; });
    return hit / toks.length;
  }
  function lista(){
    var q = $('.q').value.trim(), l;
    if(q){ l = P.map(function(p){ return [p, score(p,q)]; }).filter(function(x){ return x[1] >= .6; }).sort(function(a,b){ return b[1]-a[1]; }).map(function(x){ return x[0]; }); }
    else l = P.slice();
    if(rangos.length){ l = l.filter(function(p){ var v = precio(p); return v != null && rangos.some(function(k){ var r = k.split('-').map(Number); return v >= r[0] && v <= r[1]; }); }); }
    var pv = function(p){ var v = precio(p); return v == null ? Infinity : v; };
    if(orden === 'nuevo'){ l = l.filter(esNuevo); l.sort(function(a,b){ return b.creado - a.creado; }); }
    else if(orden === 'bajo') l.sort(function(a,b){ return pv(a) - pv(b); });
    else if(orden === 'alto') l.sort(function(a,b){ return (precio(b)||-1) - (precio(a)||-1); });
    else if(!q) l.sort(function(a,b){ return b.creado - a.creado; });
    return l;
  }
  function card(p){
    var pr = precio(p), off = desc(p), st = p.cantidad;
    return '<article class="bl"><div class="band"><span>' + esc(p.serie || (p.hw ? 'Hot Wheels' : 'Coleccionable')) + '</span>' + (p.numero ? '<span class="num">' + esc(p.numero) + '</span>' : '') + '</div>' +
      '<div class="bubble" data-zoom="' + esc(p.foto || p.img || '') + '" data-zname="' + esc(p.nombre) + '" data-zprecio="' + (pr != null ? esc(fmt(pr)) : '') + '">' + (off ? '<span class="off">-' + off + '%</span>' : '') + (esNuevo(p) ? '<span class="nuevo" title="Nuevo">N</span>' : '') + (p.img ? '<img src="' + esc(p.img) + '" alt="' + esc(p.nombre) + '" loading="lazy" decoding="async" width="420" height="420">' : CAR) + '</div>' +
      '<div class="body"><div class="name">' + esc(p.nombre) + '</div>' + ([p.color, p.anio].filter(Boolean).length ? '<div class="meta">' + [p.color, p.anio].filter(Boolean).map(esc).join(' · ') + '</div>' : '') +
      '<div class="foot">' + (pr != null ? '<span>' + (antes(p) ? '<span class="was">' + fmt(antes(p)) + '</span>' : '') + '<span class="tag"><b>' + fmt(pr) + '</b></span></span>' : '<span class="tag ask"><b>Precio a consultar</b></span>') +
      '<span class="stock">' + (st === 1 ? 'Última pieza' : st + ' disponibles') + '</span></div>' +
      (modoPedido ? '<div class="buy" data-id="' + p.id + '">' + botonCompra(p) + '</div>' : '') + '</div></article>';
  }
  var obs = ('IntersectionObserver' in window) ? new IntersectionObserver(function(es){ es.forEach(function(e){ if(e.isIntersecting){ obs.unobserve(e.target); limite += PAGE; render(); } }); }, {rootMargin:'400px'}) : null;
  function render(){
    var l = lista(), total = l.length, vis = l.slice(0, limite);
    var nf = (orden ? 1 : 0) + rangos.length, b = $('.fbadge');
    b.hidden = !nf; b.textContent = nf;
    $('.grid').innerHTML = vis.map(card).join('') + (total > vis.length ? '<button class="btn ghost more" type="button">Ver más (' + (total - vis.length) + ')</button>' : '') || (P.length ? '<p class="note">Nada coincide con la búsqueda o los filtros.</p>' : '');
    var m = $('.more'); if(m){ m.onclick = function(){ limite += PAGE; render(); }; if(obs) obs.observe(m); }
  }
  var sheet = document.getElementById('petusSheet'); document.body.appendChild(sheet);
  // ---------- pedido (lista de compras) ----------
  var CSRF_H = document.querySelector('meta[name="csrf-header"]').content, CSRF_T = document.querySelector('meta[name="csrf-token"]').content;
  var BASE = <?= json_encode(rtrim(site_url(), '/') . '/') ?>;
  var carrito = {};
  try{ carrito = JSON.parse(localStorage.getItem('petusPedido') || '{}') || {}; }catch(e){ carrito = {}; }
  function porId(id){ id = Number(id); for(var i = 0; i < P.length; i++){ if(P[i].id === id) return P[i]; } return null; }
  function limpiarCarrito(){ Object.keys(carrito).forEach(function(id){ var p = porId(id); if(!p) delete carrito[id]; else carrito[id] = Math.min(carrito[id], p.cantidad); }); }
  function guardar(){ try{ localStorage.setItem('petusPedido', JSON.stringify(carrito)); }catch(e){} }
  function botonCompra(p){
    var n = carrito[p.id] || 0;
    if(!n) return '<button class="btn add" type="button" data-act="add">Agregar al pedido</button>';
    return '<div class="qbox"><button type="button" data-act="menos" aria-label="Quitar uno">−</button><span>' + n + '</span><button type="button" data-act="mas" aria-label="Agregar otro"' + (n >= p.cantidad ? ' disabled style="opacity:.4"' : '') + '>+</button></div>';
  }
  function resumen(){
    var piezas = 0, total = 0, sinPrecio = 0;
    Object.keys(carrito).forEach(function(id){ var p = porId(id), n = carrito[id]; if(!p) return; piezas += n; if(precio(p) != null) total += precio(p) * n; else sinPrecio++; });
    return { piezas: piezas, total: total, sinPrecio: sinPrecio };
  }
  var bar = document.getElementById('petusCartbar'); document.body.appendChild(bar);
  var modoPedido = false;
  function ponerModo(on){
    modoPedido = on;
    var h = $('.hacer');
    h.classList.toggle('on', on); h.setAttribute('aria-pressed', on ? 'true' : 'false');
    h.textContent = on ? 'Listo, dejar de agregar' : 'Hacer pedido';
    render();
  }
  $('.hacer').onclick = function(){ ponerModo(!modoPedido); };
  function pintarBarra(){
    var r = resumen();
    bar.hidden = !r.piezas;
    bar.querySelector('.n').textContent = r.piezas;
    bar.querySelector('b').textContent = fmt(r.total) + (r.sinPrecio ? ' +' : '');
  }
  function cambiar(id, d){
    var p = porId(id); if(!p) return;
    var n = Math.max(0, Math.min(p.cantidad, (carrito[id] || 0) + d));
    if(n) carrito[id] = n; else delete carrito[id];
    guardar(); pintarBarra();
    var box = root.querySelector('.buy[data-id="' + id + '"]'); if(box) box.innerHTML = botonCompra(p);
  }
  root.querySelector('.grid').addEventListener('click', function(e){
    var z = e.target.closest('[data-zoom]');
    if(z && z.dataset.zoom){
      var box = document.createElement('div'); box.className = 'petus-zoom'; box.setAttribute('role', 'dialog'); box.setAttribute('aria-label', 'Foto del producto');
      box.innerHTML = '<button type="button" aria-label="Cerrar">✕</button><img src="' + esc(z.dataset.zoom) + '" alt=""><p>' + esc(z.dataset.zname) + '</p>' + (z.dataset.zprecio ? '<b>' + esc(z.dataset.zprecio) + '</b>' : '');
      var fuera = function(){ box.remove(); document.removeEventListener('keydown', tecla); };
      var tecla = function(ev){ if(ev.key === 'Escape') fuera(); };
      box.onclick = fuera; document.addEventListener('keydown', tecla); document.body.appendChild(box);
      return;
    }
    var b = e.target.closest('[data-act]'); if(!b) return;
    var id = b.closest('.buy').dataset.id;
    cambiar(id, b.dataset.act === 'menos' ? -1 : 1);
  });
  bar.querySelector('button').onclick = function(){ abrirPedido(); };

  var datosCliente = {};
  try{ datosCliente = JSON.parse(localStorage.getItem('petusCliente') || '{}') || {}; }catch(e){}
  function abrirHoja(html){ var panel = sheet.querySelector('.panel'); panel.setAttribute('aria-label', 'Mi pedido'); panel.innerHTML = '<div class="grab"></div>' + html; sheet.hidden = false; document.documentElement.style.overflow = 'hidden'; return panel; }
  function abrirPedido(){
    limpiarCarrito();
    var ids = Object.keys(carrito), r = resumen();
    if(!ids.length){ cerrar(); pintarBarra(); return; }
    var panel = abrirHoja('<div class="head"><button class="x" type="button" aria-label="Cerrar">✕</button></div><h3>Mi pedido</h3>' +
      ids.map(function(id){ var p = porId(id), n = carrito[id], pr = precio(p);
        return '<div class="prow" data-id="' + p.id + '">' + (p.img ? '<img src="' + esc(p.img) + '" alt="">' : '<div class="ph"></div>') +
          '<div><div class="pname">' + esc(p.nombre) + '</div><div class="pline"><div class="mini"><button type="button" data-d="-1" aria-label="Menos">−</button><span>' + n + '</span><button type="button" data-d="1" aria-label="Más">+</button></div><span>× ' + (pr != null ? fmt(pr) : 'precio a consultar') + '</span></div></div>' +
          '<div class="psub">' + (pr != null ? fmt(pr * n) : '—') + '<button type="button" class="quitar" data-quitar>Quitar</button></div></div>'; }).join('') +
      '<div class="ptotal"><span>Total del pedido (' + r.piezas + ' pieza' + (r.piezas === 1 ? '' : 's') + ')</span><b>' + fmt(r.total) + '</b></div>' +
      (r.sinPrecio ? '<p style="color:#5b636d;font-size:14px">' + r.sinPrecio + ' producto(s) con precio a consultar: te confirmamos el precio.</p>' : '') +
      '<hr><label class="f">Tu nombre<input class="inp" id="pNombre" autocomplete="name" value="' + esc(datosCliente.nombre || '') + '"></label>' +
      '<label class="f">Teléfono o WhatsApp<input class="inp" id="pTel" type="tel" autocomplete="tel" inputmode="tel" value="' + esc(datosCliente.tel || '') + '"></label>' +
      '<label class="f">Nota (opcional)<input class="inp" id="pNota" placeholder="Ej. entrega en el centro, pago en efectivo"></label>' +
      '<label class="acepto"><input type="checkbox" id="pAviso"' + (datosCliente.aviso ? ' checked' : '') + '><span>He leído y acepto el <a href="' + BASE + 'aviso-de-privacidad" target="_blank" rel="noopener">Aviso de privacidad</a>. Usaremos tu nombre y teléfono solo para atender este pedido.</span></label>' +
      '<div class="hp" aria-hidden="true"><label>No llenar<input id="pSitio" tabindex="-1" autocomplete="off"></label></div>' +
      '<p class="msg" id="pMsg" hidden></p>' +
      '<div class="foot"><button class="btn outline" type="button" id="pSeguir">Seguir viendo</button><button class="btn orange" type="button" id="pEnviar">Enviar pedido</button></div>');
    panel.querySelector('.x').onclick = cerrar;
    panel.querySelector('#pSeguir').onclick = cerrar;
    panel.querySelectorAll('.prow').forEach(function(row){
      var id = row.dataset.id;
      row.querySelectorAll('[data-d]').forEach(function(b){ b.onclick = function(){ guardarCliente(); cambiar(id, Number(b.dataset.d)); abrirPedido(); }; });
      row.querySelector('[data-quitar]').onclick = function(){ guardarCliente(); cambiar(id, -999); abrirPedido(); };
    });
    var chk = panel.querySelector('#pAviso'), env = panel.querySelector('#pEnviar');
    env.disabled = !chk.checked;
    chk.onchange = function(){ env.disabled = !chk.checked; datosCliente.aviso = chk.checked; };
    panel.querySelector('#pEnviar').onclick = function(){
      guardarCliente();
      var msg = panel.querySelector('#pMsg');
      if(!chk.checked){ msg.hidden = false; msg.textContent = 'Para enviar tu pedido acepta el Aviso de privacidad.'; return; }
      if(!datosCliente.nombre || (datosCliente.tel || '').replace(/\D/g, '').length < 8){ msg.hidden = false; msg.textContent = 'Escribe tu nombre y un teléfono para poder contactarte.'; return; }
      confirmar(panel.querySelector('#pNota').value.trim(), panel.querySelector('#pSitio').value);
    };
  }
  function guardarCliente(){
    var n = document.getElementById('pNombre'), t = document.getElementById('pTel');
    var av = document.getElementById('pAviso');
    if(n) datosCliente = { nombre: n.value.trim(), tel: t.value.trim(), aviso: av ? av.checked : !!datosCliente.aviso };
    try{ localStorage.setItem('petusCliente', JSON.stringify(datosCliente)); }catch(e){}
  }
  function confirmar(nota, sitio){
    var r = resumen();
    var panel = abrirHoja('<h3>¿Enviar tu pedido?</h3><p>' + r.piezas + ' pieza' + (r.piezas === 1 ? '' : 's') + ' por</p><p class="monto">' + fmt(r.total) + (r.sinPrecio ? ' <small style="font-size:16px">+ precio a consultar</small>' : '') + '</p>' +
      '<p>A nombre de <b>' + esc(datosCliente.nombre) + '</b>, teléfono <b>' + esc(datosCliente.tel) + '</b>. Te contactaremos para confirmar disponibilidad, pago y entrega.</p>' +
      '<p class="msg" id="cMsg" hidden></p>' +
      '<div class="foot"><button class="btn outline" type="button" id="cNo">No, revisar</button><button class="btn orange" type="button" id="cSi">Sí, enviar pedido</button></div>');
    panel.querySelector('#cNo').onclick = abrirPedido;
    panel.querySelector('#cSi').onclick = function(){
      var btn = this; btn.disabled = true; btn.textContent = 'Enviando…';
      var enviarPedido = function(reintento){
      var h = { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }; h[CSRF_H] = CSRF_T;
      return fetch(BASE + 'pedido', { method: 'POST', credentials: 'same-origin', headers: h, body: JSON.stringify({
        cliente: datosCliente.nombre, telefono: datosCliente.tel, nota: nota, sitio_web: sitio, acepta_aviso: !!datosCliente.aviso,
        items: Object.keys(carrito).map(function(id){ return { id: Number(id), cantidad: carrito[id] }; }) }) })
      .then(function(res){
        // 403 sin JSON = permiso de seguridad vencido (página abierta mucho tiempo): se renueva y se reintenta
        if(res.status === 403 && !reintento){
          return res.text().then(function(t){
            if(/wordfence/i.test(t)) throw { error: 'El sitio bloqueó el envío por seguridad. Intenta de nuevo o contáctanos por WhatsApp.' };
            return fetch(BASE + 'csrf', { credentials: 'same-origin', cache: 'no-store' }).then(function(r){ return r.json(); })
              .then(function(j){ CSRF_T = j.token; return enviarPedido(true); });
          });
        }
        return res.json().then(function(j){ if(!res.ok) throw j; return j; });
      });
      };
      enviarPedido(false)
      .then(function(j){
        carrito = {}; guardar(); pintarBarra(); render();
        var panel2 = abrirHoja('<h3>¡Pedido enviado!</h3><p>Tu número de pedido es</p><p class="monto">' + esc(j.codigo) + '</p>' +
          '<p>Total: <b>' + fmt(j.total || 0) + '</b>' + (j.sinPrecio ? ' + precio a consultar' : '') + '. Ya nos llegó tu pedido; te contactaremos pronto.</p>' +
          (j.whatsapp ? '<a class="btn wa block" href="' + esc(j.whatsapp) + '" target="_blank" rel="noopener">Enviar también por WhatsApp</a>' : '') +
          '<button class="btn dark block" type="button" id="okFin">Listo</button>');
        panel2.querySelector('#okFin').onclick = cerrar;
      })
      .catch(function(err){
        btn.disabled = false; btn.textContent = 'Sí, enviar pedido';
        var m = panel.querySelector('#cMsg'); m.hidden = false; m.textContent = (err && err.error) || 'No se pudo enviar. Revisa tu internet e intenta de nuevo.';
      });
    };
  }

  // portada
  $('.count').textContent = P.length + ' modelo' + (P.length === 1 ? '' : 's') + ' disponible' + (P.length === 1 ? '' : 's');
  if(D.contacto){ var c = $('.contacto'); c.hidden = false; c.textContent = D.contacto; }
  $('.empty').hidden = P.length > 0;
  $('.note').textContent = 'Precios en pesos mexicanos (MXN).' + (D.fecha ? ' Actualizado el ' + D.fecha + '.' : '');
  $('.q').addEventListener('input', function(){ limite = PAGE; render(); });
  // hoja de ordenar y filtrar
  function rangosPrecio(){
    var ps = P.map(precio).filter(function(v){ return v != null; }).sort(function(a,b){ return a-b; });
    var uniq = ps.filter(function(v,i){ return ps.indexOf(v) === i; }); if(uniq.length < 2) return [];
    var groups = [], cur = null, acc = 0, step = ps.length / 3;
    uniq.forEach(function(v){ if(!cur) cur = {min:v,max:v}; cur.max = v; acc += ps.filter(function(x){ return x === v; }).length; if(groups.length < 2 && acc >= step * (groups.length + 1)){ groups.push(cur); cur = null; } });
    if(cur) groups.push(cur);
    return groups.map(function(g){ return { key: g.min + '-' + g.max, label: g.min === g.max ? fmt(g.min) : fmt(g.min) + ' - ' + fmt(g.max), n: ps.filter(function(v){ return v >= g.min && v <= g.max; }).length }; });
  }
  var ORD = [['nuevo','Lo más nuevo'],['bajo','Precio más bajo'],['alto','Precio más alto']];
  function cerrar(){ sheet.hidden = true; document.documentElement.style.overflow = ''; }
  function abrir(){
    var rs = rangosPrecio(), panel = sheet.querySelector('.panel');
    panel.innerHTML = '<div class="grab"></div><div class="head"><button class="x" type="button" aria-label="Cerrar">✕</button></div>' +
      '<h3>Ordenar productos por</h3>' + ORD.map(function(o){ return '<label class="opt"><span>' + o[1] + '</span><input type="radio" name="petusOrden" value="' + o[0] + '"' + (orden === o[0] ? ' checked' : '') + '></label>'; }).join('') +
      '<hr><h3>Filtrar por precio</h3>' + (rs.length ? rs.map(function(r){ return '<label class="opt"><span>' + r.label + ' <small>(' + r.n + ')</small></span><input type="checkbox" name="petusRango" value="' + r.key + '"' + (rangos.indexOf(r.key) >= 0 ? ' checked' : '') + '></label>'; }).join('') : '<p>Sin precios para filtrar.</p>') +
      '<div class="foot"><button class="btn outline limpiar" type="button">Limpiar filtros</button><button class="btn dark aplicar" type="button">Filtrar</button></div>';
    sheet.hidden = false; document.documentElement.style.overflow = 'hidden';
    panel.querySelector('.x').onclick = cerrar;
    panel.querySelector('.limpiar').onclick = function(){ orden = ''; rangos = []; limite = PAGE; cerrar(); render(); };
    panel.querySelector('.aplicar').onclick = function(){
      var o = panel.querySelector('input[name="petusOrden"]:checked'); orden = o ? o.value : '';
      rangos = Array.prototype.map.call(panel.querySelectorAll('input[name="petusRango"]:checked'), function(i){ return i.value; });
      limite = PAGE; cerrar(); render(); root.scrollIntoView({behavior:'smooth', block:'start'});
    };
  }
  sheet.addEventListener('click', function(e){ if(e.target === sheet) cerrar(); });
  document.addEventListener('keydown', function(e){ if(e.key === 'Escape' && !sheet.hidden) cerrar(); });
  $('.filt').onclick = abrir;
  // PDF
  function cargar(src){ return new Promise(function(ok, ko){ var t = document.createElement('script'); t.src = src; t.onload = ok; t.onerror = ko; document.head.appendChild(t); }); }
  function latin(t){ return String(t == null ? '' : t).replace(/[‘’]/g,"'").replace(/[“”]/g,'"').replace(/[–—]/g,'-').replace(/…/g,'...').replace(/[^\x00-\xFF]/g,''); }
  function imagen(url){
    return new Promise(function(ok){
      if(!url) return ok(null);
      var im = new Image(); im.crossOrigin = 'anonymous';
      im.onload = function(){ var k = Math.min(1, 360 / Math.max(im.naturalWidth, im.naturalHeight)); var cv = document.createElement('canvas'); cv.width = Math.round(im.naturalWidth*k); cv.height = Math.round(im.naturalHeight*k); var g = cv.getContext('2d'); g.fillStyle = '#fff'; g.fillRect(0,0,cv.width,cv.height); g.drawImage(im,0,0,cv.width,cv.height); try{ ok({url: cv.toDataURL('image/jpeg',.78), w: cv.width, h: cv.height}); }catch(e){ ok(null); } };
      im.onerror = function(){ ok(null); }; im.src = url;
    });
  }
  var haciendo = false;
  $('.pdf').onclick = function(){
    if(haciendo) return; var btn = $('.pdf'), list = lista(); if(!list.length) return;
    haciendo = true; btn.disabled = true;
    var label = function(t){ btn.innerHTML = '<span class="spin"></span> ' + t; };
    label('Preparando PDF…');
    (window.jspdf ? Promise.resolve() : cargar('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js')).then(function(){
      var imgs = new Array(list.length), i = 0, hechos = 0;
      function worker(){ if(i >= list.length) return Promise.resolve(); var k = i++; return imagen(list[k].img).then(function(r){ imgs[k] = r; hechos++; if(hechos % 5 === 0) label('Preparando fotos ' + hechos + '/' + list.length + '…'); return worker(); }); }
      return Promise.all([worker(),worker(),worker(),worker(),worker(),worker()]).then(function(){ return imgs; });
    }).then(function(imgs){
      label('Armando PDF…');
      var doc = new window.jspdf.jsPDF({unit:'mm', format:'letter'});
      var W = 215.9, H = 279.4, M = 12, G = 5, COLS = 3, cw = (W - 2*M - (COLS-1)*G) / COLS, ch = 79, imgH = 45;
      var BLUE = [24,70,196], FLAME = [255,178,26], INK = [21,24,28], MUTED = [91,99,109], LINE = [214,218,224], OK = [23,128,74];
      var hasC = !!D.contacto, CH = hasC ? 58 : 50, L = M + 10;
      doc.setFillColor.apply(doc, BLUE); doc.roundedRect(M, M, W - 2*M, CH, 5, 5, 'F');
      doc.setDrawColor(70,110,215); doc.setLineWidth(3.2);
      for(var sx = W - M - 58; sx < W - M + 30; sx += 9){ var x1 = Math.max(sx, W - M - 58), x2 = Math.min(sx + 30, W - M - 7); if(x2 > x1) doc.line(x1, M + CH - 1 - (x1 - sx) * (CH - 2) / 30, x2, M + CH - 1 - (x2 - sx) * (CH - 2) / 30); }
      doc.setLineWidth(.2);
      doc.setTextColor(214,224,250); doc.setFont('helvetica','bold'); doc.setFontSize(10); doc.setCharSpace(1.6); doc.text('CATÁLOGO', L, M + 11); doc.setCharSpace(0);
      var ty = M + 28; doc.setTextColor(255,255,255); doc.setFontSize(34); doc.text('JUGUETERÍA PETUS', L, ty); ty += 10;
      if(hasC){ doc.setFont('helvetica','normal'); doc.setFontSize(10.5); doc.text(doc.splitTextToSize(latin(D.contacto), W - 2*M - 70).slice(0,1), L, ty); ty += 5.5; }
      var pill = list.length + ' modelo' + (list.length === 1 ? '' : 's') + ' disponible' + (list.length === 1 ? '' : 's');
      doc.setFont('helvetica','bold'); doc.setFontSize(11); var pw2 = doc.getTextWidth(pill) + 12;
      doc.setFillColor(18,52,150); doc.roundedRect(L, ty - 1, pw2, 9, 4.5, 4.5, 'F'); doc.setTextColor(255,255,255); doc.text(pill, L + 6, ty + 5.1);
      doc.setFont('helvetica','normal'); doc.setFontSize(8.5); doc.setTextColor.apply(doc, MUTED);
      doc.text(latin('Actualizado el ' + new Intl.DateTimeFormat('es-MX',{day:'numeric',month:'long',year:'numeric'}).format(new Date())), W - M, M + CH + 6, {align:'right'});
      var y = M + CH + 11, col = 0, page = 1;
      var footer = function(){ doc.setFont('helvetica','normal'); doc.setFontSize(8); doc.setTextColor.apply(doc, MUTED); doc.text('Precios en pesos mexicanos (MXN) · Página ' + page, W/2, H - 6, {align:'center'}); };
      list.forEach(function(p, idx){
        if(y + ch > H - 12){ footer(); doc.addPage(); page++; y = M; col = 0; }
        var x = M + col * (cw + G);
        doc.setDrawColor.apply(doc, LINE); doc.setFillColor(255,255,255); doc.roundedRect(x, y, cw, ch, 3, 3, 'FD');
        doc.setFillColor.apply(doc, BLUE); doc.roundedRect(x, y, cw, 8, 3, 3, 'F'); doc.rect(x, y + 4, cw, 4, 'F');
        doc.setTextColor(255,255,255); doc.setFont('helvetica','bold'); doc.setFontSize(6.5);
        var num = latin(p.numero || ''), serie = latin(p.serie || (p.hw ? 'Hot Wheels' : 'Coleccionable')).toUpperCase();
        var maxS = cw - 6 - (num ? doc.getTextWidth(num) + 7 : 0); while(serie.length > 3 && doc.getTextWidth(serie) > maxS) serie = serie.slice(0, -2);
        doc.text(serie, x + 3, y + 5.3);
        if(num){ var nw = doc.getTextWidth(num) + 4; doc.setFillColor.apply(doc, FLAME); doc.roundedRect(x + cw - nw - 2.5, y + 1.8, nw, 4.4, 2.2, 2.2, 'F'); doc.setTextColor.apply(doc, INK); doc.text(num, x + cw - nw/2 - 2.5, y + 5, {align:'center'}); }
        var bx = x + 3, by = y + 10.5, bw = cw - 6;
        doc.setFillColor(245,246,248); doc.roundedRect(bx, by, bw, imgH, 3, 3, 'F');
        var im = imgs[idx]; if(im){ var k = Math.min((bw - 3) / im.w, (imgH - 3) / im.h), iw = im.w * k, ih = im.h * k; doc.addImage(im.url, 'JPEG', bx + (bw - iw)/2, by + (imgH - ih)/2, iw, ih, undefined, 'FAST'); }
        if(esNuevo(p)){ doc.setFillColor(23,128,74); doc.circle(bx + bw - 4.5, by + 4.5, 3.4, 'F'); doc.setTextColor(255,255,255); doc.setFont('helvetica','bold'); doc.setFontSize(9); doc.text('N', bx + bw - 4.5, by + 5.7, {align:'center'}); }
        var off = desc(p); if(off){ doc.setFillColor(192,53,42); doc.roundedRect(bx + 1.5, by + 1.5, 13, 5, 2.5, 2.5, 'F'); doc.setTextColor(255,255,255); doc.setFontSize(7); doc.text('-' + off + '%', bx + 8, by + 5, {align:'center'}); }
        doc.setTextColor.apply(doc, INK); doc.setFont('helvetica','bold'); doc.setFontSize(9.5);
        doc.text(doc.splitTextToSize(latin(p.nombre).toUpperCase(), cw - 6).slice(0, 2), x + 3, by + imgH + 5.5);
        var py = y + ch - 6, pr = precio(p); doc.setFontSize(12);
        var ptxt = pr != null ? latin(fmt(pr)) : 'Precio a consultar'; if(pr == null) doc.setFontSize(8);
        var pw = doc.getTextWidth(ptxt) + 6; doc.setFillColor.apply(doc, pr != null ? FLAME : [235,237,240]);
        doc.lines([[pw,0],[-1.5,6.5],[-pw,0],[1.5,-6.5]], x + 3.5, py - 4.6, [1,1], 'F', true);
        doc.setTextColor.apply(doc, INK); doc.text(ptxt, x + 6, py);
        if(antes(p)){ doc.setFont('helvetica','normal'); doc.setFontSize(7); doc.setTextColor.apply(doc, MUTED); var at = latin(fmt(antes(p))); doc.text(at, x + 3, py - 6.2); doc.setDrawColor.apply(doc, MUTED); doc.line(x + 3, py - 7.2, x + 3 + doc.getTextWidth(at), py - 7.2); }
        doc.setFont('helvetica','bold'); doc.setFontSize(7); doc.setTextColor.apply(doc, OK);
        doc.text(p.cantidad === 1 ? 'Última pieza' : p.cantidad + ' disponibles', x + cw - 3, py, {align:'right'});
        col++; if(col === COLS){ col = 0; y += ch + G; }
      });
      footer();
      doc.save('Catalogo-Jugueteria-PETUS.pdf');
    }).catch(function(){ alert('No se pudo crear el PDF. Intenta de nuevo.'); }).then(function(){ haciendo = false; btn.disabled = false; btn.textContent = 'Descargar catálogo en PDF'; });
  };
  limpiarCarrito(); guardar(); pintarBarra();
  if(Object.keys(carrito).length) ponerModo(true);
  render();
})();
</script>
</body>
</html>

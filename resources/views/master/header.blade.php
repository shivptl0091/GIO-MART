<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>JioMart: India's online shopping</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    /* ══ PRODUCT PAGE LAYOUT ══ */
.page{max-width:1280px;margin:0 auto;padding:20px 20px 60px}
.product-layout{
  display:grid;
  grid-template-columns:80px 1fr 420px;
  gap:20px;
  background:#fff;
  border-radius:12px;
  padding:24px;
  box-shadow:0 1px 4px rgba(0,0,0,.06);
  min-height:500px;
}

/* ══ THUMBNAIL SIDEBAR ══ */
.thumb-col{display:flex;flex-direction:column;gap:10px;align-items:center;}
.thumb-item{width:68px;height:68px;border-radius:8px;border:2px solid #e8e8e8;overflow:hidden;cursor:pointer;padding:4px;background:#f8f8f8;transition:border-color .15s;flex-shrink:0;}
.thumb-item img{width:100%;height:100%;object-fit:contain;}
.thumb-item:hover,.thumb-item.active{border-color:#19a0a0;}
.thumb-scroll-btn{width:28px;height:28px;border-radius:50%;border:1px solid #e0e0e0;background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:13px;color:#555;box-shadow:0 1px 4px rgba(0,0,0,.08);}
.thumb-scroll-btn:hover{border-color:#19a0a0;color:#19a0a0}

/* ══ MAIN IMAGE COLUMN ══ */
.main-img-col{display:flex;flex-direction:column;align-items:center;justify-content:center;background:#f8f8f8;border-radius:10px;position:relative;min-height:420px;}
.zoom-container{position:relative;width:100%;height:100%;min-height:420px;display:flex;align-items:center;justify-content:center;border-radius:10px;background:#f8f8f8;cursor:crosshair;}
#mainImage{width:100%;max-height:460px;object-fit:contain;padding:20px;transition:opacity .2s;display:block;user-select:none;pointer-events:none;}

/* Zoom lens */
.zoom-lens{position:absolute;width:120px;height:120px;border:2px solid #19a0a0;background:rgba(25,160,160,.15);border-radius:4px;pointer-events:none;display:none;z-index:10;}

/* Zoom flyout — position:fixed so it escapes all overflow/grid clipping */
#zoomFlyout{position:fixed;width:420px;height:420px;border:1px solid #d0d0d0;border-radius:12px;background:#fff;overflow:hidden;display:none;z-index:9999;box-shadow:0 8px 40px rgba(0,0,0,.18);pointer-events:none;}
#zoomFlyout img{position:absolute;max-width:none;pointer-events:none;user-select:none;}

.quick-badge{position:absolute;top:12px;left:12px;background:#fff3cd;color:#b36b00;border:1px solid #f5a623;border-radius:6px;padding:4px 10px;font-size:11px;font-weight:700;display:flex;align-items:center;gap:4px;z-index:5;pointer-events:none;}
.main-img-nav{position:absolute;bottom:16px;display:flex;gap:10px;z-index:5;}
.main-img-nav button{width:32px;height:32px;border-radius:50%;border:1px solid #ddd;background:#fff;cursor:pointer;font-size:15px;color:#555;display:flex;align-items:center;justify-content:center;box-shadow:0 1px 4px rgba(0,0,0,.1);}
.main-img-nav button:hover{border-color:#19a0a0;color:#19a0a0}

/* ══ PRODUCT INFO ══ */
.info-col{display:flex;flex-direction:column;gap:0;}
.brand-link{font-size:13px;font-weight:700;color:#19a0a0;cursor:pointer;margin-bottom:8px;display:inline-block;}
.brand-link:hover{text-decoration:underline}
.product-title{font-size:20px;font-weight:700;color:#1c1c1c;line-height:1.4;margin-bottom:10px;}
.rating-row{display:flex;align-items:center;gap:8px;margin-bottom:14px;}
.stars{display:flex;align-items:center;gap:2px;}
.star{font-size:14px;color:#f5a623;}
.star.half{opacity:.5}
.rating-num{font-size:14px;font-weight:700;color:#1c1c1c;}
.rating-count{font-size:12px;color:#888;}
.rating-divider{width:1px;height:14px;background:#ddd;}
.review-link{font-size:12px;color:#19a0a0;cursor:pointer;}
.review-link:hover{text-decoration:underline}
.pack-section{margin-bottom:16px;}
.pack-label{font-size:12px;font-weight:600;color:#666;margin-bottom:8px;}
.pack-options{display:flex;gap:8px;flex-wrap:wrap;}
.pack-opt{border:1.5px solid #e0e0e0;border-radius:6px;padding:6px 16px;font-size:13px;font-weight:600;color:#555;cursor:pointer;transition:all .15s;}
.pack-opt:hover{border-color:#19a0a0;color:#19a0a0}
.pack-opt.selected{border-color:#19a0a0;color:#19a0a0;background:#f0fafa;}
.price-section{padding:16px 0;border-top:1px solid #f0f0f0;border-bottom:1px solid #f0f0f0;margin-bottom:16px;}
.price-row{display:flex;align-items:baseline;gap:10px;margin-bottom:4px;flex-wrap:wrap;}
.price-now{font-size:28px;font-weight:800;color:#1c1c1c;}
.price-mrp{font-size:16px;color:#999;text-decoration:line-through;}
.price-off{background:#e6f9e6;color:#1a7c1a;font-size:13px;font-weight:700;border-radius:4px;padding:2px 8px;}
.price-note{font-size:12px;color:#888;}
.add-cart-btn{width:100%;padding:15px;background:#19a0a0;color:#fff;border:none;border-radius:10px;font-size:16px;font-weight:700;cursor:pointer;transition:background .15s;margin-bottom:12px;display:flex;align-items:center;justify-content:center;gap:8px;}
.add-cart-btn:hover{background:#157f7f}
.add-cart-btn.added{background:#1a7c1a}
.action-row{display:flex;gap:10px;margin-bottom:20px;}
.wish-btn,.share-btn{flex:1;padding:12px;border:1.5px solid #e0e0e0;background:#fff;border-radius:8px;font-size:13px;font-weight:600;color:#555;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;transition:all .15s;}
.wish-btn:hover{border-color:#e31e24;color:#e31e24}
.share-btn:hover{border-color:#19a0a0;color:#19a0a0}
.wish-btn.wishlisted{border-color:#e31e24;color:#e31e24;background:#fff5f5}
.accordion{border:1px solid #e8e8e8;border-radius:10px;overflow:hidden;margin-bottom:16px;}
.acc-header{padding:14px 18px;background:#fff;display:flex;justify-content:space-between;align-items:center;cursor:pointer;font-size:14px;font-weight:700;color:#1c1c1c;border-bottom:1px solid #e8e8e8;}
.acc-header .chevron{font-size:12px;color:#888;transition:transform .2s;}
.acc-header.open .chevron{transform:rotate(180deg)}
.acc-body{padding:16px 18px;background:#fafafa;display:none;}
.acc-body.open{display:block}
.info-table{width:100%;border-collapse:collapse;}
.info-table tr td{padding:8px 0;font-size:13px;border-bottom:1px solid #f0f0f0;}
.info-table tr:last-child td{border-bottom:none}
.info-table td:first-child{color:#777;font-weight:500;width:45%;}
.info-table td:last-child{color:#1c1c1c;font-weight:600;}

/* Similar products */
.similar-section{margin-top:30px;background:#fff;padding:24px;border-radius:12px;}
.similar-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:15px;}
.similar-card{border:1px solid #eee;border-radius:10px;padding:12px;transition:.3s;text-decoration:none;color:inherit;display:block;}
.similar-card:hover{transform:translateY(-5px);box-shadow:0 4px 15px rgba(0,0,0,.08);}
.similar-card img{width:100%;height:180px;object-fit:contain;}
.similar-name{margin-top:10px;font-size:14px;font-weight:600;color:#222;}
.similar-price{margin-top:8px;font-size:18px;font-weight:700;color:#19a0a0;}

/* Responsive */
@media(max-width:1024px){
  .product-layout{grid-template-columns:72px 1fr;grid-template-rows:auto auto;}
  .info-col{grid-column:1 / -1;}
}
@media(max-width:700px){
  .product-layout{grid-template-columns:1fr;padding:16px;}
  .thumb-col{flex-direction:row;overflow-x:auto;}
  .thumb-item{flex-shrink:0;}
  .info-col{grid-column:1;}
  #zoomFlyout{display:none !important;}
  .zoom-lens{display:none !important;}
  .zoom-container{cursor:default;}
}
  /* _________________ */
  
/* ===== CONTAINER ===== */
.container{
    max-width:1200px;
    margin:auto;
    padding:20px;
}

.title{
    font-size:22px;
    font-weight:700;
    margin-bottom:20px;
}

/* ===== GRID ===== */
.grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
}

.card{
    background:#fff;
    border-radius:10px;
    padding:10px;
    box-shadow:0 2px 6px rgba(0,0,0,0.05);
    transition:0.2s;
}
.card:hover{
    transform:translateY(-3px);
}

.card img{
    width:100%;
    height:170px;
    object-fit:contain;
}

.card h4{
    font-size:14px;
    margin:8px 0;
    height:40px;
    overflow:hidden;
}

.price{
    font-weight:700;
    color:#000;
}

.btn{
    display:inline-block;
    margin-top:8px;
    padding:6px 10px;
    background:#19a0a0;
    color:#fff;
    border-radius:5px;
    font-size:13px;
    text-decoration:none;
}

.btn:hover{
    background:#128080;
}

  /* _________________ */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',sans-serif;background:#f5f5f5;color:#1c1c1c;min-width:320px}
a{text-decoration:none;color:inherit}
img{display:block}

/* ══ TOP BAR ══ */ 
 .similar-section{
    margin-top:30px;
    background:#fff;
    padding:24px;
    border-radius:12px;
}

.similar-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
    gap:15px;
}

.similar-card{
    border:1px solid #eee;
    border-radius:10px;
    padding:12px;
    transition:.3s;
}

.similar-card:hover{
    transform:translateY(-5px);
    box-shadow:0 4px 15px rgba(0,0,0,.08);
}

.similar-card img{
    width:100%;
    height:180px;
    object-fit:contain;
}

.similar-name{
    margin-top:10px;
    font-size:14px;
    font-weight:600;
    color:#222;
}

.similar-price{
    margin-top:8px;
    font-size:18px;
    font-weight:700;
    color:#19a0a0;
}

.topbar{  
  background:#fff;
  border-bottom:1px solid #e8e8e8;
  padding:0 24px;
  height:60px; 
  display:flex;
  align-items:center;
  gap:20px;
  position:sticky;
  top:0;
  z-index:200;
  box-shadow:0 1px 4px rgba(0,0,0,.08);
}
.logo-wrap{display:flex;align-items:center;gap:6px;flex-shrink:0}
.logo-icon{
  width:36px;height:36px;border-radius:50%;
  background:#e31e24;
  display:flex;align-items:center;justify-content:center;
  font-size:18px;color:#fff;font-weight:800;
}
.logo-text{font-size:20px;font-weight:800;color:#1c1c1c;letter-spacing:-.3px}
.logo-text span{color:#e31e24}

.mode-btns{display:flex;gap:4px;flex-shrink:0}
.mode-btn{
  padding:6px 14px;border-radius:20px;
  font-size:13px;font-weight:600;cursor:pointer;border:1.5px solid transparent;
  display:flex;align-items:center;gap:5px;white-space:nowrap;
}
.mode-btn.quick{background:#fff3cd;border-color:#f5a623;color:#b36b00}
.mode-btn.quick .lightning{color:#f5a623;font-size:14px}
.mode-btn.shopall{background:#19a0a0;color:#fff;border-color:#19a0a0}

.location-btn{
  display:flex;flex-direction:column;
  border-left:1px solid #e8e8e8;
  padding-left:16px;
  cursor:pointer;
  flex-shrink:0;
}
.location-btn .loc-label{font-size:12px;font-weight:600;color:#1c1c1c;display:flex;align-items:center;gap:4px}
.location-btn .loc-sub{font-size:11px;color:#666}
.loc-pin{font-size:14px;color:#19a0a0}

.search-wrap{flex:1;max-width:520px}
.search-inner{
  display:flex;
  background:#f5f5f5;
  border:1px solid #e0e0e0;
  border-radius:8px;
  overflow:hidden;
  height:40px;
  align-items:center;
}
.search-inner input{
  flex:1;border:none;background:transparent;outline:none;
  padding:0 12px;font-size:14px;color:#1c1c1c;
}
.search-inner .srch-icon{
  padding:0 12px;color:#666;font-size:18px;cursor:pointer;
}

.topbar-icons{display:flex;align-items:center;gap:16px;margin-left:auto;flex-shrink:0}
.topbar-icon{
  display:flex;flex-direction:column;align-items:center;
  font-size:20px;cursor:pointer;color:#555;position:relative;
}
.topbar-icon span{font-size:10px;color:#555;margin-top:2px}
.cart-badge{
  position:absolute;top:-4px;right:-4px;
  background:#e31e24;color:#fff;
  border-radius:50%;width:16px;height:16px;
  font-size:9px;font-weight:700;
  display:flex;align-items:center;justify-content:center;
}

/* ══ SUBNAV ══ */
.subnav{
  background:#fff;
  border-bottom:1px solid #e8e8e8;
  padding:0 24px;
  display:flex;
  gap:0;
  overflow-x:auto;
  scrollbar-width:none;
}
.subnav::-webkit-scrollbar{display:none}
.subnav-item{
  display:flex;align-items:center;gap:7px;
  padding:12px 18px;
  font-size:13px;font-weight:500;color:#444;
  cursor:pointer;white-space:nowrap;
  border-bottom:2px solid transparent;
  transition:all .15s;
}
.subnav-item:hover{color:#19a0a0}
.subnav-item.active{
  color:#19a0a0;border-bottom-color:#19a0a0;font-weight:600;
  background:#f0fafa;
}
.subnav-item .nav-icon{font-size:16px}
.subnav-item.active .nav-icon-wrap{
  background:#19a0a0;border-radius:50%;
  width:22px;height:22px;display:flex;align-items:center;justify-content:center;
}
.subnav-item.active .nav-icon{font-size:13px;color:#fff}

/* ══ PAGE BODY ══ */
.page{max-width:1280px;margin:0 auto;padding:16px 20px 60px}

/* ══ BANNER CAROUSEL ══ */
.banner-row{
  display:grid;
  grid-template-columns:1fr 1fr 1fr;
  gap:12px;
  margin-bottom:24px;
  overflow:hidden;
}
.banner-card{
  border-radius:10px;overflow:hidden;position:relative;
  height:160px;cursor:pointer;
}
.banner-card img{width:100%;height:100%;object-fit:cover}
.banner-card.blue-banner{background:linear-gradient(135deg,#003d7a,#0068c8);display:flex;align-items:center;justify-content:center;flex-direction:column;gap:6px;padding:20px}
.banner-card.blue-banner .deal-circle{
  width:100px;height:100px;border-radius:50%;
  background:rgba(255,255,255,.1);border:2px solid rgba(255,255,255,.3);
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  color:#fff;
}
.banner-card.blue-banner .deal-circle .d1{font-size:11px;font-weight:600;opacity:.8}
.banner-card.blue-banner .deal-circle .d2{font-size:18px;font-weight:800}
.banner-card.blue-banner .deal-circle .d3{font-size:22px;font-weight:800;color:#ffd740}
.banner-card.blue-banner .deal-circle .d4{font-size:10px;opacity:.7}
.banner-sub{position:absolute;bottom:0;left:0;right:0;background:linear-gradient(0deg,rgba(0,0,0,.55),transparent);padding:10px 12px}
.banner-sub-items{display:flex;gap:8px}
.banner-sub-item{background:rgba(255,255,255,.15);backdrop-filter:blur(4px);border-radius:6px;padding:3px 8px;color:#fff;font-size:10px;font-weight:600}

.clean-banner{background:linear-gradient(135deg,#e8f4ff,#cce8ff);padding:20px;position:relative;overflow:hidden}
.clean-banner .cb-tag{background:#e31e24;color:#fff;font-size:10px;font-weight:700;border-radius:4px;padding:2px 6px;position:absolute;top:12px;right:12px}
.clean-banner h3{font-size:15px;font-weight:700;color:#003d7a;margin-bottom:4px}
.clean-banner p{font-size:12px;color:#0055a5;margin-bottom:10px}
.clean-banner .shop-btn{background:#19a0a0;color:#fff;border:none;border-radius:6px;padding:6px 14px;font-size:12px;font-weight:600;cursor:pointer}
.clean-banner .bottle-emoji{position:absolute;right:20px;bottom:10px;font-size:52px}

.mccain-banner{background:linear-gradient(135deg,#2c2c2c,#1a1a1a);padding:16px;position:relative;overflow:hidden}
.mccain-banner .brand{font-size:11px;font-weight:700;color:#ccc;margin-bottom:6px}
.mccain-banner h3{font-size:13px;font-weight:600;color:#fff;line-height:1.4;margin-bottom:4px}
.mccain-banner .price-tag{font-size:22px;font-weight:800;color:#ffd740}
.mccain-banner .price-tag span{font-size:13px;font-weight:600}
.mccain-banner .food-emoji{position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px}

/* ══ SECTION ══ */
.section{margin-bottom:28px;background:#fff;border-radius:12px;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,.06)}
.sec-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
.sec-title{font-size:18px;font-weight:700;color:#1c1c1c}
.view-all{font-size:13px;font-weight:600;color:#19a0a0;cursor:pointer}
.view-all:hover{text-decoration:underline}

/* ══ PRODUCT SHELF (horizontal scroll) ══ */
.shelf{display:flex;gap:12px;overflow-x:auto;padding-bottom:4px;scrollbar-width:thin;scrollbar-color:#ddd #fff}
.shelf::-webkit-scrollbar{height:4px}
.shelf::-webkit-scrollbar-track{background:#f5f5f5}
.shelf::-webkit-scrollbar-thumb{background:#ccc;border-radius:2px}

/* ══ PRODUCT CARD ══ */
.pcard{
  flex:0 0 180px;
  background:#fff;
  border:1px solid #e8e8e8;
  border-radius:10px;
  overflow:hidden;
  cursor:pointer;
  transition:box-shadow .18s;
  position:relative;
}
.pcard:hover{box-shadow:0 4px 16px rgba(0,0,0,.12)}

.pcard-img-wrap{
  position:relative;
  background:#f8f8f8;
  height:160px;
  display:flex;align-items:center;justify-content:center;
}
.pcard-img-wrap img{
  width:100%;height:100%;object-fit:contain;padding:8px;
}
.pcard-wish{
  position:absolute;top:8px;left:8px;
  width:26px;height:26px;background:#fff;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:14px;cursor:pointer;box-shadow:0 1px 4px rgba(0,0,0,.12);
  color:#bbb;
}
.pcard-wish:hover{color:#e31e24}
.pcard-add{
  position:absolute;top:8px;right:8px;
  background:#fff;border:1.5px solid #19a0a0;
  color:#19a0a0;border-radius:6px;
  padding:4px 10px;font-size:12px;font-weight:700;
  cursor:pointer;transition:all .15s;
}
.pcard-add:hover{background:#19a0a0;color:#fff}
.pcard-add.added{background:#19a0a0;color:#fff}

.pcard-qty{
  position:absolute;bottom:8px;right:8px;
  background:#efefef;border-radius:4px;
  padding:2px 6px;font-size:10px;color:#555;font-weight:500;
}
.pcard-freshbadge{
  position:absolute;bottom:8px;right:8px;
  width:16px;height:16px;background:#19a0a0;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:8px;color:#fff;
}

.pcard-body{padding:10px 10px 12px}
.pcard-name{
  font-size:12px;font-weight:500;color:#1c1c1c;
  line-height:1.4;margin-bottom:6px;
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
  min-height:34px;
}
.pcard-price-row{display:flex;align-items:baseline;gap:5px;margin-bottom:5px;flex-wrap:wrap}
.pnow{font-size:15px;font-weight:700;color:#1c1c1c}
.pmrp{font-size:11px;color:#999;text-decoration:line-through}
.pquick{
  display:inline-flex;align-items:center;gap:3px;
  font-size:10px;font-weight:600;color:#b36b00;
  background:#fff3cd;border-radius:3px;padding:1px 5px;
  margin-top:2px;
  
}
.pquick::before{content:'⚡';font-size:9px}

/* ══ PRODUCT GRID (2-row) ══ */
.pgrid{
  display:grid;
  grid-template-columns:repeat(5,1fr);
  gap:12px;
}
.pgrid .pcard{flex:unset}
.pgrid .pcard-img-wrap{height:150px}

/* ══ CATEGORY TILES ══ */
.cat-grid{
  display:grid;
  grid-template-columns:repeat(8,1fr);
  gap:10px;
}
.cat-tile{
  background:#f8f8f8;border-radius:10px;
  padding:14px 8px;text-align:center;cursor:pointer;
  transition:all .15s;border:1px solid #eee;
}
.cat-tile:hover{background:#f0fafa;border-color:#19a0a0}
.cat-emoji{font-size:28px;margin-bottom:7px}
.cat-name{font-size:11px;font-weight:600;color:#333;line-height:1.3}

/* ══ PROMO BANNER TRIO ══ */
.promo-trio{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px}
.ptile{
  border-radius:10px;padding:20px;cursor:pointer;
  overflow:hidden;position:relative;
}
.ptile .ptag{font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:6px;opacity:.8}
.ptile h3{font-size:20px;font-weight:800;margin-bottom:3px}
.ptile p{font-size:11px;opacity:.85;margin-bottom:12px}
.ptile .pbtn{
  background:#fff;color:#333;
  border:none;border-radius:6px;padding:6px 14px;
  font-size:11px;font-weight:700;cursor:pointer;
  display:inline-block;
}
.ptile-nuts{background:linear-gradient(135deg,#7c4a00,#c47a1e);color:#fff}
.ptile-sports{background:linear-gradient(135deg,#003366,#1a5cad);color:#fff}
.ptile-kitchen{background:linear-gradient(135deg,#4a0080,#9b30d0);color:#fff}
.ptile-emoji{position:absolute;right:16px;bottom:12px;font-size:44px;opacity:.6}

/* ══ SMART BUYS CATEGORY GRID ══ */
.smart-grid{
  display:grid;
  grid-template-columns:repeat(8,1fr);
  gap:8px;
}
.smart-tile{
  background:#fff0f8;
  border-radius:10px;padding:10px 6px;
  text-align:center;cursor:pointer;
  border:1px solid #f0d0e8;
  transition:all .15s;
}
.smart-tile:hover{background:#ffe0f0;border-color:#d080b0}
.smart-tile img{
  width:100%;height:80px;object-fit:contain;border-radius:6px;
  background:#fff;margin-bottom:6px;padding:4px;
}
.smart-tile .st-name{font-size:10px;font-weight:600;color:#333;line-height:1.3;margin-bottom:4px}
.smart-tile .st-price{font-size:11px;font-weight:700;color:#1c1c1c}

/* ══ FOOTER ══ */

footer{
  background:#1c1c1c;color:#aaa;
  padding:30px 24px;margin-top:20px;
}
.footer-inner{max-width:1280px;margin:0 auto}
.footer-top{display:flex;justify-content:space-between;align-items:flex-start;gap:30px;margin-bottom:20px;flex-wrap:wrap}
.footer-col h4{font-size:13px;font-weight:700;color:#fff;margin-bottom:10px}
.footer-col a{display:block;font-size:12px;color:#888;margin-bottom:6px;cursor:pointer}
.footer-col a:hover{color:#19a0a0}
.footer-bottom{border-top:1px solid #333;padding-top:16px;font-size:11px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px}
.footer-bottom .fb-logo{font-size:16px;font-weight:800;color:#fff}
.footer-bottom .fb-logo span{color:#e31e24}

/* ══ SCROLL ARROWS ══ */
.shelf-wrap{position:relative}
.shelf-arrow{
  position:absolute;top:50%;transform:translateY(-50%);
  width:32px;height:32px;background:#fff;
  border:1px solid #ddd;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  cursor:pointer;z-index:10;font-size:14px;color:#555;
  box-shadow:0 2px 8px rgba(0,0,0,.12);
  transition:all .15s;
}
.shelf-arrow:hover{background:#f0fafa;border-color:#19a0a0;color:#19a0a0}
.shelf-arrow.left{left:-14px}
.shelf-arrow.right{right:-14px}

@media(max-width:900px){
  .banner-row{grid-template-columns:1fr 1fr}
  .pgrid{grid-template-columns:repeat(3,1fr)}
  .cat-grid{grid-template-columns:repeat(4,1fr)}
  .promo-trio{grid-template-columns:1fr 1fr}
  .smart-grid{grid-template-columns:repeat(4,1fr)}
  .banner-card:last-child{display:none}
  .footer-top{flex-direction:column}
}
@media(max-width:600px){
  .topbar{padding:0 12px;gap:10px}
  .location-btn{display:none}
  .banner-row{grid-template-columns:1fr}
  .pgrid{grid-template-columns:repeat(2,1fr)}
  .cat-grid{grid-template-columns:repeat(4,1fr)}
  .promo-trio{grid-template-columns:1fr}
  .smart-grid{grid-template-columns:repeat(3,1fr)}

  .topbar-icon.login-icon{
    text-decoration:none;
    color:#555;
    display:flex;
    flex-direction:column;
    align-items:center;
    font-size:20px;
    cursor:pointer;
    transition:0.2s;
}

.topbar-icon.login-icon i{
    font-size:22px;
}

.topbar-icon.login-icon span{
    font-size:10px;
    margin-top:2px;
    color:#555;
}

.topbar-icon.login-icon:hover{
    color:#19a0a0;
}

.topbar-icon.login-icon:hover span{
    color:#19a0a0;
}
.pcard-link{
    text-decoration:none;
    color:inherit;
    display:block;
}

}
/* _____________________ */
/* ══ TOP BAR ══ */
.topbar{
  background:#fff;border-bottom:1px solid #e8e8e8;
  padding:0 24px;height:60px;display:flex;align-items:center;gap:20px;
  position:sticky;top:0;z-index:200;box-shadow:0 1px 4px rgba(0,0,0,.08);
}
.logo-wrap{display:flex;align-items:center;gap:6px;flex-shrink:0}
.logo-icon{width:36px;height:36px;border-radius:50%;background:#e31e24;display:flex;align-items:center;justify-content:center;font-size:18px;color:#fff;font-weight:800;}
.logo-text{font-size:20px;font-weight:800;color:#1c1c1c;letter-spacing:-.3px}
.logo-text span{color:#e31e24}
.search-wrap{flex:1;max-width:520px}
.search-inner{display:flex;background:#f5f5f5;border:1px solid #e0e0e0;border-radius:8px;overflow:hidden;height:40px;align-items:center;}
.search-inner input{flex:1;border:none;background:transparent;outline:none;padding:0 12px;font-size:14px;color:#1c1c1c;}
.search-inner .srch-icon{padding:0 12px;color:#666;font-size:18px;cursor:pointer;}
.topbar-icons{display:flex;align-items:center;gap:16px;margin-left:auto;flex-shrink:0}
.topbar-icon{display:flex;flex-direction:column;align-items:center;font-size:20px;cursor:pointer;color:#555;position:relative;}
.topbar-icon span{font-size:10px;color:#555;margin-top:2px}
.cart-badge{position:absolute;top:-4px;right:-4px;background:#e31e24;color:#fff;border-radius:50%;width:16px;height:16px;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;}

/* ══ BREADCRUMB ══ */
.breadcrumb{background:#fff;padding:12px 24px;border-bottom:1px solid #e8e8e8;font-size:13px;color:#666;display:flex;align-items:center;gap:6px;flex-wrap:wrap;}
.breadcrumb a{color:#19a0a0;cursor:pointer;}
.breadcrumb a:hover{text-decoration:underline;}
.breadcrumb .sep{color:#bbb}

/* ══ PRODUCT PAGE LAYOUT ══ */
.page{max-width:1280px;margin:0 auto;padding:20px 20px 60px}
/* ══ PRODUCT PAGE LAYOUT ══ */
.product-layout {
  display: grid;
  grid-template-columns: 1fr 420px;   /* left block + right info */
  gap: 24px;
  background: #fff;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 1px 4px rgba(0,0,0,.06);
  align-items: start;
}

/* Left sticky wrapper — thumb + image sathe */
.img-sticky-wrap {
  display: flex;
  gap: 12px;
  position: sticky;
  top: 70px;            /* topbar (60px) + thodo gap */
  align-self: start;
}

/* THUMBNAIL SIDEBAR */
.thumb-col {
  display: flex;
  flex-direction: column;
  gap: 8px;
  align-items: center;
  flex-shrink: 0;
  width: 72px;
  max-height: 500px;
  overflow-y: auto;
  scrollbar-width: none;
}
.thumb-col::-webkit-scrollbar { display: none; }

.thumb-item {
  width: 64px;
  height: 64px;
  border-radius: 8px;
  border: 2px solid #e8e8e8;
  overflow: hidden;
  cursor: pointer;
  padding: 4px;
  background: #f8f8f8;
  transition: border-color .15s;
  flex-shrink: 0;
}
.thumb-item img { width: 100%; height: 100%; object-fit: contain; }
.thumb-item:hover, .thumb-item.active { border-color: #19a0a0; }

.thumb-scroll-btn {
  width: 28px; height: 28px; border-radius: 50%;
  border: 1px solid #e0e0e0; background: #fff;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; font-size: 13px; color: #555;
  flex-shrink: 0;
}
.thumb-scroll-btn:hover { border-color: #19a0a0; color: #19a0a0; }

/* MAIN IMAGE */
.main-img-col {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  background: #f8f8f8;
  border-radius: 10px;
  position: relative;
  min-height: 420px;
}

/* RIGHT INFO — normal scroll */
.info-col {
  align-self: start;
}

/* ══ RESPONSIVE ══ */
@media (max-width: 1024px) {
  .product-layout { grid-template-columns: 1fr; }
  .img-sticky-wrap { position: static; }
  .info-col { grid-column: 1; }
}
@media (max-width: 700px) {
  .product-layout { padding: 16px; }
  .thumb-col { flex-direction: row; width: auto; max-height: none; overflow-x: auto; overflow-y: visible; }
  .img-sticky-wrap { flex-direction: column; }
  #zoomFlyout { display: none !important; }
  .zoom-lens { display: none !important; }
  .zoom-container { cursor: default; }
}

/* Right info column — normal flow ma rahe */
.info-col {
  align-self: start;
  min-height: 0;
}

/* ══ THUMBNAIL SIDEBAR ══ */
.thumb-col{display:flex;flex-direction:column;gap:10px;align-items:center;}
.thumb-item{
  width:68px;height:68px;border-radius:8px;
  border:2px solid #e8e8e8;overflow:hidden;
  cursor:pointer;padding:4px;background:#f8f8f8;
  transition:border-color .15s;flex-shrink:0;
}
.thumb-item img{width:100%;height:100%;object-fit:contain;}
.thumb-item:hover,.thumb-item.active{border-color:#19a0a0;}
.thumb-scroll-btn{
  width:28px;height:28px;border-radius:50%;
  border:1px solid #e0e0e0;background:#fff;
  display:flex;align-items:center;justify-content:center;
  cursor:pointer;font-size:13px;color:#555;
  box-shadow:0 1px 4px rgba(0,0,0,.08);
}
.thumb-scroll-btn:hover{border-color:#19a0a0;color:#19a0a0}

/* ══ MAIN IMAGE COLUMN ══ */
.main-img-col{
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  background:#f8f8f8;border-radius:10px;position:relative;min-height:420px;
  /* NO overflow:hidden here — lens must be visible */
}

/* zoom-container = the interactive area, sized to the image */
.zoom-container{
  position:relative;
  width:100%;
  height:100%;
  min-height:420px;
  display:flex;
  align-items:center;
  justify-content:center;
  border-radius:10px;
  background:#f8f8f8;
  cursor:crosshair;
}

#mainImage{
  width:100%;
  max-height:460px;
  object-fit:contain;
  padding:20px;
  transition:opacity .2s;
  display:block;
  user-select:none;
  pointer-events:none;
}

/* Lens box — inside zoom-container, absolute */
.zoom-lens{
  position:absolute;
  width:120px;
  height:120px;
  border:2px solid #19a0a0;
  background:rgba(25,160,160,.15);
  border-radius:4px;
  pointer-events:none;
  display:none;           /* shown by JS */
  z-index:10;
}

/* ★ KEY FIX: Flyout uses position:FIXED so it escapes all overflow clipping ★ */
#zoomFlyout{
  position:fixed;
  width:420px;
  height:420px;
  border:1px solid #d0d0d0;
  border-radius:12px;
  background:#fff;
  overflow:hidden;
  display:none;           /* shown by JS */
  z-index:9999;
  box-shadow:0 8px 40px rgba(0,0,0,.18);
  pointer-events:none;
}

#zoomFlyout img{
  position:absolute;
  max-width:none;
  pointer-events:none;
  user-select:none;
}

.quick-badge{
  position:absolute;top:12px;left:12px;
  background:#fff3cd;color:#b36b00;border:1px solid #f5a623;
  border-radius:6px;padding:4px 10px;font-size:11px;font-weight:700;
  display:flex;align-items:center;gap:4px;
  z-index:5;pointer-events:none;
}

.main-img-nav{
  position:absolute;bottom:16px;display:flex;gap:10px;z-index:5;
}
.main-img-nav button{
  width:32px;height:32px;border-radius:50%;border:1px solid #ddd;
  background:#fff;cursor:pointer;font-size:15px;color:#555;
  display:flex;align-items:center;justify-content:center;
  box-shadow:0 1px 4px rgba(0,0,0,.1);
}
.main-img-nav button:hover{border-color:#19a0a0;color:#19a0a0}

/* ══ PRODUCT INFO ══ */
.info-col{display:flex;flex-direction:column;gap:0;}
.brand-link{font-size:13px;font-weight:700;color:#19a0a0;cursor:pointer;margin-bottom:8px;display:inline-block;}
.brand-link:hover{text-decoration:underline}
.product-title{font-size:20px;font-weight:700;color:#1c1c1c;line-height:1.4;margin-bottom:10px;}
.rating-row{display:flex;align-items:center;gap:8px;margin-bottom:14px;}
.stars{display:flex;align-items:center;gap:2px;}
.star{font-size:14px;color:#f5a623;}
.star.half{opacity:.5}
.rating-num{font-size:14px;font-weight:700;color:#1c1c1c;}
.rating-count{font-size:12px;color:#888;}
.rating-divider{width:1px;height:14px;background:#ddd;}
.review-link{font-size:12px;color:#19a0a0;cursor:pointer;}
.review-link:hover{text-decoration:underline}
.pack-section{margin-bottom:16px;}
.pack-label{font-size:12px;font-weight:600;color:#666;margin-bottom:8px;}
.pack-options{display:flex;gap:8px;flex-wrap:wrap;}
.pack-opt{border:1.5px solid #e0e0e0;border-radius:6px;padding:6px 16px;font-size:13px;font-weight:600;color:#555;cursor:pointer;transition:all .15s;}
.pack-opt:hover{border-color:#19a0a0;color:#19a0a0}
.pack-opt.selected{border-color:#19a0a0;color:#19a0a0;background:#f0fafa;}
.price-section{padding:16px 0;border-top:1px solid #f0f0f0;border-bottom:1px solid #f0f0f0;margin-bottom:16px;}
.price-row{display:flex;align-items:baseline;gap:10px;margin-bottom:4px;flex-wrap:wrap;}
.price-now{font-size:28px;font-weight:800;color:#1c1c1c;}
.price-mrp{font-size:16px;color:#999;text-decoration:line-through;}
.price-off{background:#e6f9e6;color:#1a7c1a;font-size:13px;font-weight:700;border-radius:4px;padding:2px 8px;}
.price-note{font-size:12px;color:#888;}
.add-cart-btn{width:100%;padding:15px;background:#19a0a0;color:#fff;border:none;border-radius:10px;font-size:16px;font-weight:700;cursor:pointer;transition:background .15s;margin-bottom:12px;display:flex;align-items:center;justify-content:center;gap:8px;}
.add-cart-btn:hover{background:#157f7f}
.add-cart-btn.added{background:#1a7c1a}
.action-row{display:flex;gap:10px;margin-bottom:20px;}
.wish-btn,.share-btn{flex:1;padding:12px;border:1.5px solid #e0e0e0;background:#fff;border-radius:8px;font-size:13px;font-weight:600;color:#555;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;transition:all .15s;}
.wish-btn:hover{border-color:#e31e24;color:#e31e24}
.share-btn:hover{border-color:#19a0a0;color:#19a0a0}
.wish-btn.wishlisted{border-color:#e31e24;color:#e31e24;background:#fff5f5}
.accordion{border:1px solid #e8e8e8;border-radius:10px;overflow:hidden;margin-bottom:16px;}
.acc-header{padding:14px 18px;background:#fff;display:flex;justify-content:space-between;align-items:center;cursor:pointer;font-size:14px;font-weight:700;color:#1c1c1c;border-bottom:1px solid #e8e8e8;}
.acc-header:last-child{border-bottom:none}
.acc-header .chevron{font-size:12px;color:#888;transition:transform .2s;}
.acc-header.open .chevron{transform:rotate(180deg)}
.acc-body{padding:16px 18px;background:#fafafa;display:none;}
.acc-body.open{display:block}
.info-table{width:100%;border-collapse:collapse;}
.info-table tr td{padding:8px 0;font-size:13px;border-bottom:1px solid #f0f0f0;}
.info-table tr:last-child td{border-bottom:none}
.info-table td:first-child{color:#777;font-weight:500;width:45%;}
.info-table td:last-child{color:#1c1c1c;font-weight:600;}

/* ══ RESPONSIVE ══ */
@media(max-width:1024px){
  .product-layout{grid-template-columns:72px 1fr;grid-template-rows:auto auto;}
  .info-col{grid-column:1 / -1;}
}
@media(max-width:700px){
  .product-layout{grid-template-columns:1fr;padding:16px;}
  .thumb-col{flex-direction:row;overflow-x:auto;}
  .thumb-item{flex-shrink:0;}
  .info-col{grid-column:1;}
  .topbar{padding:0 12px;gap:10px}
  #zoomFlyout{display:none !important;}
  .zoom-lens{display:none !important;}
  .zoom-container{cursor:default;}
}
/* _____________________ */
.star {
  font-size: 25px;
  cursor: pointer;
  color: #ccc;
  transition: color 0.15s;
  user-select: none;
}
.star.active { color: gold; }
.star.hover  { color: gold; }


/* ══ STAR CSS ══ */
.star {
  font-size: 14px;
  color: #f5a623;
}

/* Display-only stars (top rating row) */
.dstar {
  font-size: 16px;
  color: #ccc;
}
.dstar.active {
  color: #f5a623;
}

/* ══ REVIEW SECTION ══ */
.rev-section { margin: 20px 0; }
.rev-section-title { font-size: 16px; font-weight: 700; padding-bottom: 10px; border-bottom: 1px solid #e5e7eb; margin-bottom: 16px; color: #1c1c1c; }

.rev-summary { display: flex; gap: 24px; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; }
.rev-big-score { text-align: center; min-width: 90px; }
.rev-big-num { font-size: 46px; font-weight: 800; line-height: 1; color: #1c1c1c; }
.rev-big-stars { display: flex; gap: 2px; justify-content: center; margin: 6px 0 4px; }
.rev-bstar { font-size: 18px; color: #ddd; }
.rev-bstar.on { color: #f5a623; }
.rev-big-sub { font-size: 12px; color: #888; }

.rev-bars { flex: 1; min-width: 180px; }
.rev-bar-row { display: flex; align-items: center; gap: 8px; margin-bottom: 7px; }
.rev-bar-label { font-size: 12px; color: #888; width: 12px; text-align: right; flex-shrink: 0; }
.rev-bar-track { flex: 1; height: 8px; background: #f3f4f6; border-radius: 4px; overflow: hidden; border: 1px solid #e5e7eb; }
.rev-bar-fill { height: 100%; background: #f5a623; border-radius: 4px; transition: width 0.4s; }
.rev-bar-count { font-size: 12px; color: #888; width: 20px; flex-shrink: 0; }

.rev-form-box { background: #f9fafb; border-radius: 10px; padding: 16px; margin-bottom: 20px; border: 1px solid #e5e7eb; }
.rev-form-label { font-size: 13px; color: #6b7280; margin-bottom: 8px; }
.rev-input-stars { display: flex; gap: 6px; margin-bottom: 12px; }
.rev-istar { font-size: 30px; color: #ddd; cursor: pointer; transition: color 0.1s; user-select: none; line-height: 1; }
.rev-istar.on, .rev-istar.hov { color: #f5a623; }
.rev-textarea { width: 100%; min-height: 72px; resize: vertical; border: 1px solid #d1d5db; border-radius: 8px; padding: 8px 10px; font-size: 14px; background: #fff; color: #1c1c1c; margin-bottom: 10px; font-family: inherit; box-sizing: border-box; }
.rev-sub-btn { background: #19a0a0; color: #fff; border: none; border-radius: 8px; padding: 9px 24px; font-size: 14px; font-weight: 700; cursor: pointer; }
.rev-sub-btn:hover { background: #157f7f; }
.rev-sub-btn:disabled { background: #9ca3af; cursor: not-allowed; }
.rev-toast { font-size: 13px; color: #15803d; background: #dcfce7; padding: 6px 12px; border-radius: 6px; margin-top: 8px; display: none; }

.rev-list-head { font-size: 14px; font-weight: 700; margin-bottom: 12px; color: #1c1c1c; }
.rev-card { border-top: 1px solid #e5e7eb; padding: 14px 0; }
.rev-card-top { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
.rev-avatar { width: 36px; height: 36px; border-radius: 50%; background: #19a0a0; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; flex-shrink: 0; }
.rev-name { font-size: 14px; font-weight: 600; color: #1c1c1c; }
.rev-date { font-size: 12px; color: #888; }
.rev-stars { display: flex; gap: 2px; margin-bottom: 5px; }
.rev-rstar { font-size: 15px; color: #ddd; }
.rev-rstar.on { color: #f5a623; }
.rev-verified { display: inline-flex; align-items: center; gap: 4px; background: #e8f5e9; color: #2e7d32; font-size: 12px; padding: 2px 8px; border-radius: 4px; margin-bottom: 6px; }
.rev-text { font-size: 13px; color: #6b7280; line-height: 1.6; }

</style>
</head>
<body>

<!-- ══ TOP BAR ══ -->
<header class="topbar">
  <a href="{{ url('/') }}" class="logo-wrap">
    <div class="logo-icon">
        <i class="bi bi-bag-fill"></i>
    </div>
    <div class="logo-text">
        Jio<span>Mart</span>
    </div>
</a>

  <div class="mode-btns"> 
    <button class="mode-btn quick"><span class="lightning">⚡</span> Quick</button>
    <button class="mode-btn shopall">Shop all</button>
  </div>

 <div class="location-btn" onclick="getLocation()">
    <div class="loc-label">
        <span class="loc-pin">📍</span> Location ▾
    </div>
    <div class="loc-sub" id="locationText">Detecting location...</div>
</div>
  {{-- _________________ --}}
<div class="search-wrap" style="position:relative;">
  <div class="search-inner">
    <input type="text" placeholder="Search for 'Fruits'" id="searchInput"/>
    <div class="srch-icon">🔍</div>
  </div>

  <!-- DROPDOWN BOX -->
  <div id="searchResults"
       style="position:absolute;top:45px;left:0;right:0;
       background:#fff;border:1px solid #eee;border-radius:10px;
       display:none;z-index:999;max-height:450px;overflow:auto;">
  </div>
</div>
{{-- ________________________ --}}
@guest
<a href="{{ route('login') }}"
   class="mode-btn shopall">
    Login
</a>

<a href="{{ route('register') }}"
   class="mode-btn quick">
    Register
</a>
@endguest

@auth

<div style="display:flex;align-items:center;gap:8px;padding:6px 12px;background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">

    <a href="{{ route('profile.edit') }}"
       style="display:flex;align-items:center;gap:8px;text-decoration:none;color:#222;">

        <div style="width:32px;height:32px;border-radius:50%;background:#0c5273;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;">
            {{ strtoupper(substr(auth()->user()->name,0,2)) }}
        </div>

        <div style="line-height:1.2;">
            <div style="font-size:13px;font-weight:600;">
                {{ auth()->user()->name }}
            </div>

            <div style="font-size:11px;color:#777;">
                View Profile
            </div>
        </div>

    </a>

    <form action="{{ route('logout') }}" method="POST" style="margin-left:auto;">
        @csrf

        <button type="submit"
        style="padding:6px 12px;background:#dc3545;color:#fff;border:none;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">

            Logout

        </button>

    </form>

</div>

@endauth
{{-- ____________________________________________ --}}
<div class="topbar-icons">

    <a href="{{ route('cart') }}" class="topbar-icon">
        🛒
        <span>Cart</span>

        <div class="cart-badge" id="cartBadge">
            @auth
                {{ \App\Models\Cart::where('user_id', auth()->id())->sum('qty') }}
            @else
                0
            @endauth
        </div>
    </a>

</div>
</header>
@if (!request()->routeIs('checkout.index'))

<nav class="subnav">

    <a href="{{ url('/') }}"
       class="subnav-item {{ request()->is('/') ? 'active' : '' }}">

        <div class="nav-icon-wrap">
            <span class="nav-icon">✅</span>
        </div>

        Low Price

    </a>

    @foreach($categories as $cat)

        @if($cat->products->count() > 0)

            <a href="{{ route('category.products', $cat->slug) }}"
               class="subnav-item {{ request()->route('slug') == $cat->slug ? 'active' : '' }}">

                <span class="nav-icon">

                    {{ $cat->icon ?? '📦' }}

                </span>

                {{ $cat->name }}

            </a>

        @endif

    @endforeach

</nav>

@endif
<script>
const input = document.getElementById('searchInput');
const box = document.getElementById('searchResults');

let timer = null;
let redirectTimer = null;

// MAIN INPUT EVENT
input.addEventListener('input', function () {

    clearTimeout(timer);
    clearTimeout(redirectTimer);

    const query = this.value.trim();

    if (query.length < 2) {
        box.style.display = 'none';
        box.innerHTML = '';
        return;
    }

    // debounce API call
    timer = setTimeout(() => {
        fetch(`/ajax-search?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {

                let html = '';

                // ===================== CATEGORIES =====================
               if (data.categories && data.categories.length > 0) {

    html += `
        <div style="padding:10px;font-weight:700;background:#f7f7f7;">
            Popular Categories
        </div>
        <div style="display:flex;gap:10px;padding:10px;flex-wrap:wrap;">
    `;

    data.categories.forEach(c => {

        // safety check (optional)
        if (c.products_count !== undefined && c.products_count == 0) {
            return;
        }

        html += `
            <a href="/category/${c.id}"
               style="width:80px;text-align:center;text-decoration:none;color:#333;">

                <div style="width:60px;height:60px;background:#eee;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;margin:auto;">
                    📦
                </div>

                <div style="font-size:12px;margin-top:5px;">
                    ${c.name}
                </div>

            </a>
        `;
    });

    html += `</div>`;
}
                // ===================== PRODUCTS =====================
                if (data.products && data.products.length > 0) {

                    html += `
                        <div style="padding:10px;font-weight:700;background:#f7f7f7;">
                            Products
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:10px;">
                    `;

                    data.products.forEach(p => {

                        html += `
                        <a href="/product/${p.slug}"
                           style="display:flex;gap:10px;padding:8px;border:1px solid #eee;
                           border-radius:8px;text-decoration:none;color:#000;align-items:center;">

                            <img src="/storage/${p.image}"
                                 style="width:50px;height:50px;object-fit:contain;"
                                 onerror="this.src='/images/no-image.png'">

                            <div>
                                <div style="font-size:13px;font-weight:600;">
                                    ${p.name}
                                </div>
                                <div style="font-size:12px;color:#888;">
                                    ₹${p.price}
                                </div>
                            </div>
                        </a>`;
                    });

                    html += `</div>`;
                }

                // ===================== NO RESULT =====================
                if ((!data.products || data.products.length === 0) &&
                    (!data.categories || data.categories.length === 0)) {

                    html = `
                        <div style="text-align:center;padding:30px;">
                            <img src="https://cdn-icons-png.flaticon.com/512/2748/2748558.png"
                                 style="width:80px;margin-bottom:10px;">

                            <h3 style="margin:0;">Sorry! No Results Found</h3>
                            <p style="color:#777;font-size:13px;">
                                Try different keywords
                            </p>

                            <a href="/"
                               style="display:inline-block;margin-top:10px;
                               background:#19a0a0;color:#fff;padding:8px 14px;
                               border-radius:6px;text-decoration:none;">
                               Go Home
                            </a>
                        </div>`;
                }

                // ===================== SEE ALL =====================
                html += `
                    <div style="padding:10px;text-align:center;border-top:1px solid #eee;">
                        <a href="/search?q=${encodeURIComponent(query)}"
                           style="color:#19a0a0;font-weight:700;">
                            🔍 See all results
                        </a>
                    </div>
                `;

                box.innerHTML = html;
                box.style.display = 'block';

                // AUTO REDIRECT (optional)
                redirectTimer = setTimeout(() => {
                    window.location.href = `/search?q=${encodeURIComponent(query)}`;
                }, 5000); // 5 sec (change as needed)

            })
            .catch(err => {
                console.error(err);
                box.style.display = 'none';
            });

    }, 300);
});


// ENTER KEY SEARCH
input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        const q = this.value.trim();
        if (q.length > 0) {
            window.location.href = `/search?q=${encodeURIComponent(q)}`;
        }
    }
});


// CLOSE DROPDOWN ON CLICK OUTSIDE
document.addEventListener('click', function (e) {
    if (!box.contains(e.target) && e.target !== input) {
        box.style.display = 'none';
    }
});
</script>

<script>
function getLocation() {
    document.getElementById("locationText").innerText = "Requesting location...";

    navigator.geolocation.getCurrentPosition(success, error, {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0
    });
}

function error(err) {
    console.log("Geo Error:", err);

    if (err.code === 1) {
        document.getElementById("locationText").innerText =
            "Permission blocked ❌ Please allow location in browser settings";
    } else if (err.code === 2) {
        document.getElementById("locationText").innerText = "Location unavailable";
    } else if (err.code === 3) {
        document.getElementById("locationText").innerText = "Request timeout";
    }
}

function success(position) {
    const lat = position.coords.latitude;
    const lon = position.coords.longitude;

    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`)
        .then(res => res.json())
        .then(data => {
            document.getElementById("locationText").innerText =
                data.address.city || data.address.town || data.address.state || "Unknown location";
        });
}

function error(err) {
    console.log(err); 

    if (err.code === 1) {
        document.getElementById("locationText").innerText = "Permission denied";
    } else if (err.code === 2) {
        document.getElementById("locationText").innerText = "Location unavailable";
    } else if (err.code === 3) {
        document.getElementById("locationText").innerText = "Timeout";
    } else {
        document.getElementById("locationText").innerText = "Unknown error";
    }
}
</script>
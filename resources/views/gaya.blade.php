<style>
.navbar{box-shadow:0 8px 24px rgba(80,13,32,.1)}
.page-intro{background:radial-gradient(circle at 80% 20%,#8e1524,#1b0a0d 70%);color:#fffaf0;border-radius:0 0 50% 50%/0 0 40px 40px}
.page-intro h1{color:#e5b95c}
.product-card{border:0;border-radius:140px 140px 20px 20px;padding:8px;text-align:center;box-shadow:0 14px 34px rgba(80,13,32,.12);transition:transform .3s,box-shadow .3s;animation:ar-naik .6s ease both}
.product-card:nth-child(2n){animation-delay:.1s}
.product-card:hover{transform:translateY(-10px);box-shadow:0 28px 52px rgba(80,13,32,.28)}
.product-image{overflow:hidden;border-radius:132px 132px 14px 14px}
.product-image img{transition:transform .5s}
.product-card:hover .product-image img{transform:scale(1.08)}
.product-info a{display:inline-block;margin:6px 0 10px;padding:9px 20px;border-radius:99px;background:#500d20;color:#fff;text-decoration:none}
.search-form input{padding:12px 20px;border:1px solid #eadfce;border-radius:99px;font:inherit;box-shadow:0 4px 14px rgba(90,45,30,.08)}
.button{background:linear-gradient(135deg,#8e1524,#500d20);box-shadow:0 8px 18px rgba(80,13,32,.28);transition:transform .2s;cursor:pointer}
.button:hover{transform:translateY(-2px)}
.pd{animation:ar-naik .6s ease both}
.pd-frame{border-radius:200px 200px 20px 20px !important;border:2px solid #e5b95c;box-shadow:0 20px 44px rgba(80,13,32,.2)}
.pd-card{border:0 !important;border-top:5px solid #e5b95c !important;box-shadow:0 20px 44px rgba(80,13,32,.14) !important}
.pd-card h1{font-family:'Playfair Display',serif;color:#500d20}
main>.section>form:not(.search-form){border-top:5px solid #e5b95c !important;box-shadow:0 18px 40px rgba(80,13,32,.14);animation:ar-naik .6s ease both}
.product-card{display:flex;flex-direction:column}
.product-info{flex:1;display:flex;flex-direction:column;align-items:center}
.product-info a{margin-top:auto}
@keyframes ar-naik{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:none}}
@media(prefers-reduced-motion:reduce){.product-card,.pd,main>.section>form:not(.search-form){animation:none}}
@media(max-width:700px){
.navbar{height:auto !important;flex-direction:column;gap:10px;padding:12px 4% !important;position:static !important;text-align:center}
.navbar nav{display:flex !important;flex-wrap:wrap;justify-content:center;gap:8px !important}
.navbar nav a,.navbar nav button{font-size:13px !important;padding:7px 12px;border-radius:99px;background:#f5e8dd !important}
.nav-cta{display:none !important}
.page-intro{padding:36px 16px !important}
.page-intro h1{font-size:34px !important}
main>.section{padding:28px 12px !important}
.search-form{display:grid !important;grid-template-columns:1fr;gap:10px;text-align:center}
.search-form input,.search-form select,.search-form button{width:100%;margin:0 !important;box-sizing:border-box}
.product-grid{grid-template-columns:repeat(2,minmax(0,1fr)) !important;gap:10px !important}
.product-card{border-radius:80px 80px 14px 14px;padding:5px}
.product-image{border-radius:75px 75px 10px 10px}
.product-image img{width:100%}
.product-info{padding:8px 4px !important}
.product-info h3{font-size:15px}
.product-info a{font-size:12px;padding:8px 12px}
.pd{grid-template-columns:1fr !important;padding:20px 14px !important}
.pn{padding-left:12px !important;padding-right:12px !important}
.pn-foto{width:68px !important;height:90px !important}
body{padding-bottom:70px}
}
</style>

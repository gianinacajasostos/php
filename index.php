<?php
require __DIR__.'/includes/db.php';
$productos=$db->query("SELECT id,nombre,descripcion,precio FROM productos WHERE activo=1 AND precio>0 ORDER BY categoria,id")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Happy Pop Dolce · Cheesecakes y alfajores</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
<style>
:root{
  --crema:#fff8f2; --rosa:#f8dde1; --vino:#a51c37; --texto:#6b4a52; --borde:#ecd2d4;
  --max:1200px;
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:"Playfair Display",Georgia,serif;background:var(--crema);color:var(--texto);line-height:1.6}
a{color:inherit;text-decoration:none}
img{max-width:100%;display:block}
.wrap{max-width:var(--max);margin:0 auto;padding:0 24px}
.eyebrow{font-size:.8rem;letter-spacing:.04em;text-transform:uppercase;color:var(--vino);font-weight:500}
h1,h2,h3{color:var(--vino);font-weight:400;line-height:1.1}
h1{font-size:clamp(2.6rem,7vw,5.6rem)}
h2{font-size:clamp(2rem,4.5vw,3.4rem)}
h3{font-size:1.6rem;color:#5a3a43}

/* Botones */
.btn{display:inline-flex;align-items:center;gap:10px;padding:16px 30px;border-radius:999px;border:1px solid var(--vino);font:500 1rem "Playfair Display",serif;cursor:pointer;transition:.2s}
.btn.solido{background:var(--vino);color:#fff}
.btn.solido:hover{background:#85132a}
.btn.borde{color:var(--vino);background:transparent}
.btn.borde:hover{background:var(--vino);color:#fff}
.btn.claro{background:var(--crema);color:var(--vino);border-color:var(--crema)}
:focus-visible{outline:3px solid var(--vino);outline-offset:3px}

/* Encabezado */
header{position:sticky;top:0;z-index:10;background:var(--crema);border-bottom:1px solid var(--borde)}
header .wrap{display:flex;justify-content:space-between;align-items:center;height:72px}
.logo{font-size:1.5rem;color:var(--vino);font-weight:600}
nav{display:flex;gap:28px;font-size:.95rem}
nav a:hover{color:var(--vino)}

/* Hero */
.hero{background:var(--rosa);padding:72px 0 80px}
.hero .wrap{display:grid;grid-template-columns:1.1fr 1fr;gap:48px;align-items:center}
.hero p.sub{font-size:1.25rem;margin:24px 0 32px;max-width:520px}
.hero .acciones{display:flex;gap:16px;flex-wrap:wrap}
.hero small{display:block;margin-top:24px;font-style:italic;font-size:.95rem}
.hero-img{position:relative;padding:0 0 60px}
.hero-img .principal{border-radius:260px 260px 0 0;aspect-ratio:4/4.2;object-fit:cover;width:100%;background:#efc7cc}
.sello{position:absolute;top:-10px;right:-6px;width:150px;height:150px;border-radius:50%;background:var(--crema);border:1px solid var(--vino);display:grid;place-content:center;text-align:center;color:var(--vino);transform:rotate(8deg)}
.sello b{font-size:2rem;font-weight:400;display:block}
.sello span{font-style:italic;font-size:.9rem}
.mini{position:absolute;right:-24px;bottom:0;width:230px;border:8px solid var(--crema);border-radius:22px;transform:rotate(7deg);background:#efc7cc;aspect-ratio:4/3;object-fit:cover}
.lema{position:absolute;left:0;bottom:10px;font-style:italic;font-size:1.4rem;color:var(--vino)}

/* Cinta */
.cinta{background:var(--vino);color:var(--crema);text-align:center;padding:18px 0;letter-spacing:.06em;font-size:1.05rem}

/* Catálogo */
section.bloque{padding:88px 0}
.cat-tabs{display:flex;flex-wrap:wrap;gap:12px;margin:28px 0 0;padding-bottom:36px;border-bottom:1px solid var(--borde)}
.tab{padding:14px 28px;border-radius:999px;border:1px solid var(--borde);background:transparent;color:var(--vino);font:400 1rem "Playfair Display",serif;cursor:pointer}
.tab[aria-selected="true"]{background:var(--vino);color:#fff;border-color:var(--vino)}
.panel{display:none;padding-top:64px}
.panel.activo{display:block}
.panel-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:12px}
.panel-head .precio{color:var(--vino);font-size:1.15rem}
.panel > p.lead{margin-bottom:32px;font-size:1.1rem}
.grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:32px}
.card figure{border-radius:20px;overflow:hidden;background:#efc7cc;aspect-ratio:1/1}
.card img{width:100%;height:100%;object-fit:cover}
.card h3{margin-top:14px;font-size:1.3rem}

/* Regalo */
.regalo{background:var(--rosa);padding:96px 0}
.regalo .wrap,.encargo .wrap{display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:center}
.regalo figure{border-radius:200px;overflow:hidden;background:#efc7cc;aspect-ratio:4/3.2}
.regalo img,.encargo img{width:100%;height:100%;object-fit:cover}
.regalo figcaption{margin-top:14px;font-size:.8rem;text-transform:uppercase;color:var(--vino)}
.regalo h2{margin:12px 0 20px}
.regalo h3,.encargo h3{font-size:1.5rem;color:var(--vino);margin:24px 0 4px}
.regalo .btn{margin-top:20px}

/* Por encargo */
.encargo{padding:88px 0}
.encargo .wrap{grid-template-columns:1fr 1.3fr;gap:80px}
.encargo figure{border-radius:20px;overflow:hidden;background:#efc7cc;aspect-ratio:3/2}
.encargo .btn{margin-top:20px}

/* Más antojos */
.antojos-grid{display:grid;grid-template-columns:1fr 1.8fr;gap:40px;margin-top:40px}
.antojos-grid figure{border-radius:16px;overflow:hidden;background:#efc7cc;aspect-ratio:16/9;margin-bottom:20px}
.antojos-grid .item:first-child figure{aspect-ratio:1/.7}
.antojos-grid img{width:100%;height:100%;object-fit:cover}
.link-precio{display:flex;justify-content:space-between;align-items:center;color:var(--vino);font-size:1.35rem;margin-top:20px}
.flecha{width:42px;height:42px;border:1px solid var(--borde);border-radius:50%;display:grid;place-items:center}

/* Pedido */
.pedido{background:var(--rosa);padding:88px 0}
.pedido-top{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;margin-bottom:48px}
.pasos{display:grid;grid-template-columns:repeat(3,1fr);gap:50px}
.pasos div{border-top:1px solid var(--vino);padding-top:28px}
.pasos .n{font-size:2.6rem;color:var(--vino)}
.pasos h3{font-weight:400;margin:24px 0 12px;font-size:1.8rem}

/* Contacto */
.contacto{padding:88px 0}
.contacto-top{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;flex-wrap:wrap;margin-bottom:40px}
.contacto-top p{max-width:360px}
.redes{display:grid;grid-template-columns:repeat(3,1fr);gap:30px}
.red{border:1px solid var(--borde);border-radius:26px;padding:32px;display:block;transition:.2s}
.red:hover{border-color:var(--vino)}
.red .fila{display:flex;justify-content:space-between;color:var(--vino);font-size:1.5rem}
.red small{display:block;margin-top:22px;font-size:.95rem}
.red strong{display:block;font-size:2rem;font-weight:400;color:var(--vino);margin:6px 0 16px}

/* Cierre */
.cierre{background:var(--vino);color:var(--crema);padding:90px 0}
.cierre .wrap{display:flex;justify-content:space-between;align-items:center;gap:30px;flex-wrap:wrap}
.cierre h2{color:var(--crema)}
.cierre p{margin-top:16px;letter-spacing:.06em}
footer{background:var(--vino);color:#e9b7c0;text-align:center;padding:0 0 28px;font-size:.85rem}

@media(max-width:860px){
  nav{display:none}
  .hero .wrap,.regalo .wrap,.encargo .wrap,.antojos-grid,.pasos,.redes{grid-template-columns:1fr}
  .grid3{grid-template-columns:1fr 1fr}
  .mini{width:160px;right:0}
  .sello{width:120px;height:120px}
}
@media(max-width:520px){.grid3{grid-template-columns:1fr}}

/* Pedido en línea */
.form-pedido{display:grid;grid-template-columns:1.3fr 1fr;gap:32px;margin-top:32px}
.fila-prod{display:grid;grid-template-columns:1fr auto 80px;gap:14px;align-items:center;padding:14px 0;border-bottom:1px solid var(--borde)}
.fila-prod small{display:block;font-size:.85rem}
.fila-prod em{color:var(--vino);font-style:normal;font-weight:600}
.form-pedido input,.form-pedido textarea{width:100%;padding:12px 14px;margin-bottom:12px;border:1px solid var(--borde);border-radius:12px;font:inherit;background:#fff}
.aviso{padding:14px 18px;border-radius:12px;margin:18px 0}
.aviso.ok{background:#e6f4ea;color:#1e5c2e}.aviso.err{background:#fde8e8;color:#8a1c1c}
@media(max-width:800px){.form-pedido{grid-template-columns:1fr}}
</style>
</head>
<body>

<header>
  <div class="wrap">
    <a class="logo" href="#inicio">Happy Pop</a>
    <nav>
      <a href="#catalogo">Catálogo</a>
      <a href="#regalos">Regalos</a>
      <a href="#encargo">Por encargo</a>
      <a href="#pedir">Pedir en línea</a>
      <a href="#pedido">Cómo pedir</a>
      <a href="#contacto">Contacto</a>
    </nav>
    <a class="btn solido" href="https://wa.me/51986647433" target="_blank" rel="noopener">Pedir por WhatsApp</a>
  </div>
</header>

<main id="inicio">
  <!-- HERO -->
  <section class="hero">
    <div class="wrap">
      <div>
        <p class="eyebrow">Un poquito de dulce, mucha alegría</p>
        <h1>La felicidad se sirve de postre.</h1>
        <p class="sub">Cheesecakes, alfajores y pequeños antojos para regalar, compartir o quedártelos todos.</p>
        <div class="acciones">
          <a class="btn solido" href="#catalogo">Explorar el catálogo ↗</a>
          <a class="btn borde" href="https://wa.me/51986647433" target="_blank" rel="noopener">Hablemos de tu pedido ↗</a>
        </div>
        <small>Precios en soles peruanos · Consulta disponibilidad</small>
      </div>
      <div class="hero-img">
        <img onerror="this.style.display='none'" class="principal" src="img/maracuya.jpg" alt="Cheesecake de maracuyá en vaso Happy Cup">
        <div class="sello"><span>CHEESECAKES</span><b>S/ 8.00</b><span>cada uno ♥</span></div>
        <img onerror="this.style.display='none'" class="mini" src="img/alfajores-mini.jpg" alt="Alfajores con azúcar impalpable">
        <p class="lema">♡ Un antojo, una sonrisa.</p>
      </div>
    </div>
  </section>

  <div class="cinta">PRUEBA · COMPARTE · SONRÍE</div>

  <!-- CATÁLOGO -->
  <section class="bloque" id="catalogo">
    <div class="wrap">
      <p class="eyebrow">El catálogo Happy Pop Dolce</p>
      <h2>¿Qué se te antoja hoy?</h2>

      <div class="cat-tabs" role="tablist">
        <button class="tab" role="tab" aria-selected="true" data-target="p-cheese">Cheesecakes</button>
        <button class="tab" role="tab" aria-selected="false" data-target="p-alfajores">Alfajores</button>
        <button class="tab" role="tab" aria-selected="false" data-target="p-antojos">Más antojos</button>
        <button class="tab" role="tab" aria-selected="false" data-target="p-regalos">Regalos</button>
        <button class="tab" role="tab" aria-selected="false" data-target="p-encargo">Por encargo</button>
      </div>

      <!-- Cheesecakes -->
      <div class="panel activo" id="p-cheese">
        <div class="panel-head">
          <h2>Seis formas de decir: ¡qué rico!</h2>
        </div>
        <p class="lead">Cheesecakes · Elige tu sabor favorito.</p>
        <p class="precio" style="text-align:right;margin:-48px 0 32px;color:var(--vino)">Todos a S/ 8.00 cada uno</p>
        <div class="grid3">
          <article class="card"><figure><img onerror="this.style.display='none'" src="img/cheese-maracuya.jpg" alt="Cheesecake de maracuyá"></figure><h3>Maracuyá</h3></article>
          <article class="card"><figure><img onerror="this.style.display='none'" src="img/cheese-oreo.jpg" alt="Cheesecake de Oreo"></figure><h3>Oreo</h3></article>
          <article class="card"><figure><img onerror="this.style.display='none'" src="img/cheese-mango.jpg" alt="Cheesecake de mango"></figure><h3>Mango</h3></article>
          <article class="card"><figure><img onerror="this.style.display='none'" src="img/cheesecake-4.jpg" alt="Cheesecake sabor 4"></figure><h3>Sabor 4</h3></article>
          <article class="card"><figure><img onerror="this.style.display='none'" src="img/cheesecake-5.jpg" alt="Cheesecake sabor 5"></figure><h3>Sabor 5</h3></article>
          <article class="card"><figure><img onerror="this.style.display='none'" src="img/cheesecake-6.jpg" alt="Cheesecake sabor 6"></figure><h3>Sabor 6</h3></article>
        </div>
      </div>

      <!-- Alfajores -->
      <div class="panel" id="p-alfajores">
        <h2>Alfajores para compartir</h2>
        <p class="lead" style="margin-top:12px">Consulta presentaciones y precios por WhatsApp.</p>
        <div class="grid3">
          <article class="card"><figure><img onerror="this.style.display='none'" src="img/alfajores.jpg" alt="Alfajores"></figure><h3>Alfajores clásicos</h3></article>
        </div>
      </div>

      <!-- Más antojos -->
      <div class="panel" id="p-antojos">
        <h2>Siempre hay lugar para otro antojo.</h2>
        <p class="lead" style="margin-top:12px">Descubre los roles y la colección de postres cuchareables. Escríbenos para conocer las opciones disponibles y sus precios.</p>
        <div class="antojos-grid">
          <div class="item">
            <figure><img onerror="this.style.display='none'" src="img/roles-canela.jpg" alt="Roles de canela"></figure>
            <h3>Roles de canela</h3>
            <p>Consulta la presentación disponible para tu pedido.</p>
            <a class="link-precio" href="https://wa.me/51986647433?text=Hola%2C%20quisiera%20consultar%20el%20precio%20de%20los%20roles%20de%20canela" target="_blank" rel="noopener">Consultar precio <span class="flecha">↗</span></a>
          </div>
          <div class="item">
            <figure><img onerror="this.style.display='none'" src="img/cuchareables.jpg" alt="Postres cuchareables"></figure>
            <h3>Postres cuchareables</h3>
            <p>Nueva colección. Consulta los sabores y las presentaciones disponibles.</p>
            <a class="link-precio" href="https://wa.me/51986647433?text=Hola%2C%20quisiera%20consultar%20los%20postres%20cuchareables" target="_blank" rel="noopener">Consultar precio <span class="flecha">↗</span></a>
          </div>
        </div>
      </div>

      <!-- Regalos / Por encargo (atajos) -->
      <div class="panel" id="p-regalos">
        <h2>Regalos dulces</h2>
        <p class="lead" style="margin-top:12px">Mira nuestra selección de regalos más abajo.</p>
        <a class="btn solido" href="#regalos">Ver regalos ↗</a>
      </div>
      <div class="panel" id="p-encargo">
        <h2>Pedidos por encargo</h2>
        <p class="lead" style="margin-top:12px">Postres grandes para compartir en la mesa.</p>
        <a class="btn solido" href="#encargo">Ver opciones ↗</a>
      </div>
    </div>
  </section>

  <!-- REGALO -->
  <section class="regalo" id="regalos">
    <div class="wrap">
      <figure>
        <img onerror="this.style.display='none'" src="img/regalo-flores.jpg" alt="Caja de 4 alfajores decorados con flores amarillas">
        <figcaption>Alfajores decorados · Caja de 4</figcaption>
      </figure>
      <div>
        <p class="eyebrow">Pequeños detalles, grandes sonrisas</p>
        <h2>Dilo con flores. Y alfajores.</h2>
        <p>Una caja de 4 alfajores decorados con flores amarillas. Un detalle dulce para esa persona que tienes en mente.</p>
        <h3>Consultar precio</h3>
        <p>Consulta la disponibilidad de esta presentación.</p>
        <a class="btn solido" href="https://wa.me/51986647433?text=Hola%2C%20quisiera%20consultar%20la%20caja%20de%204%20alfajores" target="_blank" rel="noopener">Consultar este regalo ↗</a>
      </div>
    </div>
  </section>

  <!-- POR ENCARGO -->
  <section class="encargo" id="encargo">
    <div class="wrap">
      <figure><img onerror="this.style.display='none'" src="img/pie-limon.jpg" alt="Pie de limón de 20 cm"></figure>
      <div>
        <p class="eyebrow">Para llevar a la mesa</p>
        <h2>Pie de limón · 20 cm</h2>
        <p style="margin-top:16px">¿Te gustaría pedirlo para compartir? Pregúntanos por esta opción por encargo.</p>
        <h3>Consultar disponibilidad y precio</h3>
        <a class="btn borde" href="https://wa.me/51986647433?text=Hola%2C%20quisiera%20encargar%20un%20pie%20de%20lim%C3%B3n%20de%2020%20cm" target="_blank" rel="noopener">Consultar por encargo ↗</a>
      </div>
    </div>
  </section>

  <!-- PEDIDO EN LÍNEA (conectado a la base de datos) -->
  <section class="bloque" id="pedir">
    <div class="wrap">
      <p class="eyebrow">Sin vueltas</p>
      <h2>Haz tu pedido en línea</h2>
      <?php if(!empty($_GET['ok'])): ?><div class="aviso ok">¡Gracias! Tu pedido N.º <?= (int)$_GET['ok'] ?> fue registrado. Te escribiremos por WhatsApp para confirmarlo.</div><?php endif; ?>
      <?php if(!empty($_GET['err'])): ?><div class="aviso err"><?= htmlspecialchars($_GET['err']) ?></div><?php endif; ?>
      <form class="form-pedido" method="post" action="pedido.php">
        <div class="lista-prod">
          <?php foreach($productos as $p): ?>
          <label class="fila-prod">
            <span><b><?= htmlspecialchars($p['nombre']) ?></b><small><?= htmlspecialchars((string)$p['descripcion']) ?></small></span>
            <em>S/ <?= number_format($p['precio'],2) ?></em>
            <input type="number" min="0" max="50" value="0" name="cant[<?= (int)$p['id'] ?>]" aria-label="Cantidad de <?= htmlspecialchars($p['nombre']) ?>">
          </label>
          <?php endforeach; ?>
          <?php if(!$productos): ?><p>Por ahora no hay productos disponibles en línea. Escríbenos por WhatsApp.</p><?php endif; ?>
        </div>
        <div class="datos">
          <input name="nombre" placeholder="Tu nombre completo" required>
          <input name="telefono" placeholder="Tu celular (WhatsApp)" required>
          <input type="date" name="fecha" min="<?= date('Y-m-d') ?>">
          <input name="direccion" placeholder="Dirección o punto de entrega">
          <textarea name="notas" rows="3" placeholder="Notas (dedicatoria, detalles...)"></textarea>
          <button class="btn solido" type="submit">Enviar pedido</button>
        </div>
      </form>
    </div>
  </section>

  <!-- CÓMO HAGO MI PEDIDO -->
  <section class="pedido" id="pedido">
    <div class="wrap">
      <p class="eyebrow">Tu próxima sonrisa empieza aquí</p>
      <div class="pedido-top">
        <h2>¿Cómo hago mi pedido?</h2>
        <a class="btn solido" href="https://wa.me/51986647433" target="_blank" rel="noopener">Escribir por WhatsApp ↗</a>
      </div>
      <div class="pasos">
        <div><span class="n">01</span><h3>Elige tu antojo</h3><p>Revisa el catálogo y apunta los productos, sabores y cantidades que te gustaría pedir.</p></div>
        <div><span class="n">02</span><h3>Escríbenos</h3><p>Cuéntanos tu selección por WhatsApp al 986 647 433. Si es un regalo, menciónalo en tu mensaje.</p></div>
        <div><span class="n">03</span><h3>Confirma los detalles</h3><p>Consulta disponibilidad, precio final y cómo coordinar tu pedido directamente con Happy Pop.</p></div>
      </div>
    </div>
  </section>

  <!-- CONTACTO -->
  <section class="contacto" id="contacto">
    <div class="wrap">
      <p class="eyebrow">Sigamos compartiendo lo dulce</p>
      <div class="contacto-top">
        <h2>Nos vemos en Happy Pop.</h2>
        <p>Mira nuestros postres en redes o escríbenos para resolver tus dudas.</p>
      </div>
      <div class="redes">
        <a class="red" href="https://wa.me/51986647433" target="_blank" rel="noopener">
          <div class="fila"><span>💬</span><span>↗</span></div>
          <small>WhatsApp</small><strong>986 647 433</strong><small>Consultas y pedidos</small>
        </a>
        <a class="red" href="https://www.instagram.com/happypop_dolce/" target="_blank" rel="noopener">
          <div class="fila"><span>◎</span><span>↗</span></div>
          <small>Instagram</small><strong>@happypop_dolce</strong><small>Más dulces en nuestro perfil</small>
        </a>
        <a class="red" href="https://www.facebook.com/" target="_blank" rel="noopener">
          <div class="fila"><span>f</span><span>↗</span></div>
          <small>Facebook</small><strong>Happy pop</strong><small>También nos encuentras aquí</small>
        </a>
      </div>
    </div>
  </section>

  <!-- CIERRE -->
  <section class="cierre">
    <div class="wrap">
      <div>
        <h2>Tu próximo antojo tiene nombre.</h2>
        <p>PRUEBA · COMPARTE · SONRÍE</p>
      </div>
      <a class="btn claro" href="https://wa.me/51986647433" target="_blank" rel="noopener">Pedir a Happy Pop ↗</a>
    </div>
  </section>
</main>
<footer>© 2026 Happy Pop Dolce</footer>

<script>
// Pestañas del catálogo
const tabs = document.querySelectorAll('.tab');
const panels = document.querySelectorAll('.panel');
tabs.forEach(tab => {
  tab.addEventListener('click', () => {
    tabs.forEach(t => t.setAttribute('aria-selected', t === tab));
    panels.forEach(p => p.classList.toggle('activo', p.id === tab.dataset.target));
  });
});
</script>
</body>
</html>
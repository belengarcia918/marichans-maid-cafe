<!doctype html>

<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffc2c7">


<title>Marichan's Maid Café · Menú</title>

<!-- Fuentes -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bree+Serif&family=Fredoka:wght@500;600;700&family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

<!-- Bootstrap local -->
<link href="{{ asset('css/bootstrap/bootstrap.min.css') }}" rel="stylesheet">

<!-- Bootstrap Icons local -->
<link href="{{ asset('icons/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">

<!-- CSS propio -->
<link href="{{ asset('css/menu.css') }}" rel="stylesheet">

</head>


<body>


<!-- ENCABEZADO -->
<header class="site-header">
<div class="container text-center py-4 py-md-5">

<img
                class="brand-logo"
                src="{{ asset('images/logo.png') }}"
                alt="Marichan's Maid Café"
            >

<p class="brand-subtitle mb-0">
Un pequeño antojo, un momento feliz
</p>

</div>
</header>

<!-- MENÚ -->
<main class="container menu-container pb-5">

<div class="text-center section-intro">
<span class="eyebrow">Hecho con cariño</span>

<h1 class="page-title">Nuestro menú</h1>

<p class="text-muted">
Elegí tus favoritos y calculá cuánto sería tu pedido.
</p>
</div>

<!-- NAVEGACIÓN POR CATEGORÍAS -->
<nav
            class="category-nav d-flex flex-wrap justify-content-center gap-2 mb-5"
            aria-label="Secciones del menú"
        >
<a href="#dulces" class="btn category-pill">
<i class="bi bi-cake2"></i>
Dulces
</a>

<a href="#salados" class="btn category-pill">
<i class="bi bi-egg-fried"></i>
Salados
</a>

<a href="#bebidas" class="btn category-pill">
<i class="bi bi-cup-hot"></i>
Bebidas
</a>

<a href="#combos" class="btn category-pill">
<i class="bi bi-gift"></i>
Combos
</a>
</nav>

<!-- DULCES -->
<section id="dulces" class="menu-section">

<div class="section-heading">
<span class="section-icon">
<i class="bi bi-cake2"></i>
</span>

<div>
<h2>Dulces</h2>
<p>Un mimo para acompañar el día</p>
</div>
</div>

<div class="row g-3 g-lg-4">

@foreach ([
['Brownie con helado', 3500],
['Waffle con helado', 4000],
['Pan relleno de dulce de leche', 3000],
] as $item)

<div class="col-12 col-sm-6 col-lg-4">

<article class="product-card h-100">

<div class="product-image-placeholder">
<i class="bi bi-image"></i>
<small>Imagen próximamente</small>
</div>

<div class="product-info">

<h3>{{ $item[0] }}</h3>

<div class="product-bottom">

<strong class="product-price">
${{ number_format($item[1], 0, ',', '.') }}
</strong>

<button
                                        class="btn add-button"
                                        type="button"
                                        data-name="{{ $item[0] }}"
                                        data-price="{{ $item[1] }}"
                                        data-type="regular"
                                    >
Agregar
<i class="bi bi-plus-lg"></i>
</button>

</div>

</div>

</article>

</div>

@endforeach

</div>

</section>

<!-- SALADOS -->
<section id="salados" class="menu-section">

<div class="section-heading">
<span class="section-icon">
<i class="bi bi-egg-fried"></i>
</span>

<div>
<h2>Salados</h2>
<p>Pequeños bocados para disfrutar</p>
</div>
</div>

<div class="row g-3 g-lg-4">

@foreach ([
['Dumpling', 2000],
['Onigiri', 2000],
] as $item)

<div class="col-12 col-sm-6 col-lg-4">

<article class="product-card h-100">

<div class="product-image-placeholder">
<i class="bi bi-image"></i>
<small>Imagen próximamente</small>
</div>

<div class="product-info">

<h3>{{ $item[0] }}</h3>

<div class="product-bottom">

<strong class="product-price">
${{ number_format($item[1], 0, ',', '.') }}
</strong>

<button
                                        class="btn add-button"
                                        type="button"
                                        data-name="{{ $item[0] }}"
                                        data-price="{{ $item[1] }}"
                                        data-type="regular"
                                    >
Agregar
<i class="bi bi-plus-lg"></i>
</button>

</div>

</div>

</article>

</div>

@endforeach

</div>

</section>

<!-- BEBIDAS -->
<section id="bebidas" class="menu-section">

<div class="section-heading">
<span class="section-icon">
<i class="bi bi-cup-hot"></i>
</span>

<div>
<h2>Bebidas</h2>
<p>Algo rico para tomar</p>
</div>
</div>

<div class="row g-3 g-lg-4">

@foreach ([
['Café', 1800],
['Café con leche', 2300],
['Té', 1500],
['Té con leche', 2000],
['Vaso de agua saborizada de naranja', 2000],
['Vaso de Coca-Cola', 2200],
['Té de boba', 4000],
] as $item)

<div class="col-12 col-sm-6 col-lg-4">

<article class="product-card h-100">

<div class="product-image-placeholder">
<i class="bi bi-image"></i>
<small>Imagen próximamente</small>
</div>

<div class="product-info">

<h3>{{ $item[0] }}</h3>

<div class="product-bottom">

<strong class="product-price">
${{ number_format($item[1], 0, ',', '.') }}
</strong>

<button
                                        class="btn add-button"
                                        type="button"
                                        data-name="{{ $item[0] }}"
                                        data-price="{{ $item[1] }}"
                                        data-type="regular"
                                    >
Agregar
<i class="bi bi-plus-lg"></i>
</button>

</div>

</div>

</article>

</div>

@endforeach

</div>

</section>

<!-- COMBOS -->
<section id="combos" class="menu-section">

<div class="section-heading">
<span class="section-icon">
<i class="bi bi-gift"></i>
</span>

<div>
<h2>Combos</h2>
<p>Combinaciones especiales a precio fijo</p>
</div>
</div>

<div class="combo-note mb-3">
Los combos mantienen siempre su precio y no participan del descuento.
</div>

<div class="row g-3 g-lg-4">

@foreach ([
['Café + brownie', 5000],
['Café + waffle', 5500],
['Agua saborizada + 2 dumplings/onigiris', 5500],
['Coca-Cola + 2 dumplings/onigiris', 5700],
] as $item)

<div class="col-12 col-sm-6 col-lg-4">

<article class="product-card combo-card h-100">

<div class="product-image-placeholder">
<i class="bi bi-image"></i>
<small>Imagen próximamente</small>
</div>

<div class="product-info">

<span class="combo-label">COMBO</span>

<h3>{{ $item[0] }}</h3>

<div class="product-bottom">

<strong class="product-price">
${{ number_format($item[1], 0, ',', '.') }}
</strong>

<button
                                        class="btn add-button"
                                        type="button"
                                        data-name="{{ $item[0] }}"
                                        data-price="{{ $item[1] }}"
                                        data-type="combo"
                                    >
Agregar
<i class="bi bi-plus-lg"></i>
</button>

</div>

</div>

</article>

</div>

@endforeach

</div>

</section>

</main>

<!-- PIE DE PÁGINA -->
<footer class="site-footer text-center py-4">

<p class="mb-1">
Marichan's Maid Café
</p>

<small>
Gracias por visitarnos
</small>

</footer>

<!-- RESUMEN DEL PEDIDO -->
<div class="order-dock" id="orderDock">

<div class="container">

<button
                class="order-dock-toggle"
                id="orderToggle"
                type="button"
                aria-expanded="false"
                aria-controls="orderDetails"
            >

<span class="order-dock-icon">
<i class="bi bi-bag"></i>
</span>

<span class="order-dock-label">
<strong>Mi pedido</strong>
<small id="itemCount">0 productos</small>
</span>

<span class="order-dock-total" id="dockTotal">
$0
</span>

<span class="order-chevron" id="orderChevron">
<i class="bi bi-chevron-up"></i>
</span>

</button>

<!-- DETALLE DEL PEDIDO -->
<div class="order-details d-none" id="orderDetails">

<div class="order-details-header">

<div>
<h2>Tu pedido</h2>
<p class="mb-0">
Este cálculo es orientativo y no se guarda.
</p>
</div>

<button
                        class="clear-order"
                        id="clearOrder"
                        type="button"
                    >
Vaciar
</button>

</div>

<!-- PRODUCTOS AGREGADOS -->
<div id="orderItems" class="order-items">

<p class="empty-order mb-0">
Todavía no agregaste productos.
</p>

</div>

<!-- CÁLCULO DE PRECIOS -->
<div class="order-calculation">

<div class="calculation-line">
<span>Productos individuales</span>
<strong id="regularSubtotal">$0</strong>
</div>

<div class="calculation-line discount-line">
<span>Descuento (10%)</span>
<strong id="discountAmount">−$0</strong>
</div>

<div class="calculation-line">
<span>Combos (sin descuento)</span>
<strong id="comboSubtotal">$0</strong>
</div>

<div class="calculation-line total-line">
<span>Total estimado</span>
<strong id="grandTotal">$0</strong>
</div>

<p class="discount-hint mb-0" id="discountHint">
Sumá $7.000 en productos individuales para activar
el 10% de descuento. Los combos no cuentan para el mínimo.
</p>

</div>

</div>

</div>

</div>

<footer class="site-footer text-center py-4">

    <p class="mb-2">
        Marichan's Maid Café
    </p>

    <a
        href="https://www.instagram.com/maricha_maidcafe_fsa/"
        class="instagram-link"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Visitar nuestro Instagram"
    >
        <i class="bi bi-instagram"></i>
        <span>Seguinos en Instagram</span>
    </a>

    <div class="mt-2">
        <small>Gracias por visitarnos</small>
    </div>

</footer>

<!-- JAVASCRIPT -->
<script src="{{ asset('js/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/menu.js') }}"></script>

</body>
</html>
<x-layout title="Menú | Marichan Maid Café">
    

    <div class="container my-4">
        <div id="carouselPeek"
            class="carousel slide carousel-peek"
            data-bs-ride="carousel"
            data-bs-interval="3000"
            style="--bs-carousel-items-peek: 3rem; --bs-carousel-items-gap: 1rem;">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0"></h5>

                <div>
                    <button class="btn-icon btn-sm"
                            type="button"
                            data-bs-target="#carouselPeek"
                            data-bs-slide="prev"
                            aria-label="Imagen anterior">
                        <i class="bi bi-chevron-left"></i>
                    </button>

                    <button class="btn-icon btn-sm"
                            type="button"
                            data-bs-target="#carouselPeek"
                            data-bs-slide="next"
                            aria-label="Imagen siguiente">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            </div>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('images/carousel/carousel1.png') }}"
                        class="d-block w-100"
                        alt="Promoción 1">
                </div>

                <div class="carousel-item">
                    <img src="{{ asset('images/carousel/carousel2.png') }}"
                        class="d-block w-100"
                        alt="Promoción 2">
                </div>

                <!--<div class="carousel-item">
                    <img src="{{ asset('images/carousel/paisaje.jpg') }}"
                        class="d-block w-100"
                        alt="Promoción 3">
                </div>-->
            </div>
        </div>
    </div>


    <!-- CONTENEDOR DE IMAGEN -->
    <section class="container my-4">
        <div class="imagen-banner">
            <img src="{{ asset('images/menu_titulo.png') }}" alt="Menu">
        </div>
    </section>

    
<!-- MENÚ POR CATEGORÍAS -->
    <section class="menu-categorias container my-5">

        <div class="text-center mb-4 titulo2">
            <p>Elegí tus favoritos</p>
        </div>

        <div class="accordion" id="menuCategorias">

            <!-- BEBIDAS -->
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#bebidas"
                        aria-expanded="false" aria-controls="bebidas">
                        Bebidas
                    </button>
                </h3>

                <div id="bebidas" class="accordion-collapse collapse"
                    data-bs-parent="#menuCategorias">
                    <div class="accordion-body">

                        @foreach ([
                            ['Café (caliente/frío)', 1800],
                            ['Café con leche (caliente/frío)', 2300],
                            ['Té (caliente/frío)', 1500],
                            ['Té con leche (caliente/frío)', 2000],
                            ['Vaso de agua saborizada de naranja', 2000],
                            ['Vaso de Coca-Cola', 2200],
                            ['Té de boba', 4000],
                        ] as $item)

                            <div class="producto-menu">
                                <span class="producto-nombre">{{ $item[0] }}</span>
                                <strong class="producto-precio">${{ number_format($item[1], 0, ',', '.') }}</strong>
                                <button class="add-button" type="button"
                                    data-name="{{ $item[0] }}"
                                    data-price="{{ $item[1] }}"
                                    data-type="regular">
                                    Agregar +
                                </button>
                            </div>

                        @endforeach

                    </div>
                </div>
            </div>

            <!-- DULCES -->
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#dulces"
                        aria-expanded="false" aria-controls="dulces">
                        Dulces
                    </button>
                </h3>

                <div id="dulces" class="accordion-collapse collapse"
                    data-bs-parent="#menuCategorias">
                    <div class="accordion-body">

                        @foreach ([
                            ['Brownie con helado', 3500],
                            ['Waffle con helado', 4000],
                            ['Pan relleno de dulce de leche', 3000],
                        ] as $item)

                            <div class="producto-menu">
                                <span class="producto-nombre">{{ $item[0] }}</span>
                                <strong class="producto-precio">${{ number_format($item[1], 0, ',', '.') }}</strong>
                                <button class="add-button" type="button"
                                    data-name="{{ $item[0] }}"
                                    data-price="{{ $item[1] }}"
                                    data-type="regular">
                                    Agregar +
                                </button>
                            </div>

                        @endforeach

                    </div>
                </div>
            </div>

            <!-- SALADOS -->
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#salados"
                        aria-expanded="false" aria-controls="salados">
                        Salados
                    </button>
                </h3>

                <div id="salados" class="accordion-collapse collapse"
                    data-bs-parent="#menuCategorias">
                    <div class="accordion-body">

                        @foreach ([
                            ['Dumpling', 2000],
                            ['Onigiri', 2000],
                        ] as $item)

                            <div class="producto-menu">
                                <span class="producto-nombre">{{ $item[0] }}</span>
                                <strong class="producto-precio">${{ number_format($item[1], 0, ',', '.') }}</strong>
                                <button class="add-button" type="button"
                                    data-name="{{ $item[0] }}"
                                    data-price="{{ $item[1] }}"
                                    data-type="regular">
                                    Agregar +
                                </button>
                            </div>

                        @endforeach

                    </div>
                </div>
            </div>

            <!-- COMBOS -->
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#combos"
                        aria-expanded="false" aria-controls="combos">
                        Combos
                    </button>
                </h3>

                <div id="combos" class="accordion-collapse collapse"
                    data-bs-parent="#menuCategorias">
                    <div class="accordion-body">

                        <p class="nota-combos">
                            Los combos no participan del descuento.
                        </p>

                        @foreach ([
                            ['Café + brownie', 5000],
                            ['Café + waffle', 5500],
                            ['Agua saborizada + 2 dumplings/onigiris', 5500],
                            ['Coca-Cola + 2 dumplings/onigiris', 5700],
                        ] as $item)

                            <div class="producto-menu">
                                <span class="producto-nombre">{{ $item[0] }}</span>
                                <strong class="producto-precio">${{ number_format($item[1], 0, ',', '.') }}</strong>
                                <button class="add-button" type="button"
                                    data-name="{{ $item[0] }}"
                                    data-price="{{ $item[1] }}"
                                    data-type="combo">
                                    Agregar +
                                </button>
                            </div>

                        @endforeach

                    </div>
                </div>
            </div>

        </div>
    </section>


<!-- CARRITO -->
    <div class="order-dock" id="orderDock">

        <div class="container">

            <button class="order-dock-toggle"
                id="orderToggle"
                type="button"
                aria-expanded="false"
                aria-controls="orderDetails">

                <span class="order-dock-icon">+</span>

                <span class="order-dock-label">
                    <strong>Mi pedido</strong>
                    <small id="itemCount">0 productos</small>
                </span>

                <strong class="order-dock-total" id="dockTotal">$0</strong>

                <span class="order-chevron" id="orderChevron">⌃</span>

            </button>

            <div class="order-details d-none" id="orderDetails">

                <div class="order-details-header">
                    <div>
                        <h2>Tu pedido</h2>
                        <p>Este cálculo es orientativo y no se guarda.</p>
                    </div>

                    <button class="clear-order" id="clearOrder" type="button">
                        Vaciar pedido
                    </button>
                </div>

                <div id="orderItems" class="order-items">
                    <p class="empty-order mb-0">
                        Todavía no agregaste productos.
                    </p>
                </div>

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



</x-layout>
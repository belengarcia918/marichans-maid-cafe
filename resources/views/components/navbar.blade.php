
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container-fluid">

        <!-- LOGO -->
        <a class="navbar-brand" href="#">
            <img src="{{ asset('images/logo_transparente.png') }}"
                 alt="Marichan Maid Café"
                 class="navbar-logo">
        </a>

        <!-- BOTÓN HAMBURGUESA -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContenido"
                aria-controls="navbarContenido"
                aria-expanded="false"
                aria-label="Abrir navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- CONTENIDO DEL NAVBAR -->
        <div class="collapse navbar-collapse" id="navbarContenido">

            <!-- LINKS -->
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="#"><strong>Inicio</strong></a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#"><strong>Menú</strong></a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#"><strong>Contacto</strong></a>
                </li>
            </ul>

            <!-- BUSCADOR -->
            <form class="d-flex ms-lg-4 mt-3 mt-lg-0"
                  role="search">

                <input class="form-control me-2"
                       type="search"
                       placeholder="Buscar..."
                       aria-label="Buscar">

                <button class="btn btn-outline-light"
                        type="submit"
                        aria-label="Buscar">
                    <i class="bi bi-search"></i>
                </button>

            </form>

        </div>
    </div>
</nav>

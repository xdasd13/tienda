<?= $header; ?>

<div class="container">
  <!-- Hero Section Mejorada -->
  <section class="hero-section rounded-3 p-4 p-md-5 mb-5" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1607082350899-7e105aa886ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; color: white;">
    <div class="row align-items-center min-vh-50">
      <div class="col-lg-7">
        <h1 class="display-4 fw-bold mb-3">Bienvenido a MultiProductos</h1>
        <p class="lead mb-4">Tu tienda virtual de confianza para electrónicos, productos deportivos y artículos para el hogar.</p>
        <a href="<?= base_url("productos"); ?>" class="btn btn-primary btn-lg px-4 py-2">Explorar Productos</a>
      </div>
      <div class="col-lg-5 d-none d-lg-block text-center">
        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" class="img-fluid rounded shadow" alt="Productos destacados">
      </div>
    </div>
  </section>

  <!-- Categorías Mejoradas -->
  <section class="mb-5">
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-3">Nuestras Categorías</h2>
      <p class="text-muted">Descubre nuestra amplia gama de productos organizados por categorías</p>
    </div>
    
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card category-card h-100 text-center border-0 shadow-sm">
          <div class="card-img-wrapper" style="height: 200px; overflow: hidden;">
            <img src="https://images.unsplash.com/photo-1468495244123-6c6c332eeece?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top h-100 object-fit-cover" alt="Electrónicos">
          </div>
          <div class="card-body py-4">
            <h5 class="card-title fw-bold">Electrónicos</h5>
            <p class="card-text text-muted">Las mejores marcas de tecnología y electrónica para tu entretenimiento y productividad.</p>
            <a href="<?= base_url("productos"); ?>" class="btn btn-outline-primary mt-2">Ver productos</a>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card category-card h-100 text-center border-0 shadow-sm">
          <div class="card-img-wrapper" style="height: 200px; overflow: hidden;">
            <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top h-100 object-fit-cover" alt="Deportivos">
          </div>
          <div class="card-body py-4">
            <h5 class="card-title fw-bold">Productos Deportivos</h5>
            <p class="card-text text-muted">Equipamiento y ropa deportiva de las marcas más reconocidas para tu rendimiento.</p>
            <a href="<?= base_url("productos"); ?>" class="btn btn-outline-primary mt-2">Ver productos</a>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card category-card h-100 text-center border-0 shadow-sm">
          <div class="card-img-wrapper" style="height: 200px; overflow: hidden;">
            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top h-100 object-fit-cover" alt="Hogar">
          </div>
          <div class="card-body py-4">
            <h5 class="card-title fw-bold">Hogar</h5>
            <p class="card-text text-muted">Muebles y artículos de decoración para hacer de tu hogar un espacio único y acogedor.</p>
            <a href="<?= base_url("productos"); ?>" class="btn btn-outline-primary mt-2">Ver productos</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Marcas destacadas Mejoradas -->
  <section class="mb-5 py-4 bg-light rounded-3">
    <div class="text-center mb-4">
      <h2 class="fw-bold mb-3">Nuestras Marcas</h2>
      <p class="text-muted">Trabajamos con las mejores marcas del mercado</p>
    </div>
    
    <div class="row justify-content-center g-4">
      <div class="col-6 col-md-4 col-lg-2 text-center">
        <div class="brand-logo p-3 bg-white rounded shadow-sm">
          <img src="https://upload.wikimedia.org/wikipedia/commons/2/24/Samsung_Logo.svg" alt="Samsung" class="img-fluid" style="height: 40px;">
          <p class="small mt-2 mb-0">Samsung</p>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2 text-center">
        <div class="brand-logo p-3 bg-white rounded shadow-sm">
          <img src="https://upload.wikimedia.org/wikipedia/commons/a/a6/Logo_NIKE.svg" alt="Nike" class="img-fluid" style="height: 40px;">
          <p class="small mt-2 mb-0">Nike</p>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2 text-center">
        <div class="brand-logo p-3 bg-white rounded shadow-sm">
          <img src="https://upload.wikimedia.org/wikipedia/commons/2/20/LG_symbol.svg" alt="LG" class="img-fluid" style="height: 40px;">
          <p class="small mt-2 mb-0">LG</p>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2 text-center">
        <div class="brand-logo p-3 bg-white rounded shadow-sm">
          <img src="https://upload.wikimedia.org/wikipedia/commons/2/20/Adidas_Logo.svg" alt="Adidas" class="img-fluid" style="height: 40px;">
          <p class="small mt-2 mb-0">Adidas</p>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2 text-center">
        <div class="brand-logo p-3 bg-white rounded shadow-sm">
          <img src="https://upload.wikimedia.org/wikipedia/commons/c/ca/Sony_logo.svg" alt="Sony" class="img-fluid" style="height: 40px;">
          <p class="small mt-2 mb-0">Sony</p>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2 text-center">
        <div class="brand-logo p-3 bg-white rounded shadow-sm">
          <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg" alt="Apple" class="img-fluid" style="height: 40px;">
          <p class="small mt-2 mb-0">Apple</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Productos destacados Mejorados -->
  <section class="mb-5" id="products">
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-3">Productos Destacados</h2>
      <p class="text-muted">Los productos más populares de nuestra tienda</p>
    </div>
    
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 product-card border-0 shadow-sm">
          <div class="card-img-wrapper" style="height: 250px; overflow: hidden;">
            <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="card-img-top h-100 object-fit-cover" alt="Smartwatch">
          </div>
          <div class="card-body">
            <h5 class="card-title fw-bold">Smartwatch Samsung</h5>
            <p class="card-text text-muted">Reloj inteligente con monitor de actividad y notificaciones.</p>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <span class="fw-bold text-primary fs-5">S/199.99</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card h-100 product-card border-0 shadow-sm">
          <div class="card-img-wrapper" style="height: 250px; overflow: hidden;">
            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="card-img-top h-100 object-fit-cover" alt="Zapatillas Nike">
          </div>
          <div class="card-body">
            <h5 class="card-title fw-bold">Zapatillas Nike Air</h5>
            <p class="card-text text-muted">Zapatillas deportivas con máxima comodidad y estilo.</p>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <span class="fw-bold text-primary fs-5">S/129.99</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card h-100 product-card border-0 shadow-sm">
          <div class="card-img-wrapper" style="height: 250px; overflow: hidden;">
            <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="card-img-top h-100 object-fit-cover" alt="Sofá">
          </div>
          <div class="card-body">
            <h5 class="card-title fw-bold">Sofá KAZ-HOGAR</h5>
            <p class="card-text text-muted">Sofá moderno y cómodo para tu sala de estar.</p>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <span class="fw-bold text-primary fs-5">S/459.99</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="text-center mt-4">
      <a href="<?= base_url("productos"); ?>" class="btn btn-outline-primary">Ver todos los productos</a>
    </div>
  </section>

  <!-- Beneficios Mejorados -->
  <section class="mb-5">
    <div class="bg-light p-4 p-md-5 rounded-3">
      <div class="text-center mb-5">
        <h2 class="fw-bold mb-3">¿Por qué comprar con nosotros?</h2>
        <p class="text-muted">Ofrecemos la mejor experiencia de compra online</p>
      </div>
      
      <div class="row g-4">
        <div class="col-md-4 text-center">
          <div class="mb-3">
            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
              <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#fff" class="bi bi-truck" viewBox="0 0 16 16">
                <path d="M0 3.5A1.5 1.5 0 0 1 1.5 2h9A1.5 1.5 0 0 1 12 3.5V5h1.02a1.5 1.5 0 0 1 1.17.563l1.481 1.85a1.5 1.5 0 0 1 .329.938V10.5a1.5 1.5 0 0 1-1.5 1.5H14a2 2 0 1 1-4 0H5a2 2 0 1 1-3.998-.085A1.5 1.5 0 0 1 0 10.5v-7zm1.294 7.456A1.999 1.999 0 0 1 4.732 11h5.536a2.01 2.01 0 0 1 .732-.732V3.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5v7a.5.5 0 0 0 .294.456zM12 10a2 2 0 0 1 1.732 1h.768a.5.5 0 0 0 .5-.5V8.35a.5.5 0 0 0-.11-.312l-1.48-1.85A.5.5 0 0 0 13.02 6H12v4zm-9 1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm9 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
              </svg>
            </div>
          </div>
          <h5 class="fw-bold">Envío Gratis</h5>
          <p class="text-muted">En compras superiores a S/100</p>
        </div>
        
        <div class="col-md-4 text-center">
          <div class="mb-3">
            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
              <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#fff" class="bi bi-arrow-left-right" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M1 11.5a.5.5 0 0 0 .5.5h11.793l-3.147 3.146a.5.5 0 0 0 .708.708l4-4a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 11H1.5a.5.5 0 0 0-.5.5zm14-7a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 1 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 4H14.5a.5.5 0 0 1 .5.5z"/>
              </svg>
            </div>
          </div>
          <h5 class="fw-bold">Devoluciones</h5>
          <p class="text-muted">30 días para devoluciones</p>
        </div>
        
        <div class="col-md-4 text-center">
          <div class="mb-3">
            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
              <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#fff" class="bi bi-shield-check" viewBox="0 0 16 16">
                <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z"/>
                <path d="M10.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
              </svg>
            </div>
          </div>
          <h5 class="fw-bold">Pago Seguro</h5>
          <p class="text-muted">Transacciones protegidas</p>
        </div>
      </div>
    </div>
  </section>
</div>

<style>
  :root {
    --primary: #0d6efd;
    --primary-dark: #0a58ca;
    --secondary: #6c757d;
    --light: #f8f9fa;
    --dark: #212529;
  }
  
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
  }
  
  .hero-section {
    background-size: cover;
    background-position: center;
  }
  
  .min-vh-50 {
    min-height: 50vh;
  }
  
  .card-img-wrapper {
    position: relative;
  }
  
  .object-fit-cover {
    object-fit: cover;
  }
  
  .category-card, .product-card {
    transition: all 0.3s ease;
  }
  
  .category-card:hover, .product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
  }
  
  .brand-logo {
    transition: all 0.3s ease;
  }
  
  .brand-logo:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
  }
  
  .btn {
    border-radius: 6px;
    transition: all 0.3s ease;
  }
  
  .btn-primary {
    background-color: var(--primary);
    border-color: var(--primary);
  }
  
  .btn-primary:hover {
    background-color: var(--primary-dark);
    border-color: var(--primary-dark);
    transform: translateY(-2px);
  }
  
  .btn-outline-primary {
    color: var(--primary);
    border-color: var(--primary);
  }
  
  .btn-outline-primary:hover {
    background-color: var(--primary);
    border-color: var(--primary);
    transform: translateY(-2px);
  }
</style>

<?= $footer; ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="author" content="Kath's Kitchen">
      <meta name="description" content="Kath's Kitchen | Catering">
      <title>Kath's Kitchen | Catering</title>
      <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet"/>
      <!-- Bootstrap 5.3 -->
      <link href="css/bootstrap.min.css" rel="stylesheet"/>
      <!-- AOS Animate on Scroll -->
      <link href="css/aos.css" rel="stylesheet"/>
      <!-- Swiper -->
      <link href="css/swiper-bundle.min.css" rel="stylesheet"/>
      <!-- all min css -->
      <link rel="stylesheet" href="css/all.min.css"/>
      <!-- magnific CSS -->
      <link rel="stylesheet" href="css/magnific-popup.css"/>
      <!-- Style CSS -->
      <link rel="stylesheet" href="css/style.css" />
   </head>
   <body>
      <!-- ============================================================
         TOP BAR
         ============================================================ -->
      <div id="topbar">
         <div class="container">
            <div class="d-flex justify-content-between align-platillos-center flex-wrap gap-2">
               <div class="top-contact d-flex flex-wrap">
                  <span><i class="fas fa-phone-alt"></i>+506 2222-4587</span>
<span><i class="fas fa-envelope"></i>info@kathskitchen.com</span>
<span><i class="fas fa-map-marker-alt"></i>San José, Costa Rica</span>
               </div>
               <div class="d-flex align-platillos-center gap-3">
                  <span class="ttag"><i class="fas fa-fire me-1"></i>Servicio y sabor en cada momento</span>
                  <div class="tsoc">
                     <a href="#"><i class="fab fa-facebook-f"></i></a>
                     <a href="#"><i class="fab fa-instagram"></i></a>
                     <a href="#"><i class="fab fa-tiktok"></i></a>
                     <a href="#"><i class="fab fa-youtube"></i></a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- ============================================================
         NAVBAR
         ============================================================ -->
      <nav class="navbar navbar-expand-lg" id="nav">
         <div class="container">
            <a class="navbar-brand" href="#">
               <div class="blogo">
                  <div class="bico"><i class="fas fa-utensils"></i></div>
                  <div>
                     <div class="bname">Kath's <span>Kitchen</span></div>
<div class="bsub">CATERING</div>
                  </div>
               </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
            <i class="fas fa-bars" style="color:var(--primary);font-size:1.35rem;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navmenu">
               <ul class="navbar-nav mx-auto">
                  <li class="nav-item"><a class="nav-link active" href="#hero">Inicio</a></li>
                  <li class="nav-item"><a class="nav-link" href="#about">El catering</a></li>
                  <li class="nav-item"><a class="nav-link" href="#chefs">Chefs</a></li>
                  <li class="nav-item"><a class="nav-link" href="#como-ordenar">Cómo ordenar</a></li>
                  
                  
                  
                  <li class="nav-item"><a class="nav-link" href="#contact-section">Contacto</a></li>
               </ul>
               <div class="d-flex align-platillos-center gap-1">
                  
                  
                 <a href="View/Inicio/login.php" class="nav-link nav-cta"><i class="fas fa-user me-1"></i>Iniciar sesión</a>
               </div>
            </div>
         </div>
      </nav>
      <!-- ============================================================
         FIX 1 � SEARCH OVERLAY POPUP
         ============================================================ -->
      
      <!-- ============================================================
         HERO
         ============================================================ -->
      <section id="hero">
         <div class="hs hs1"></div>
         <div class="hs hs2"></div>
         <div class="hbgtxt">SABOR</div>
         <div class="container">
            <div class="row align-platillos-center g-5" style="min-height:88vh;">
               <div class="col-lg-6">
                  <div class="hbadge">
                     <div class="hbi"><i class="fas fa-star"></i></div>
                     <span>Calidad y sabor en Kath's Kitchen</span>
                  </div>
                  <<h1 class="htitle">Deliciosa <span class="hl">Comida</span><br/>para Cada Momento</h1>
                  <p class="hdesc">Sabores pensados para cada evento, preparados con ingredientes de primera. De lo clásico a lo gourmet, cada bocado hace que tu celebración destaque.</p>
                  <div class="d-flex flex-wrap gap-3 mb-2">
                     <a href="#como-ordenar" class="btn-red"><i class="fas fa-utensils"></i>Cómo ordenar</a>
                     <!-- FIX 2: Magnific popup video trigger -->
					 <a href="https://www.youtube.com/watch?v=RXv_uIN6e-Y" class="magnific_popup btn-play popup-youtube">
						<div class="pico"><i class="fas fa-play"></i></div>
						<span>Conocé nuestra historia</span>
					 </a>
                  </div>
                  <div class="hstats d-flex gap-3 flex-wrap mt-4">
                     <div class="hstat"><span class="snum">850<em>+</em></span><small>Clientes felices</small></div>
                     <div class="sdiv"></div>
                     <div class="hstat"><span class="snum">120<em>+</em></span><small>Platillos</small></div>
                     <div class="sdiv"></div>
                     <div class="hstat"><span class="snum">15<em>+</em></span><small>Equipo experto</small></div>
                     <div class="sdiv"></div>
                     <div class="hstat"><span class="snum">12<em>años</em></span><small>Experiencia</small></div>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div style="position:relative;text-align:center;">
                     <div class="hcircle">
                        <img src="img/banner-img.jpg" alt="Hamburguesa"/>
                     </div>
                     <div class="fcard fc1">
                        <div class="fcoi r"><i class="fas fa-fire"></i></div>
                        <div><span class="fcnum">Oferta</span><span class="fcsm">30% hoy</span></div>
                     </div>
                     <div class="fcard fc2">
                        <div class="fcoi y"><i class="fas fa-star"></i></div>
                        <div><span class="fcnum">4.9/5</span><span class="fcsm">+2k reseñas</span></div>
                     </div>
                     <div class="fcard fc3">
                        <div class="fcoi g"><i class="fas fa-clock"></i></div>
                        <div><span class="fcnum">20 min</span><span class="fcsm">Entrega rápida</span></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- MARQUEE -->
      <div class="mqsec">
         <div class="mqtrack">
            <div class="mqitem"><i class="fas fa-circle"></i>Pollo Crujiente</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Hamburguesas Gourmet</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Pizzas Artesanales</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Wraps y Rollos</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Papas Cargadas</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Malteadas</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Sándwiches</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Pollo Crujiente</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Hamburguesas Gourmet</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Pizzas Artesanales</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Wraps y Rollos</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Papas Cargadas</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Malteadas</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Sándwiches</div>
         </div>
      </div>
      <!-- CATEGORY -->
      
      <!-- ABOUT -->
      <section id="about">
         <div class="container">
            <div class="row align-platillos-center g-5">
               <div class="col-lg-5" data-aos="fade-right">
                  <div class="astack">
                     <div class="aexp"><span class="anum">12+</span><small>Años de<br/>Excelencia</small></div>
                     <div class="amain"><img src="img/about1.jpg" alt="Catering"/></div>
                     <div class="asm"><img src="img/about2.jpg" alt=""/></div>
                  </div>
               </div>
               <div class="col-lg-7" data-aos="fade-left">
                  <span class="slbl">Nuestra historia</span>
                  <h2 class="stitle text-start">Sobre nuestro <span>catering</span></h2>
                  <div class="sline lft"></div>
                  <p class="sdesc mb-4">Kath's Kitchen nació en 2012 con un sueño grande: servir comida que une a la gente. Hoy atendemos cientos de eventos con la misma pasión del primer día.</p>
                  <div class="mb-4">
                     <div class="fti">
                        <div class="ftico r"><i class="fas fa-leaf"></i></div>
                        <div>
                           <h6>Ingredientes 100% frescos</h6>
                           <p>Compramos local y de forma responsable. Cada ingrediente se selecciona a diario para máxima frescura.</p>
                        </div>
                     </div>
                     <div class="fti">
                        <div class="ftico y"><i class="fas fa-award"></i></div>
                        <div>
                           <h6>Recetas premiadas</h6>
                           <p>Nuestras recetas han sido reconocidas por su calidad año tras año.</p>
                        </div>
                     </div>
                     <div class="fti">
                        <div class="ftico g"><i class="fas fa-shipping-fast"></i></div>
                        <div>
                           <h6>Entrega puntual</h6>
                           <p>Pedí en línea y recibí comida fresca para tu evento, puntual y garantizado.</p>
                        </div>
                     </div>
                  </div>
                  <a href="#como-ordenar" class="btn-red"><i class="fas fa-book-open"></i>Cómo ordenar</a>
               </div>
            </div>
         </div>
      </section>
      <!-- ============================================================
         MENU � FIX 3 (filter works) + FIX 4 (plus opens popup)
         ============================================================ -->
      
	  
	  
      <!-- ============================================================
         FIX 4 � MENU DETAIL POPUP MODAL
         ============================================================ -->
      <div id="menuPop">
         <div class="mpbox">
            <button class="mpclose" id="mpClose"><i class="fas fa-times"></i></button>
            <div class="mpimg"><img id="mpImg" src="" alt=""/></div>
            <div class="mpbody">
               <div id="mpCat"></div>
               <div id="mpTitle"></div>
               <div id="mpStars"></div>
               <div id="mpDesc"></div>
               <div id="mpPrice"></div>
               <div class="mpmeta" id="mpMeta"></div>
               <div class="mpqty">
                  <button class="mpqbtn" id="mpMinus">-</button>
                  <span class="mpqnum" id="mpQnum">1</span>
                  <button class="mpqbtn" id="mpPlus">+</button>
                  <span style="font-size:.82rem;color:#aaa;margin-left:9px;">porción</span>
               </div>
               <div class="mptags" id="mpTags"></div>
               <button class="mpaddcart" id="mpAddCart"><i class="fas fa-shopping-cart"></i>Agregar</button>
            </div>
         </div>
      </div>
      <!-- SPECIAL OFFER -->
      
	  
	  
      <!-- ============================================================
         GALLERY � FIX 7 (click opens detail popup)
         ============================================================ -->
      
      <!-- FIX 7 � GALLERY POPUP -->
      <div id="galPop">
         <div class="gpbox">
            <button class="gpclose" id="gpClose"><i class="fas fa-times"></i></button>
            <img id="gpImg" src="" alt=""/>
            <div class="gpcap">
               <h5 id="gpTitle"></h5>
               <p id="gpDesc"></p>
            </div>
            <div class="gpnav">
               <button id="gpPrev"><i class="fas fa-chevron-left me-1"></i>Prev</button>
               <button id="gpNext">Next <i class="fas fa-chevron-right ms-1"></i></button>
            </div>
         </div>
      </div>
	  
	  
      <!-- ============================================================
         HISTORY � FIX 8 (alternating left/right text)
         ============================================================ -->
      
	  
	  
      <!-- CHEFS -->
      
	  
	  
      <!-- HOURS -->
      
	  
	  
      <!-- TESTIMONIALS -->
      
	  
      <!-- RESERVATION FORM -->
      
	  
      <!-- BLOG -->
      
	  
      <!-- NEWSLETTER -->
      
	  
      <!-- ============================================================
         FIX 6 � CONTACT FORM
         ============================================================ -->
      <section id="chefs">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl">Nuestro equipo</span>
               <h2 class="stitle">Conocé a nuestros <span>chefs</span></h2>
               <div class="sline"></div>
            </div>
            <div class="row g-4 justify-content-center">
               <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="0">
                  <div class="chcard">
                     <div class="chimg">
                        <img src="img/chefs/1.jpg" alt="Katherine Mora"/>
                        <div class="chsoc"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-facebook-f"></i></a></div>
                     </div>
                     <div class="chbody">
                        <div class="chnm">Katherine Mora</div>
                        <div class="chrole">Chef principal</div>
                        <div class="chexp">Cocina de autor y catering</div>
                     </div>
                  </div>
               </div>
               <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="80">
                  <div class="chcard">
                     <div class="chimg">
                        <img src="img/chefs/3.jpg" alt="María Fernández"/>
                        <div class="chsoc"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-facebook-f"></i></a></div>
                     </div>
                     <div class="chbody">
                        <div class="chnm">María Fernández</div>
                        <div class="chrole">Repostería</div>
                        <div class="chexp">Postres y mesa dulce</div>
                     </div>
                  </div>
               </div>
               <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="160">
                  <div class="chcard">
                     <div class="chimg">
                        <img src="img/chefs/4.jpg" alt="Andrés Soto"/>
                        <div class="chsoc"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-facebook-f"></i></a></div>
                     </div>
                     <div class="chbody">
                        <div class="chnm">Andrés Soto</div>
                        <div class="chrole">Cocina caliente</div>
                        <div class="chexp">Carnes, pastas y platos fuertes</div>
                     </div>
                  </div>
               </div>
               
            </div>
         </div>
      </section>

      <section id="como-ordenar" class="bg-light">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl">Pedí en línea</span>
               <h2 class="stitle">Cómo <span>ordenar</span></h2>
               <div class="sline"></div>
            </div>
            <div class="row g-4">
               <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                  <div class="card h-100 border-0 shadow-sm text-center p-4">
                     <div class="ftico r mx-auto mb-3"><i class="fas fa-user"></i></div>
                     <h6 class="mb-2">1. Ingresá o registrate</h6>
                     <p class="mb-0 text-muted">Creá tu cuenta o iniciá sesión para empezar tu pedido.</p>
                  </div>
               </div>
               <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="80">
                  <div class="card h-100 border-0 shadow-sm text-center p-4">
                     <div class="ftico g mx-auto mb-3"><i class="fas fa-utensils"></i></div>
                     <h6 class="mb-2">2. Elegí tu menú</h6>
                     <p class="mb-0 text-muted">Explorá el catálogo de catering y armá tu pedido.</p>
                  </div>
               </div>
               <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="160">
                  <div class="card h-100 border-0 shadow-sm text-center p-4">
                     <div class="ftico y mx-auto mb-3"><i class="fas fa-calendar-alt"></i></div>
                     <h6 class="mb-2">3. Programá tu evento</h6>
                     <p class="mb-0 text-muted">Indicá la fecha, la dirección y los detalles.</p>
                  </div>
               </div>
               <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="240">
                  <div class="card h-100 border-0 shadow-sm text-center p-4">
                     <div class="ftico r mx-auto mb-3"><i class="fas fa-truck"></i></div>
                     <h6 class="mb-2">4. Recibí tu pedido</h6>
                     <p class="mb-0 text-muted">Nosotros nos encargamos de que todo llegue a tiempo.</p>
                  </div>
               </div>
               
            </div>
            <div class="text-center mt-5" data-aos="fade-up">
               <a href="View/Inicio/login.php" class="btnw"><i class="fas fa-user me-1"></i>Ingresar para ordenar</a>
            </div>
         </div>
      </section>

      <section id="contact-section">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl">Contactanos</span>
               <h2 class="stitle">Contacto<span></span></h2>
               <div class="sline"></div>
               <p class="sdesc mx-auto" style="max-width:480px;">¿Tenés una consulta o querés organizar un evento? Nos encantaría ayudarte.</p>
            </div>
            <div class="row g-4">
               <div class="col-lg-4" data-aos="fade-right">
                  <div class="ctdark">
                     <h4>Hablemos</h4>
                     <p class="ctsub">Respondemos normalmente el mismo día hábil.</p>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="ctinfo"><strong>Dirección</strong><span>San José,<br/>San José, Costa Rica</span></div>
                     </div>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-phone-alt"></i></div>
                        <div class="ctinfo"><strong>Teléfono</strong><span>+506 2222-4587</span></div>
                     </div>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-envelope"></i></div>
                        <div class="ctinfo"><strong>Correo</strong><span>info@kathskitchen.com</span></div>
                     </div>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-clock"></i></div>
                        <div class="ctinfo"><strong>Horario</strong><span>Mié - Dom: 9 a.m. - 11 p.m.</span></div>
                     </div>
                     <div class="ctsocrow">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                     </div>
                  </div>
               </div>
               <div class="col-lg-8" data-aos="fade-left">
                  <div class="fcard">
                     <div class="row g-3">
                        <div class="col-sm-6"><label class="flbl">Tu nombre *</label><input type="text" class="fctrl" placeholder="Tu nombre"/></div>
                        <div class="col-sm-6"><label class="flbl">Correo electrónico *</label><input type="email" class="fctrl" placeholder="tucorreo@ejemplo.com"/></div>
                        <div class="col-sm-6"><label class="flbl">Teléfono</label><input type="tel" class="fctrl" placeholder="+506 8888-8888"/></div>
                        <div class="col-sm-6">
                           <label class="flbl">Asunto *</label>
                           <select class="fctrl">
                              <option>Consulta general</option>
                              <option>Catering y eventos</option>
                              <option>Comentarios</option>
                              <option>Alianzas</option>
                              <option>Prensa</option>
                           </select>
                        </div>
                        <div class="col-12"><label class="flbl">Mensaje *</label><textarea class="fctrl" rows="5" placeholder="Escribí tu mensaje aquí..."></textarea></div>
                        <div class="col-12"><button class="btn-red" id="ctcBtn"><i class="fas fa-paper-plane"></i>Enviar mensaje</button></div>
                     </div>
                     <div class="sucmsg" id="ctcOk">
                        <i class="fas fa-check-circle"></i>
                        <p>¡Mensaje enviado! Te responderemos pronto.</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
	  
      <!-- FOOTER -->
      <footer>
         <div class="container">
            <div class="row g-5">
               <div class="col-lg-4">
                  <div class="fnm">Kath's <span>Kitchen</span></div>
                  <p class="fdesc">Reunimos los mejores sabores en un servicio de catering cercano, puntual y a buen precio. Cada platillo, hecho con cariño.</p>
                  <div class="fsoc">
                     <a href="#"><i class="fab fa-facebook-f"></i></a>
                     <a href="#"><i class="fab fa-instagram"></i></a>
                     <a href="#"><i class="fab fa-twitter"></i></a>
                     <a href="#"><i class="fab fa-youtube"></i></a>
                     <a href="#"><i class="fab fa-tiktok"></i></a>
                  </div>
               </div>
               <div class="col-sm-6 col-lg-2">
                  <div class="ftit">Enlaces rápidos</div>
                  <ul class="flinks ps-0">
                     <li><a href="#hero"><i class="fas fa-chevron-right"></i>Inicio</a></li>
                     <li><a href="#about"><i class="fas fa-chevron-right"></i>Nosotros</a></li>
                     <li><a href="#como-ordenar"><i class="fas fa-chevron-right"></i>Cómo ordenar</a></li>
                     
                     
                     <li><a href="#contact-section"><i class="fas fa-chevron-right"></i>Contacto</a></li>
                  </ul>
               </div>
               <div class="col-sm-6 col-lg-2">
                  <div class="ftit">Secciones</div>
                  <ul class="flinks ps-0">
                     <li><a href="#about"><i class="fas fa-chevron-right"></i>El catering</a></li>
                     <li><a href="#chefs"><i class="fas fa-chevron-right"></i>Nuestros chefs</a></li>
                     <li><a href="#como-ordenar"><i class="fas fa-chevron-right"></i>Cómo ordenar</a></li>
                     <li><a href="View/Inicio/login.php"><i class="fas fa-chevron-right"></i>Iniciar sesión</a></li>
                  </ul>
               </div>
               <div class="col-lg-4">
                  <div class="ftit">Contactanos</div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-map-marker-alt"></i></div>
                     <div class="fciinfo"><strong>Dirección</strong>San José, Costa Rica</div>
                  </div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-phone-alt"></i></div>
                     <div class="fciinfo"><strong>Teléfono</strong>+506 2222-4587</div>
                  </div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-envelope"></i></div>
                     <div class="fciinfo"><strong>Correo</strong>info@kathskitchen.com</div>
                  </div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-clock"></i></div>
                     <div class="fciinfo"><strong>Horario</strong>Mié - Dom: 9 a.m. - 11 p.m.</div>
                  </div>
               </div>
            </div>
         </div>
         <div class="fbot">
            <div class="container">
               <div class="d-flex justify-content-between align-platillos-center flex-wrap gap-2">
                  <p>&copy 2026 <span>Kath's Kitchen</span>. Todos los derechos reservados.<a target="_blank" class="mx-0 fw-bold text-success" href="https://bestwpware.com/">Kath's Kitchen</a>. Hecho con <span><i class="fas fa-heart"></i></span>  <br> <a target="_blank" class="mx-0 fw-bold text-success" href="https://themewagon.com"></a></p>
                  <div><a href="#">Privacidad</a><a href="#">Términos</a><a href="#">Cookies</a></div>
               </div>
            </div>
         </div>
      </footer>
      <!-- Floating cart -->
      <!-- <div class="cartfl"><i class="fas fa-shopping-cart"></i><span>Mi carrito</span><div class="ccount" id="cartCount">0</div></div> -->
      <!-- Back to top -->
      <button id="btt" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i class="fas fa-chevron-up"></i></button>
    
	<!-- jQuery -->
      <script src="js/jquery-3.7.1.min.js"></script>
      <!-- Bootstrap 5 -->
      <script src="js/bootstrap.bundle.min.js"></script>
      <!-- AOS -->
      <script src="js/aos.js"></script>
      <!-- Swiper -->
      <script src="js/swiper-bundle.min.js"></script>
      <!-- CounterUp -->
      <script src="js/jquery.magnific-popup.min.js"></script>
      <!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <!-- Main js -->
      <script src="js/main.js"></script>
   </body>
</html>

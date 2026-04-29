<template>
  <main class="fade-in pb-5 bg-light min-vh-100">
    <!-- HERO SECTION -->
    <section class="bg-dark text-white position-relative overflow-hidden py-5 d-flex align-items-center" style="min-height: 35vh;">
      <div class="position-absolute w-100 h-100" style="z-index: 1;">
        <img src="/img/faq-hero.jpg" alt="Preguntas frecuentes" class="w-100 h-100" style="object-fit: cover; filter: brightness(0.2);">
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, rgba(13,110,253,0.2) 0%, rgba(0,0,0,0) 100%);"></div>
      </div>
      <div class="container-lg position-relative text-center px-3" style="z-index: 2;">
        <span class="badge bg-primary px-3 py-2 text-uppercase mb-3 rounded-pill" style="letter-spacing: 2px;">Resolvemos tus dudas</span>
        <h1 class="display-3 fw-bolder mb-4 text-shadow-sm">Preguntas Frecuentes</h1>
        <p class="lead text-light mx-auto fs-4" style="max-width: 800px; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
          Todo lo que necesitas saber sobre nuestros productos, envíos, servicios y condiciones.
        </p>
      </div>
    </section>

    <!-- PREGUNTAS FRECUENTES -->
    <div class="container-lg py-5 px-3 mt-4">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="accordion shadow border-0 rounded-4 overflow-hidden" id="faqAccordion">
            <div class="accordion-item border-0 border-bottom">
              <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button fw-bold py-4 bg-white text-dark fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                  <i class="bi bi-box-seam text-primary me-3 fs-4"></i> ¿Hacéis envíos internacionales?
                </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted pb-4 px-5 fs-6 lh-lg">
                  Sí, enviamos a toda Europa y América Latina. Todos nuestros envíos internacionales van asegurados a todo riesgo e incluyen un embalaje especial reforzado para garantizar que tu equipo llegue en perfectas condiciones, listo para sonar.
                </div>
              </div>
            </div>
            
            <div class="accordion-item border-0 border-bottom">
              <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed fw-bold py-4 bg-white text-dark fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  <i class="bi bi-music-note-beamed text-primary me-3 fs-4"></i> ¿Puedo probar los instrumentos antes de comprar?
                </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted pb-4 px-5 fs-6 lh-lg">
                  ¡Por supuesto! Disponemos de cabinas insonorizadas en nuestra tienda física donde puedes probar cualquier guitarra o bajo con diferentes amplificadores y pedales. Si no puedes venir, te ofrecemos una política de devolución de 14 días para tus compras online.
                </div>
              </div>
            </div>

            <div class="accordion-item border-0 border-bottom">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed fw-bold py-4 bg-white text-dark fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  <i class="bi bi-tools text-primary me-3 fs-4"></i> ¿Ofrecéis servicio de ajuste y luthier?
                </button>
              </h2>
              <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted pb-4 px-5 fs-6 lh-lg">
                  Contamos con un equipo de luthiers profesionales en nuestra tienda. Realizamos desde cambios de cuerdas y octavación hasta nivelado de trastes y modificaciones electrónicas. Además, todos los instrumentos nuevos incluyen un ajuste gratuito antes de ser enviados.
                </div>
              </div>
            </div>

            <div class="accordion-item border-0">
              <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed fw-bold py-4 bg-white text-dark fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                  <i class="bi bi-credit-card text-primary me-3 fs-4"></i> ¿Financiáis las compras?
                </button>
              </h2>
              <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted pb-4 px-5 fs-6 lh-lg">
                  Sí, trabajamos con varias entidades financieras para que puedas pagar tu instrumento cómodamente hasta en 36 meses, muchas veces sin intereses en promociones especiales. El proceso es rápido, 100% online y con respuesta casi inmediata.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<style scoped>
.fade-in {
  animation: fadeIn 0.8s ease-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}
.text-shadow-sm {
  text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}
.accordion-button:not(.collapsed) {
  background-color: rgba(13, 110, 253, 0.05) !important;
  color: var(--bs-primary) !important;
  box-shadow: none;
}
.accordion-button:focus {
  box-shadow: none;
  border-color: rgba(0,0,0,0.125);
}
</style>

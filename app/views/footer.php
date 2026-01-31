<footer role="contentinfo">
    <div id="footer" class="max-width">
        <div class="top">
            <section class="menu" aria-labelledby="footer-admin">
                <h5 id="footer-admin">Administración</h5>
                <nav aria-label="Enlaces de administración">
                    <ul>
                        <li><a href="<?= $url ?>/form/inscripcion/escuela/">Inscripción a la escuela</a></li>
                        <li><a href="<?= $url ?>/form/inscripcion/previas/">Inscripción a las previas</a></li>
                        <li><a href="<?= $url ?>/form/inscripcion/examenes/">Inscripción a exámenes regulares</a></li>
                        <li><a href="<?= $url ?>/form/cooperadora/">Cooperadora</a></li>
                        <li><a href="<?= $url ?>/form/autorizaciones/">Autorizaciones</a></li>
                    </ul>
                </nav>
            </section>
            <section class="menu" aria-labelledby="footer-info">
                <h5 id="footer-info">Información</h5>
                <nav aria-label="Enlaces de información">
                    <ul>
                        <li><a href="<?= $url ?>/preguntas-frecuentes/">Preguntas frecuentes</a></li>
                        <li><a href="<?= $url ?>/ciclo-basico/">Ciclo Básico</a></li>
                        <li><a href="<?= $url ?>/educacion-fisica/">Educación física</a></li>
                        <li><a href="<?= $url ?>/contraturnos/">Contraturnos</a></li>
                        <li><a href="<?= $url ?>/diseno-curricular/">Diseño curricular</a></li>
                        <li><a href="<?= $url ?>/orientacion-profesional/">Orientación profesional</a></li>
                        <li><a href="<?= $url ?>/codigo-convivencia/">Código de convivencia</a></li>
                        <li><a href="<?= $url ?>/infraestructura/">Infraestructura</a></li>
                    </ul>
                </nav>
            </section>
            <section class="menu" aria-labelledby="footer-carreras">
                <h5 id="footer-carreras">Carreras</h5>
                <nav aria-label="Enlaces de carreras">
                    <ul>
                        <li><a href="<?= $url ?>/carreras/mmo/">Maestro Mayor de Obras</a></li>
                        <li><a href="<?= $url ?>/carreras/alimentos/">Técnico en Industria de los Alimentos</a></li>
                        <li><a href="<?= $url ?>/carreras/informatica/">Técnico en Informática</a></li>
                        <li><a href="<?= $url ?>/carreras/programacion/">Técnico en Programación</a></li>
                        <li><a href="<?= $url ?>/carreras/electromecanica/">Técnico Electromecánico</a></li>
                    </ul>
                </nav>
            </section>
            <section id="containerNewsletter" aria-labelledby="footer-newsletter">
                <div id="newsletter">
                    <h5 id="footer-newsletter">Suscríbete a nuestra newsletter</h5>
                    <p>
                        Sé el primero en enterarte de todas las noticias y eventos de la institución.
                    </p>
                    <button type="button" aria-label="Suscribirse a la newsletter">Suscribirme</button>
                </div>
            </section>
        </div>

        <div class="bottom">
            <div id="derechos">
                <p>&copy; <span id="year"></span> EEST N°3 Eva Perón. Todos los derechos reservados.</p>
            </div>
            <nav id="redes" aria-label="Redes sociales">
                <a href="#" class="icono" aria-label="Facebook">
                    <i class="fa-brands fa-facebook" aria-hidden="true"></i>
                </a>
                <a href="#" class="icono" aria-label="Instagram">
                    <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                </a>
                <a href="#" class="icono" aria-label="YouTube">
                    <i class="fa-brands fa-youtube" aria-hidden="true"></i>
                </a>
                <a href="#" class="icono" aria-label="LinkedIn">
                    <i class="fa-brands fa-linkedin" aria-hidden="true"></i>
                </a>
                <a href="#" class="icono" aria-label="Twitter">
                    <i class="fa-brands fa-twitter" aria-hidden="true"></i>
                </a>
            </nav>
        </div>
    </div>
</footer>

<script>
    // Año dinámico en el footer
    document.getElementById('year').textContent = new Date().getFullYear();
</script>

</body>

</html>
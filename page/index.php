        <?php

        include("admin/config/fechaEspanol.php");
        include("template/header.php");

        ?>

        <script>
            document.addEventListener("scroll", animacionHeader);
        </script>

        <?php

        $noticiaDAL = new NoticiaDAL();
        $noticias = $noticiaDAL->getNoticiasArray(6);

        $eventoDAL = new EventoDAL();
        $eventos = $eventoDAL->getEventosArray(4);
        ?>

        <section>
            <div id="hero">
                <div id="square"></div>
                <div class="container max-width">
                    <div class="texto">
                        <div class="titulo">Aunque no lo creas,<br>esto es un proyecto.</div>
                        <p>
                            No hace falta más para cambiar el mundo.
                            <br>
                            Formación técnica de calidad desde 1987.
                        </p>
                        <button>Saber más</button>
                        <!-- <p style="position: relative; top: 0; bottom: 0;">Con egresados en +600.000 empresas.</p> -->


                        <!--                         <div class="bottom">

                            <p><strong>Con egresados en +600.000 empresas.</strong></p>
                        </div> -->
                    </div>
                    <div class="imagen">
                        <img src="img/Sin título-12.png" alt="" />
                    </div>
                </div>
                <div class="empresas max-width">
                    <div class="textoNuevo">Con egresados en +600.000 empresas.</div>

                    <div class="logos">
                        <ul>
                            <li>
                                <img src="img/logos/acs.png" alt="" srcset="" />
                            </li>
                            <li>
                                <img src="img/logos/enel.png" alt="" srcset="" />
                            </li>
                            <li>
                                <img src="img/logos/m.png" alt="" srcset="" />
                            </li>
                            <li>
                                <img src="img/logos/foodtech.png" alt="" srcset="" />
                            </li>
                            <li>
                                <img src="img/logos/microsoft.png" alt="" srcset="" />
                            </li>
                            <li>
                                <img src="img/logos/spe.png" alt="" srcset="" />
                            </li>
                            <li>
                                <img src="img/logos/tecnicaSilers.png" alt="" srcset="" />
                            </li>
                            <li>
                                <img src="https://cdn.shopify.com/s/files/1/0252/7490/8726/files/messi-logo-word.png?v=1657033891" alt="" srcset="" />
                            </li>
                            <li>
                                <img src="img/logos/nestle.png" alt="" srcset="" />
                            </li>
                            <li><img src="https://www.cariverplate.com.ar/images/escudo-river-grande.png" alt=""></li>
                            <li><img src="https://1000marcas.net/wp-content/uploads/2020/11/MySQL-logo.png" alt=""></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <style>
            #hero .texto,
            #hero .imagen {
                margin-top: 100px;
            }

            #hero .empresas .textoNuevo {
                margin: 20px auto 0 auto;
                font-weight: 400;
                /* letter-spacing: .5px; */
                /* font-size: 18px; */
                font-family: 'Poppins';
                /* margin-top: 20px; */

                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                color: white;
                bottom: 0;
                text-align: center;
                margin-top: 82vh;
                font-weight: 600;

            }

            #hero .empresas {
                padding: 0 !important;

            }

            #hero .empresas .logos,
            #hero .empresas ul,
            #hero .empresas li {
                transition: none !important;
            }

            #hero .empresas ul,
            #hero .empresas li {
                margin: 0;
                padding: 0;
                list-style-type: none;
            }

            #hero .empresas li {
                margin: auto 25px;
            }

            #hero .empresas ul {
                display: flex;
            }

            #hero .empresas .logos li img {
                max-height: 60px !important;
                max-width: 70px !important;
            }

            #hero .empresas .logos {
                overflow: visible;
                margin: 20px 40px;
            }

            #hero .bottom {
                padding-left: 40px;
                position: absolute;
                margin-bottom: 15px;
                bottom: 0;
                left: 0;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', animacion)

            function animacion() {

                function cloneList() {
                    const targetList = document.querySelector('.empresas .logos ul')
                    // Duplicate ul element for the first time
                    const duplicateFirst = targetList.cloneNode(true);
                    // Duplicate ul element for the second time
                    const duplicateSecond = targetList.cloneNode(true);

                    // Paste first duplicated ul element into a parent div
                    targetList.parentElement.appendChild(duplicateFirst);
                    // Paste second duplicated ul element into a parent div
                    targetList.parentElement.appendChild(duplicateSecond);
                }

                // Get parent div of three ul elements
                const listContainer = document.querySelector('.empresas .logos')
                const targetList = listContainer.firstElementChild;

                // Get width of the parent div
                const listContainerWidth = targetList.clientWidth;

                // Set translateX value to be minus the width of the parent div
                const listContainerOffset = listContainerWidth * -1;
                listContainer.style.transform =
                    "translateX(" + listContainerOffset + "px" + ")";

                cloneList();
                imageSetMotion();

                // Turn on translate animation of the image set. Starts from the left offscreen
                function imageSetMotion() {
                    var x = 0;

                    setInterval(function() {
                        listContainer.style.transform =
                            "translateX(" +
                            (listContainerOffset + x) +
                            "px" +
                            ")";
                        x++;
                        if (x > listContainerWidth) {
                            listContainer.style.transform =
                                "translateX(" +
                                listContainerOffset +
                                "px" +
                                ")";
                            x = 0;
                            listContainer.style.transform =
                                "translateX(" +
                                (listContainerOffset + x) +
                                "px" +
                                ")";
                            x++;
                        }
                    }, 30);
                }
            }
        </script>

        <main>
            <section class="padding">
                <div id="videoPresentacion" class="max-width">
                    <div class="texto">
                        <h2>Lorem ipsum dolor sit</h2>
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing
                            elit, sed do eiusmod tempor incididunt ut labore et
                            dolore magna aliqua.
                        </p>
                    </div>
                    <div class="video">
                        <video class="fondoNegro" src="videos/presentacion.mp4" controls autoplay muted loop></video>
                    </div>
                </div>
            </section>

            <section class="padding" style="background-color: #f6f7f9">
                <div id="sobreNosotros" class="max-width">
                    <div class="top">
                        <div class="texto">
                            <h3>Sobre nosotros</h3>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur
                                adipiscing elit, sed do eiusmod tempor
                                incididunt ut labore et dolore magna aliqua.
                                Interdum consectetur libero id faucibus nisl
                                tincidunt eget nullam non.
                            </p>
                        </div>
                        <div class="right img"></div>
                    </div>
                    <div class="bottom">
                        <div class="left img">
                            <img src="" alt="" />
                        </div>
                        <div class="texto">
                            <h3>Nuestros valores</h3>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur
                                adipiscing elit, sed do eiusmod tempor
                                incididunt ut labore et dolore magna aliqua.
                                Interdum consectetur libero id faucibus nisl
                                tincidunt eget nullam non.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!--             <section class="separador">
                <div id="stats" class="max-width">
                    <div class="left">Las estadísticas no hablan porque sí</div>
                    <div class="right">
                        <div class="stat">
                            <div class="icono">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M18 10.5V6l-2.11 1.06A3.999 3.999 0 0 1 12 12a3.999 3.999 0 0 1-3.89-4.94L5 5.5L12 2l7 3.5v5h-1M12 9l-2-1c0 1.1.9 2 2 2s2-.9 2-2l-2 1m2.75-3.58L12.16 4.1L9.47 5.47l2.6 1.32l2.68-1.37M12 13c2.67 0 8 1.33 8 4v3H4v-3c0-2.67 5.33-4 8-4m0 1.9c-3 0-6.1 1.46-6.1 2.1v1.1h12.2V17c0-.64-3.13-2.1-6.1-2.1Z" />
                                </svg>
                            </div>
                            <div class="texto">
                                <div class="numero">300.000</div>
                                <div class="logro">Egresados</div>
                            </div>
                        </div>
                        <div class="stat">
                            <div class="icono">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m20.45 17.39l-8.09 4.58V18.4l5.04-2.77l3.05 1.76m.55-.5V7.31L18.04 9v6.18L21 16.89m-17.45.5l8.09 4.57V18.4L6.6 15.63l-3.05 1.76m-.55-.5V7.31L5.96 9v6.18L3 16.89m.35-10.2L11.64 2v3.45L6.33 8.37l-.05.02l-2.93-1.7m17.3 0L12.36 2v3.45l5.31 2.93l.04.02l2.94-1.71m-9.01 10.9l-4.97-2.74V9.44l4.97 2.87v5.28m.72 0l4.97-2.73V9.44l-4.97 2.87v5.28M7 8.81l5-2.75l5 2.75l-5 2.88l-5-2.88Z" />
                                </svg>
                            </div>
                            <div class="texto">
                                <div class="numero">300.000</div>
                                <div class="logro">Egresados</div>
                            </div>
                        </div>
                        <div class="stat">
                            <div class="icono">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91c0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23c-1.48 0-2.93-.39-4.19-1.15l-.3-.17l-3.12.82l.83-3.04l-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24M8.53 7.33c-.16 0-.43.06-.66.31c-.22.25-.87.86-.87 2.07c0 1.22.89 2.39 1 2.56c.14.17 1.76 2.67 4.25 3.73c.59.27 1.05.42 1.41.53c.59.19 1.13.16 1.56.1c.48-.07 1.46-.6 1.67-1.18c.21-.58.21-1.07.15-1.18c-.07-.1-.23-.16-.48-.27c-.25-.14-1.47-.74-1.69-.82c-.23-.08-.37-.12-.56.12c-.16.25-.64.81-.78.97c-.15.17-.29.19-.53.07c-.26-.13-1.06-.39-2-1.23c-.74-.66-1.23-1.47-1.38-1.72c-.12-.24-.01-.39.11-.5c.11-.11.27-.29.37-.44c.13-.14.17-.25.25-.41c.08-.17.04-.31-.02-.43c-.06-.11-.56-1.35-.77-1.84c-.2-.48-.4-.42-.56-.43c-.14 0-.3-.01-.47-.01Z" />
                                </svg>
                            </div>
                            <div class="texto">
                                <div class="numero">300.000</div>
                                <div class="logro">Egresados</div>
                            </div>
                        </div>
                        <div class="stat">
                            <div class="icono">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91c0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23c-1.48 0-2.93-.39-4.19-1.15l-.3-.17l-3.12.82l.83-3.04l-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24M8.53 7.33c-.16 0-.43.06-.66.31c-.22.25-.87.86-.87 2.07c0 1.22.89 2.39 1 2.56c.14.17 1.76 2.67 4.25 3.73c.59.27 1.05.42 1.41.53c.59.19 1.13.16 1.56.1c.48-.07 1.46-.6 1.67-1.18c.21-.58.21-1.07.15-1.18c-.07-.1-.23-.16-.48-.27c-.25-.14-1.47-.74-1.69-.82c-.23-.08-.37-.12-.56.12c-.16.25-.64.81-.78.97c-.15.17-.29.19-.53.07c-.26-.13-1.06-.39-2-1.23c-.74-.66-1.23-1.47-1.38-1.72c-.12-.24-.01-.39.11-.5c.11-.11.27-.29.37-.44c.13-.14.17-.25.25-.41c.08-.17.04-.31-.02-.43c-.06-.11-.56-1.35-.77-1.84c-.2-.48-.4-.42-.56-.43c-.14 0-.3-.01-.47-.01Z" />
                                </svg>
                            </div>
                            <div class="texto">
                                <div class="numero">300.000</div>
                                <div class="logro">Egresados</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> -->

            <!--             <section class="padding" style="background-color: var(--azulOscuro)">
                <div id="estadisticas" class="max-width">
                    <div class="top">
                        <div class="texto">
                            <h2>Marcando la diferencia</h2>
                            <p>
                                Las estadísticas no hablan porque sí.
                            </p>
                        </div>
                    </div>
                    <div class="right">
                        <div class="stat">
                            <div class="icono">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M18 10.5V6l-2.11 1.06A3.999 3.999 0 0 1 12 12a3.999 3.999 0 0 1-3.89-4.94L5 5.5L12 2l7 3.5v5h-1M12 9l-2-1c0 1.1.9 2 2 2s2-.9 2-2l-2 1m2.75-3.58L12.16 4.1L9.47 5.47l2.6 1.32l2.68-1.37M12 13c2.67 0 8 1.33 8 4v3H4v-3c0-2.67 5.33-4 8-4m0 1.9c-3 0-6.1 1.46-6.1 2.1v1.1h12.2V17c0-.64-3.13-2.1-6.1-2.1Z" />
                                </svg>
                            </div>
                            <div class="texto">
                                <div class="numero">300.000</div>
                                <div class="logro">Egresados</div>
                            </div>
                        </div>
                        <div class="stat">
                            <div class="icono">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m20.45 17.39l-8.09 4.58V18.4l5.04-2.77l3.05 1.76m.55-.5V7.31L18.04 9v6.18L21 16.89m-17.45.5l8.09 4.57V18.4L6.6 15.63l-3.05 1.76m-.55-.5V7.31L5.96 9v6.18L3 16.89m.35-10.2L11.64 2v3.45L6.33 8.37l-.05.02l-2.93-1.7m17.3 0L12.36 2v3.45l5.31 2.93l.04.02l2.94-1.71m-9.01 10.9l-4.97-2.74V9.44l4.97 2.87v5.28m.72 0l4.97-2.73V9.44l-4.97 2.87v5.28M7 8.81l5-2.75l5 2.75l-5 2.88l-5-2.88Z" />
                                </svg>
                            </div>
                            <div class="texto">
                                <div class="numero">300.000</div>
                                <div class="logro">Egresados</div>
                            </div>
                        </div>
                        <div class="stat">
                            <div class="icono">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91c0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23c-1.48 0-2.93-.39-4.19-1.15l-.3-.17l-3.12.82l.83-3.04l-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24M8.53 7.33c-.16 0-.43.06-.66.31c-.22.25-.87.86-.87 2.07c0 1.22.89 2.39 1 2.56c.14.17 1.76 2.67 4.25 3.73c.59.27 1.05.42 1.41.53c.59.19 1.13.16 1.56.1c.48-.07 1.46-.6 1.67-1.18c.21-.58.21-1.07.15-1.18c-.07-.1-.23-.16-.48-.27c-.25-.14-1.47-.74-1.69-.82c-.23-.08-.37-.12-.56.12c-.16.25-.64.81-.78.97c-.15.17-.29.19-.53.07c-.26-.13-1.06-.39-2-1.23c-.74-.66-1.23-1.47-1.38-1.72c-.12-.24-.01-.39.11-.5c.11-.11.27-.29.37-.44c.13-.14.17-.25.25-.41c.08-.17.04-.31-.02-.43c-.06-.11-.56-1.35-.77-1.84c-.2-.48-.4-.42-.56-.43c-.14 0-.3-.01-.47-.01Z" />
                                </svg>
                            </div>
                            <div class="texto">
                                <div class="numero">300.000</div>
                                <div class="logro">Egresados</div>
                            </div>
                        </div>
                        <div class="stat">
                            <div class="icono">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91c0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23c-1.48 0-2.93-.39-4.19-1.15l-.3-.17l-3.12.82l.83-3.04l-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24M8.53 7.33c-.16 0-.43.06-.66.31c-.22.25-.87.86-.87 2.07c0 1.22.89 2.39 1 2.56c.14.17 1.76 2.67 4.25 3.73c.59.27 1.05.42 1.41.53c.59.19 1.13.16 1.56.1c.48-.07 1.46-.6 1.67-1.18c.21-.58.21-1.07.15-1.18c-.07-.1-.23-.16-.48-.27c-.25-.14-1.47-.74-1.69-.82c-.23-.08-.37-.12-.56.12c-.16.25-.64.81-.78.97c-.15.17-.29.19-.53.07c-.26-.13-1.06-.39-2-1.23c-.74-.66-1.23-1.47-1.38-1.72c-.12-.24-.01-.39.11-.5c.11-.11.27-.29.37-.44c.13-.14.17-.25.25-.41c.08-.17.04-.31-.02-.43c-.06-.11-.56-1.35-.77-1.84c-.2-.48-.4-.42-.56-.43c-.14 0-.3-.01-.47-.01Z" />
                                </svg>
                            </div>
                            <div class="texto">
                                <div class="numero">300.000</div>
                                <div class="logro">Egresados</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> -->

            <!--             <style>
                #estadisticas {
                    color: white;
                }

                #estadisticas h2 {
                    font-size: 30px;
                }

                #estadisticas .top {
                    margin: 30px 0;
                }

                #estadisticas .top .texto {
                    width: 60%;
                }

                #estadisticas .top p {
                    margin-top: 5px;
                    font-size: 16px
                }

                #estadisticas .bottom {
                    /* font-family: 'Poppins'; */
                    margin: 60px 0 40px 0;
                    display: flex;
                    flex-direction: row;
                    align-items: center;
                }

                #estadisticas .left {
                    width: 100%;
                    display: flex;
                    flex-direction: row;
                    justify-content: space-between;
                    /*                     display: grid;
                    grid-template-columns: repeat(4, minmax(50px, 200px));
                    grid-gap: auto; */
                }

                #estadisticas .estadistica {
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                }

                #estadisticas .numero {
                    font-size: 40px;
                    font-weight: 900;
                }

                #estadisticas .texto {
                    font-size: 16px;
                }

                #estadisticas .right {
                    width: 40%;
                }

                #estadisticas img {
                    height: 100%;
                    width: 100%;
                    object-fit: cover;
                    border-radius: 10px;
                    box-shadow: 0 4px 10px #00000080;
                    filter: brightness(.8);
                }
            </style> -->
            <!--             <svg style="transform:rotate(180deg);" viewBox="0 0 1440 100" version="1.1" xmlns="http://www.w3.org/2000/svg" class="wave">

                <path style="transform:translate(0, 1px); opacity:1" fill="rgba(7, 14, 39, 1)" d="M0,90L10,90C20,90,40,90,60,80C80,70,100,50,120,46.7C140,43,160,57,180,55C200,53,220,37,240,33.3C260,30,280,40,300,46.7C320,53,340,57,360,48.3C380,40,400,20,420,18.3C440,17,460,33,480,41.7C500,50,520,50,540,56.7C560,63,580,77,600,70C620,63,640,37,660,36.7C680,37,700,63,720,73.3C740,83,760,77,780,76.7C800,77,820,83,840,75C860,67,880,43,900,28.3C920,13,940,7,960,3.3C980,0,1000,0,1020,13.3C1040,27,1060,53,1080,60C1100,67,1120,53,1140,45C1160,37,1180,33,1200,36.7C1220,40,1240,50,1260,58.3C1280,67,1300,73,1320,63.3C1340,53,1360,27,1380,25C1400,23,1420,47,1430,58.3L1440,70L1440,100L1430,100C1420,100,1400,100,1380,100C1360,100,1340,100,1320,100C1300,100,1280,100,1260,100C1240,100,1220,100,1200,100C1180,100,1160,100,1140,100C1120,100,1100,100,1080,100C1060,100,1040,100,1020,100C1000,100,980,100,960,100C940,100,920,100,900,100C880,100,860,100,840,100C820,100,800,100,780,100C760,100,740,100,720,100C700,100,680,100,660,100C640,100,620,100,600,100C580,100,560,100,540,100C520,100,500,100,480,100C460,100,440,100,420,100C400,100,380,100,360,100C340,100,320,100,300,100C280,100,260,100,240,100C220,100,200,100,180,100C160,100,140,100,120,100C100,100,80,100,60,100C40,100,20,100,10,100L0,100Z"></path>
            </svg> -->

            <link rel="stylesheet" href="styles/carreras.css">

            <section class="padding">
                <div id="espacios" class="max-width">
                    <div class=" texto">
                        <h2>Nuestros espacios</h2>
                    </div>
                    <div class="miguel">
                        <div class="miguelCarrera right">
                            <div class="imagen">
                                <img src="https://scontent.ffdo3-1.fna.fbcdn.net/v/t1.6435-9/34047777_1535325946589497_8209035297095155712_n.jpg?_nc_cat=106&ccb=1-7&_nc_sid=b9115d&_nc_ohc=2FslpU9iVB0AX_gsr4X&_nc_ht=scontent.ffdo3-1.fna&oh=00_AfCOoEwOcuep5GFd6IbTZTSFiCb2mAsJ9Agtbc4wN5qReA&oe=64C76729    " alt="">
                                <div class="descripcion left" style="background: var(--azulOscuro);">
                                    <div class="icono">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24">
                                            <path fill="#ffffff" d="M3 5v16h6v-1.5H7V18h2v-1.5H5V15h4v-1.5H7V12h2v-1.5H5V9h4V5h1.5v4H12V7h1.5v2H15V5h1.5v4H18V7h1.5v2H21V3H5a2 2 0 0 0-2 2m3 2a1 1 0 0 1-1-1a1 1 0 0 1 1-1a1 1 0 0 1 1 1a1 1 0 0 1-1 1Z" />
                                        </svg>
                                    </div>
                                    <div class="titulo">Maestro Mayor de Obras</div>
                                    <div class="descripcion">Técnico especializado en construcciones, que posee una formación integral y conocimientos específicos sobre los procesos constructivos y diseño de sistemas constructivos adecuados al proyecto ejecutado.
                                    </div>
                                    <div class="btn"><button>Ver más</button></div>
                                </div>
                            </div>

                        </div>

                        <div class="miguelCarrera left">
                            <div class="imagen">
                                <img src="https://www.norteenlinea.com/media/k2/items/cache/a212b4dea29bcdd29dfe614eb7947b75_XL.jpg" alt="">
                                <div class="descripcion" style="background: var(--azulOscuro);">
                                    <div class="icono">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <title>flash-outline</title>
                                            <path fill="#ffffff" d="M7,2H17L13.5,9H17L10,22V14H7V2M9,4V12H12V14.66L14,11H10.24L13.76,4H9Z" />
                                        </svg>
                                    </div>
                                    <div class="titulo">Técnico en Electromecánica</div>
                                    <div class="descripcion">Técnico especializado en construcciones, que posee una formación integral y conocimientos específicos sobre los procesos constructivos y diseño de sistemas constructivos adecuados al proyecto ejecutado.
                                    </div>
                                    <div class="btn"><button>Ver más</button></div>
                                </div>
                            </div>

                        </div>

                        <div class="miguelCarrera right">
                            <div class="imagen">
                                <img src="https://scontent.ffdo3-1.fna.fbcdn.net/v/t1.6435-9/72375918_10218016293390921_2294066707104268288_n.jpg?_nc_cat=106&ccb=1-7&_nc_sid=b9115d&_nc_ohc=EsoI2Lkr-lEAX-weYPF&_nc_ht=scontent.ffdo3-1.fna&oh=00_AfASZQTT4hVumU_F_pCic8e5NzB7lhjsoYp35NqP8p6ZyA&oe=64C75ED7" alt="">
                                <div class="descripcion" style="background: var(--azulOscuro);">
                                    <div class="icono">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <title>code-json</title>
                                            <path fill="#ffffff" d="M5,3H7V5H5V10A2,2 0 0,1 3,12A2,2 0 0,1 5,14V19H7V21H5C3.93,20.73 3,20.1 3,19V15A2,2 0 0,0 1,13H0V11H1A2,2 0 0,0 3,9V5A2,2 0 0,1 5,3M19,3A2,2 0 0,1 21,5V9A2,2 0 0,0 23,11H24V13H23A2,2 0 0,0 21,15V19A2,2 0 0,1 19,21H17V19H19V14A2,2 0 0,1 21,12A2,2 0 0,1 19,10V5H17V3H19M12,15A1,1 0 0,1 13,16A1,1 0 0,1 12,17A1,1 0 0,1 11,16A1,1 0 0,1 12,15M8,15A1,1 0 0,1 9,16A1,1 0 0,1 8,17A1,1 0 0,1 7,16A1,1 0 0,1 8,15M16,15A1,1 0 0,1 17,16A1,1 0 0,1 16,17A1,1 0 0,1 15,16A1,1 0 0,1 16,15Z" />
                                        </svg>
                                    </div>
                                    <div class="titulo">Técnico en Programación</div>
                                    <div class="descripcion">Técnico especializado en construcciones, que posee una formación integral y conocimientos específicos sobre los procesos constructivos y diseño de sistemas constructivos adecuados al proyecto ejecutado.
                                    </div>
                                    <div class="btn"><button>Ver más</button></div>
                                </div>
                            </div>
                        </div>

                        <div class="miguelCarrera left">
                            <div class="imagen">
                                <img src="https://usagif.com/wp-content/uploads/upgifsok/tumbleweed-acegif-4.gif" alt="">
                                <div class="descripcion" style="background: var(--azulOscuro);">
                                    <div class="icono">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <title>desktop-classic</title>
                                            <path fill="#ffffff" d="M6,2C4.89,2 4,2.89 4,4V12C4,13.11 4.89,14 6,14H18C19.11,14 20,13.11 20,12V4C20,2.89 19.11,2 18,2H6M6,4H18V12H6V4M4,15C2.89,15 2,15.89 2,17V20C2,21.11 2.89,22 4,22H20C21.11,22 22,21.11 22,20V17C22,15.89 21.11,15 20,15H4M8,17H20V20H8V17M9,17.75V19.25H13V17.75H9M15,17.75V19.25H19V17.75H15Z" />
                                        </svg>
                                    </div>
                                    <div class="titulo">Técnico en Informática</div>
                                    <div class="descripcion">Técnico responsable de gestionar, mantener y solucionar problemas en sistemas informáticos, garantizando su correcto funcionamiento, seguridad y brindando soporte técnico a los usuarios.
                                    </div>
                                    <div class="btn"><button>Ver más</button></div>
                                </div>
                            </div>
                        </div>

                        <div class="miguelCarrera right">
                            <div class="imagen">
                                <img src="https://scontent.ffdo3-1.fna.fbcdn.net/v/t1.6435-9/36628933_1577776365677788_5952720360385282048_n.jpg?_nc_cat=107&ccb=1-7&_nc_sid=b9115d&_nc_ohc=FymwR7FPoNwAX89LiMf&_nc_ht=scontent.ffdo3-1.fna&oh=00_AfCjr9gru_IPIlrXP4JOCt4wFELmYKaDv0nfCrmz_120BQ&oe=64C749DD" alt="">
                                <div class="descripcion" style="background: var(--azulOscuro);">
                                    <div class="icono">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <title>test-tube</title>
                                            <path fill="#ffffff" d="M7,2V4H8V18A4,4 0 0,0 12,22A4,4 0 0,0 16,18V4H17V2H7M11,16C10.4,16 10,15.6 10,15C10,14.4 10.4,14 11,14C11.6,14 12,14.4 12,15C12,15.6 11.6,16 11,16M13,12C12.4,12 12,11.6 12,11C12,10.4 12.4,10 13,10C13.6,10 14,10.4 14,11C14,11.6 13.6,12 13,12M14,7H10V4H14V7Z" />
                                        </svg>
                                    </div>
                                    <div class="titulo">Técnico en Alimentos</div>
                                    <div class="descripcion">Técnico responsable de gestionar, mantener y solucionar problemas en sistemas informáticos, garantizando su correcto funcionamiento, seguridad y brindando soporte técnico a los usuarios.
                                    </div>
                                    <div class="btn"><button>Ver más</button></div>
                                </div>
                            </div>
                        </div>

                        <div class="miguelCarrera left">
                            <div class="imagen">
                                <img src="https://scontent.ffdo3-1.fna.fbcdn.net/v/t31.18172-8/21082932_1177245229043385_4749623309083510189_o.jpg?_nc_cat=105&ccb=1-7&_nc_sid=b9115d&_nc_ohc=rfnZ8WYPKmAAX_D0CBB&_nc_ht=scontent.ffdo3-1.fna&oh=00_AfAe1hfHtC4tmMTVBOXWqMeHOC7dUNLi2RtGCVay7CBG3A&oe=64C7493E" alt="">
                                <div class="descripcion" style="background: var(--azulOscuro);">
                                    <div class="icono">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <title>book-outline</title>
                                            <path fill="#ffffff" d="M18,2A2,2 0 0,1 20,4V20A2,2 0 0,1 18,22H6A2,2 0 0,1 4,20V4A2,2 0 0,1 6,2H18M18,4H13V12L10.5,9.75L8,12V4H6V20H18V4Z" />
                                        </svg>
                                    </div>
                                    <div class="titulo">Ciclo Básico</div>
                                    <div class="descripcion">Técnico responsable de gestionar, mantener y solucionar problemas en sistemas informáticos, garantizando su correcto funcionamiento, seguridad y brindando soporte técnico a los usuarios.
                                    </div>
                                    <div class="btn"><button>Ver más</button></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
            <!-- 
            <section class="padding">
                <div id="espacios" class="max-width">
                    <div class=" texto">
                        <h2>Nuestros espacios</h2>
                    </div>
                    <div class="carreras">
                        <div class="cardCarrera">
                            <div class="top">
                                <div class="icono">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24">
                                        <path fill="#505cfd" d="M3 5v16h6v-1.5H7V18h2v-1.5H5V15h4v-1.5H7V12h2v-1.5H5V9h4V5h1.5v4H12V7h1.5v2H15V5h1.5v4H18V7h1.5v2H21V3H5a2 2 0 0 0-2 2m3 2a1 1 0 0 1-1-1a1 1 0 0 1 1-1a1 1 0 0 1 1 1a1 1 0 0 1-1 1Z" />
                                    </svg>
                                </div>
                                <div class="nombreCarrera">
                                    Maestro<br />Mayor de Obras
                                </div>
                            </div>
                            <div class="bottom">
                                <a href="./informativa.php"><button>Ver más</button></a>
                            </div>
                        </div>
                        <div class="cardCarrera">
                            <div class="top">
                                <div class="icono">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <title>test-tube</title>
                                        <path fill="#505CFD" d="M7,2V4H8V18A4,4 0 0,0 12,22A4,4 0 0,0 16,18V4H17V2H7M11,16C10.4,16 10,15.6 10,15C10,14.4 10.4,14 11,14C11.6,14 12,14.4 12,15C12,15.6 11.6,16 11,16M13,12C12.4,12 12,11.6 12,11C12,10.4 12.4,10 13,10C13.6,10 14,10.4 14,11C14,11.6 13.6,12 13,12M14,7H10V4H14V7Z" />
                                    </svg>
                                </div>
                                <div class="nombreCarrera">
                                    Técnico en Tecnología<br />de los Alimentos
                                </div>
                            </div>
                            <div class="bottom">
                                <a href="./informativa.php"><button>Ver más</button></a>
                            </div>
                        </div>
                        <div class="cardCarrera">
                            <div class="top">
                                <div class="icono">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <title>flash-outline</title>
                                        <path fill="#505cfd" d="M7,2H17L13.5,9H17L10,22V14H7V2M9,4V12H12V14.66L14,11H10.24L13.76,4H9Z" />
                                    </svg>
                                </div>
                                <div class="nombreCarrera">
                                    Técnico en<br />Electromecánica
                                </div>
                            </div>
                            <div class="bottom">
                                <a href="./informativa.php"><button>Ver más</button></a>
                            </div>
                        </div>
                        <div class="cardCarrera">
                            <div class="top">
                                <div class="icono">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <title>code-json</title>
                                        <path fill="#505CFD" d="M5,3H7V5H5V10A2,2 0 0,1 3,12A2,2 0 0,1 5,14V19H7V21H5C3.93,20.73 3,20.1 3,19V15A2,2 0 0,0 1,13H0V11H1A2,2 0 0,0 3,9V5A2,2 0 0,1 5,3M19,3A2,2 0 0,1 21,5V9A2,2 0 0,0 23,11H24V13H23A2,2 0 0,0 21,15V19A2,2 0 0,1 19,21H17V19H19V14A2,2 0 0,1 21,12A2,2 0 0,1 19,10V5H17V3H19M12,15A1,1 0 0,1 13,16A1,1 0 0,1 12,17A1,1 0 0,1 11,16A1,1 0 0,1 12,15M8,15A1,1 0 0,1 9,16A1,1 0 0,1 8,17A1,1 0 0,1 7,16A1,1 0 0,1 8,15M16,15A1,1 0 0,1 17,16A1,1 0 0,1 16,17A1,1 0 0,1 15,16A1,1 0 0,1 16,15Z" />
                                    </svg>
                                </div>
                                <div class="nombreCarrera">
                                    Técnico en <br />Programación
                                </div>
                            </div>
                            <div class="bottom">
                                <a href="./informativa.php"><button>Ver más</button></a>
                            </div>
                        </div>
                        <div class="cardCarrera">
                            <div class="top">
                                <div class="icono">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <title>desktop-classic</title>
                                        <path fill="#505cfd" d="M6,2C4.89,2 4,2.89 4,4V12C4,13.11 4.89,14 6,14H18C19.11,14 20,13.11 20,12V4C20,2.89 19.11,2 18,2H6M6,4H18V12H6V4M4,15C2.89,15 2,15.89 2,17V20C2,21.11 2.89,22 4,22H20C21.11,22 22,21.11 22,20V17C22,15.89 21.11,15 20,15H4M8,17H20V20H8V17M9,17.75V19.25H13V17.75H9M15,17.75V19.25H19V17.75H15Z" />
                                    </svg>
                                </div>
                                <div class="nombreCarrera">
                                    Técnico en<br />Informática
                                </div>
                            </div>
                            <div class="bottom">
                                <a href="./informativa.php"><button>Ver más</button></a>
                            </div>
                        </div>
                        <div class="cardCarrera">
                            <div class="top">
                                <div class="icono">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <title>book-outline</title>
                                        <path fill="#505CFD" d="M18,2A2,2 0 0,1 20,4V20A2,2 0 0,1 18,22H6A2,2 0 0,1 4,20V4A2,2 0 0,1 6,2H18M18,4H13V12L10.5,9.75L8,12V4H6V20H18V4Z" />
                                    </svg>
                                </div>
                                <div class="nombreCarrera">
                                    Ciclo<br />Básico
                                </div>
                            </div>
                            <div class="bottom">
                                <a href="./informativa.php"><button>Ver más</button></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section> -->

            <section class="padding" style="background-color: #f6f7f9">
                <div id="noticias" class="max-width">
                    <div class="texto">
                        <h2>Noticias</h2>
                    </div>

                    <div id="cardsNoticias" class="multiple-items">

                        <?php foreach ($noticias as $noticia) : ?>
                            <a href="noticia.php?id=<?= $noticia->getId() ?>">
                                <div class="cardNoticia">
                                    <div class="noticia">
                                        <img src="img/noticias/<?= $noticia->getPortada() ?>" alt="" />
                                        <div class="texto">
                                            <div class="top">
                                                <div class="categoria">
                                                    <?= $noticia->getCategoria()->getCategoria() ?>
                                                </div>
                                            </div>

                                            <div class="bottom">
                                                <div class="fecha">
                                                    <?= fechaEspanol(date_format($noticia->getFecha(), 'd/m/Y')) ?>
                                                </div>
                                                <div class="titulo">
                                                    <?= $noticia->getTitulo() ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>

                        <?php endforeach ?>
                    </div>
                    <div class="verMas">
                        <a href="noticias.php"><button>Ver más</button></a>
                    </div>
                </div>
            </section>

            <section class="padding">
                <div id="eventos" class="max-width">
                    <div class="texto">
                        <h2>Eventos</h2>
                    </div>

                    <div id="cardsEventos" class="multiple-items">
                        <?php foreach ($eventos as $evento) : ?>
                            <a href="evento.php?id=<?= $evento->getId() ?>">
                                <div class="cardEvento">
                                    <div class="evento">
                                        <img src="img/eventos/<?= $evento->getPortada() ?>" alt="" />
                                        <div class="container">
                                            <div class="texto">
                                                <div class="fecha">
                                                    <?= fechaEspanol(date_format($evento->getFecha(), 'd/m/Y')) ?>
                                                </div>

                                                <div class="titulo">
                                                    <?= $evento->getTitulo() ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach ?>
                    </div>
                    <div class="verMas">
                        <a href="eventos.php"><button>Ver más</button></a>
                    </div>
                </div>
            </section>

            <script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
            <script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
            <script type="text/javascript" src="slick/slick.min.js"></script>

            <script>
                $('.multiple-items#cardsNoticias').slick({
                    infinite: true,
                    slidesToShow: 3,
                    slidesToScroll: 3,
                    dots: true,
                    speed: 300,
                    accessibility: true,
                    arrows: true,
                    draggable: true,
                    infinite: true,
                    autoplay: true,
                    autoPlaySpeed: 300,

                    responsive: [{
                            breakpoint: 1024,
                            settings: {
                                slidesToShow: 2,
                                slidesToScroll: 2
                            }
                        },

                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1
                            }
                        }
                    ]

                });

                $('.multiple-items#cardsEventos').slick({
                    infinite: false,
                    slidesToShow: 2,
                    slidesToScroll: 2,
                    dots: true,
                    speed: 300,
                    accessibility: true,
                    arrows: true,
                    draggable: true,
                    infinite: true,
                    autoplay: true,
                    autoPlaySpeed: 300,

                    responsive: [{
                            breakpoint: 1024,
                            settings: {
                                slidesToShow: 2,
                                slidesToScroll: 2
                            }
                        },

                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1
                            }
                        }
                    ]

                });
            </script>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/nanogallery2/dist/jquery.nanogallery2.min.js"></script>

            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nanogallery2/dist/css/nanogallery2.min.css" />

            <script src="https://cpwebassets.codepen.io/assets/common/stopExecutionOnTimeout-2c7831bb44f98c1391d6a4ffda0e1fd302503391ca806e7fcc7b9b87197aec26.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
            <script src="https://unpkg.com/nanogallery2/dist/jquery.nanogallery2.js"></script>
            <!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> -->
            <!-- <link href="css/nanogallery.min.css" rel="stylesheet" type="text/css"> -->
            <!-- <script type="text/javascript" src="jquery.nanogallery.min.js"></script> -->

            <section class="padding" style="background-color: #f6f7f9">
                <div class="max-width">
                    <div class="texto">
                        <h2>Galería</h2>
                    </div>

                    <div id="my_nanogallery2"></div>

                    <script id="rendered-js">
                        jQuery(document).ready(function() {
                            jQuery("#my_nanogallery2").nanogallery2({
                                items: [{
                                    src: 'berlin1.jpg',
                                    srct: 'berlin1t.jpg',
                                    title: 'Title Image'
                                }],

                                thumbnailWidth: 'auto',
                                thumbnailHeight: 170,
                                itemsBaseURL: 'https://nanogallery2.nanostudio.org/samples/',
                                locationHash: false
                            });

                        });
                        //# sourceURL=pen.js
                    </script>

                    <div class="verMas">
                        <a href=""><button>Ver más</button></a>
                    </div>
                </div>
            </section>
        </main>

        <h3>
            nanogallery2 - video and photo gallery (javascript method)
            <a href="https://nanogallery2.nanostudio.org/" target="_blank">[more...]</a>
        </h3>







        <style>
            .countdown-container {
                padding: 20px;
                background-color: #222222;
                margin-bottom: 20px;
                -webkit-border-radius: 6px;
                -moz-border-radius: 6px;
                border-radius: 6px;
            }

            .countdown-container .number {
                font-size: 32px;
                text-align: center;
                padding-top: 20px;
                color: #FFFFFF;
                background-color: #000000;
                height: 90px;
            }

            .countdown-container .concept {
                font-size: 28px;
                text-align: center;
                color: #000000;
            }
        </style>
        <!--         <div id="countdown1"></div>

        <script>
            const getTime = dateTo => {
                let now = new Date(),
                    time = (new Date(dateTo) - now + 1000) / 1000,
                    seconds = ('0' + Math.floor(time % 60)).slice(-2),
                    minutes = ('0' + Math.floor(time / 60 % 60)).slice(-2),
                    hours = ('0' + Math.floor(time / 3600 % 24)).slice(-2),
                    days = Math.floor(time / (3600 * 24));

                return {
                    seconds,
                    minutes,
                    hours,
                    days,
                    time
                }
            };

            const countdown = (dateTo, element) => {
                const item = document.getElementById(element);

                const timerUpdate = setInterval(() => {
                    let currenTime = getTime(dateTo);
                    item.innerHTML = `
            <div class="row">
                <div class="col-lg-2">
                    <div class="countdown-container">
                        <div class="number">
                            ${currenTime.days}
                        </div>
                        <div class="concept">
                            Días
                        </div>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="countdown-container">
                        <div class="number">
                            ${currenTime.hours}
                        </div>
                        <div class="concept">
                            Horas
                        </div>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="countdown-container">
                        <div class="number">
                            ${currenTime.minutes}
                        </div>
                        <div class="concept">
                            Minutos
                        </div>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="countdown-container">
                        <div class="number">
                            ${currenTime.seconds}
                        </div>
                        <div class="concept">
                            Segundos
                        </div>
                    </div>
                </div>
            </div>`;

                    if (currenTime.time <= 1) {
                        clearInterval(timerUpdate);
                        alert('Fin de la cuenta ' + element);
                    }

                }, 1000);
            };

            const div = document.querySelector('#countdown1')
            countdown("20-11-2023", div);
        </script> -->

        <!--         <script>
            const content = document.querySelector('main');
            document.addEventListener('DOMContentLoaded', () => content.remove());
        </script> -->

        <script>
            const el = document.querySelector('#hero .imagen');

            const alto = el.clientHeight;
            const ancho = el.clientWidth;

            el.addEventListener('mousemove', e => {
                const {
                    layerX,
                    layerY
                } = e;

                const yRotacion = ((layerX - ancho / 2) / ancho * 3) * 20;
                const xRotacion = ((layerY - alto / 2) / alto * 3) * 20;

                const string = `perspective(500px) scale(1.15) rotateY(${yRotacion}deg) rotateX(${xRotacion}deg)`;

                el.style.transition = ".3s all";
                el.style.transform = string;
            })

            el.addEventListener('mouseout', e => {
                el.style.transition = ".6s all";
                el.style.transform = `perspective(500px) scale(1) rotateY(0) rotateX(0)`;
            })
        </script>

        <!--         <div id="galeriaImg" class="grid max-width" data-masonry='{ "itemSelector": ".grid-item", "columnWidth": 200 }'>

            <div class="grid-item">
                <img src="https://eest3savio.netlify.app/img/8.jpg" alt="" class="imgGaleria2">
            </div>
            <div class="grid-item">
                <img src="https://eest3savio.netlify.app/img/6.jpg" alt="" class="imgGaleria2">
            </div>
            <div class="grid-item">
                <img src="https://eest3savio.netlify.app/img/5.jpg" alt="" class="imgGaleria2">
            </div>


            <div class="grid-item">
                <img src="https://eest3savio.netlify.app/img/2.jpg" alt="" class="imgGaleria2">
            </div>
            <div class="grid-item">
                <img src="https://eest3savio.netlify.app/img/3.jpg" alt="" class="imgGaleria2">
            </div>
            <div class="grid-item">
                <img src="https://eest3savio.netlify.app/img/1.jpg" alt="" class="imgGaleria2">
            </div>


            <div class="grid-item">
                <img src="https://eest3savio.netlify.app/img/4.jpg" alt="" class="imgGaleria2">
            </div>
            <div class="grid-item">
                <img src="https://eest3savio.netlify.app/img/7.jpg" alt="" class="imgGaleria2">
            </div>
            <div class="grid-item">
                <img src="https://eest3savio.netlify.app/img/9.jpg" alt="" class="imgGaleria2">
            </div>

        </div> -->

        <!-- <script src="masonry/masonry.pkgd.min.js"></script> -->
        <!--         <script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
        <script>
            $('.grid').masonry({
                // options
                itemSelector: '.grid-item',
                columnWidth: 100,
                gutter: 20,
                // fitWidth: true
            });
        </script>

        <style>
            .grid-item {
                width: 200px;
                height: 200px;
                margin: 20px 0;
            }

            .grid-item--width2 {
                width: 400px;
                height: 400px
            }

            .imgGaleria2 {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
        </style> -->

        <?php include('template/footer.php')
        ?>
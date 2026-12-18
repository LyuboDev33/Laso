<footer class=" no-bottom two" style="background-image: url(/assets/img/footer-2.jpg);">

    <div class="container">

        <div class="row">

            {{-- COLUMN 1 - LASO --}}
            <div class="col-lg-4">

                <div class="logo">

                    <x-logo width="160" />

                    <p>
                        LASO е абонаментна услуга за lead generation реклами в Meta,
                        създадена специално за малкия бизнес в сферата на услугите.
                        Ние се грижим за рекламата, а вие се фокусирате върху бизнеса си.
                    </p>

                    <img class="rounded-pill welcome-clients" src="/assets/img/welcome/welcome-clients.jpeg"
                        alt="LASO клиенти">

                    <h6>
                        Реклама, създадена да генерира реални запитвания
                    </h6>

                </div>

            </div>


            {{-- COLUMN 2 - USEFUL LINKS --}}
            <div class="col-lg-4">

                <div class="footer-links">

                    <h3>
                        Полезни връзки
                    </h3>

                    <div class="boder"></div>

                    <ul>

                        <li>
                            <i class="fa-solid fa-angle-right"></i>

                            <a href="{{ route('contact') }}">
                                Свържете се с нас
                            </a>
                        </li>

                        <li>
                            <i class="fa-solid fa-angle-right"></i>

                            <a href="{{ route('pricing') }}">
                                Абонаментни планове
                            </a>
                        </li>



                    </ul>

                </div>

            </div>


            {{-- COLUMN 3 - INFORMATION --}}
            <div class="col-lg-4">

                <div class="footer-links">

                    <h3>
                        Информация
                    </h3>

                    <div class="boder"></div>

                    <ul>


                        <li>
                            <i class="fa-solid fa-angle-right"></i>

                            <a href="{{ route('privacy') }}">
                                Политика за поверителност
                            </a>
                        </li>

                        <li>
                            <i class="fa-solid fa-angle-right"></i>

                            <a href="{{ route('terms') }}">
                                Общи условия
                            </a>
                        </li>

                        <li>
                            <i class="fa-solid fa-angle-right"></i>

                            <a href="{{ route('cookies') }}">
                                Политика за бисквитки
                            </a>
                        </li>

                        <li>
                            <i class="fa-solid fa-angle-right"></i>

                            <a href="{{ route('processing') }}">
                                Обработка на личните данни
                            </a>
                        </li>




                    </ul>

                </div>

            </div>

        </div>


        <div class="copyrights">

            <p>
                Авторски права © LASO 2026 г. Всички права запазени.
            </p>

            <ul class="social-icon">

                <li>
                    <a target="_blank" href="https://www.facebook.com/profile.php?id=61593871927255">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                </li>



                <li>
                    <a target="_blank" href="https://www.instagram.com/laso.ads/">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </li>

                <li>
                    <a target="_blank" href="https://www.linkedin.com/company/lasoads/home/">
                        <i class="fa-brands fa-linkedin"></i>
                    </a>
                </li>

            </ul>

        </div>

    </div>

</footer>

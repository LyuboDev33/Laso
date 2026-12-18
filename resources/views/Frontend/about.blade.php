<x-frontend>


    @section('SEO')
        <!-- Primary SEO -->
        <title>За нас | LASO – Достъпна Meta реклама за малкия бизнес</title>

        <meta name="description"
            content="Научете повече за LASO и нашата мисия да направим Meta и Facebook рекламата достъпна за малкия бизнес. Професионално управление с лесен абонамент.">

        <meta name="keywords"
            content="LASO, за LASO, за нас, Meta реклама, Facebook реклама, Instagram реклама, Meta Ads, lead generation, реклама за малък бизнес, абонаментна реклама, дигитален маркетинг, генериране на запитвания, управление на реклами">

        <meta name="robots" content="index, follow, max-image-preview:large">

        <link rel="canonical" href="{{ url()->current() }}">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:locale" content="bg_BG">
        <meta property="og:site_name" content="LASO">

        <meta property="og:title" content="За нас | LASO – Достъпна Meta реклама за малкия бизнес">

        <meta property="og:description"
            content="Вярваме, че рекламата не трябва да бъде привилегия. Открийте как LASO помага на малкия бизнес да достига до потенциални клиенти чрез достъпна и лесна за използване Meta реклама.">

        <meta property="og:url" content="{{ url()->current() }}">

        <meta property="og:image" content="{{ asset('assets/images/seo.jpg') }}">
        <meta property="og:image:secure_url" content="{{ asset('assets/images/seo.jpg') }}">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="LASO – Професионална Meta реклама, достъпна за малкия бизнес">

        <!-- Twitter / X -->
        <meta name="twitter:card" content="summary_large_image">

        <meta name="twitter:title" content="За нас | LASO – Достъпна Meta реклама за малкия бизнес">

        <meta name="twitter:description"
            content="LASO е създаден с мисията да направи професионалната Meta реклама по-достъпна за малкия бизнес. Един модел, една ясна цел – повече възможности за развитие.">

        <meta name="twitter:image" content="{{ asset('assets/images/seo.jpg') }}">
        <meta name="twitter:image:alt" content="LASO – Повече възможности за малкия бизнес">
    @endsection

    <section class="mt-5 about-us-1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="propel-img two">
                        <img src="/assets/img/welcome/together-3.png" alt="Together">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="together">
                        <h2>За хората, които създават нещо свое</h2>
                        <p>Зад всеки малък бизнес стои човек, който е решил да опита. Да превърне умение, идея или мечта
                            в нещо свое. Понякога с голям план.

                            <br><br> Понякога просто с достатъчно смелост да направи първата крачка.
                            Ние вярваме, че тези хора заслужават достъп до същите възможности, които имат и по-големите
                            компании.
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-model" style="background-image: url(/assets/img/background-1.png);">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="heading two">
                        <h6>ФОКУСИРАН ПОДХОД</h6>
                        <h2>Един модел. Една ясна цел.</h2>
                    </div>
                    <div class="nav two nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home"
                            aria-selected="true"> Реклама</button>
                        <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-profile" type="button" role="tab"
                            aria-controls="v-pills-profile" aria-selected="false">Потенциални клиенти</button>
                        <button class="nav-link" id="v-pills-coffee-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-coffee" type="button" role="tab"
                            aria-controls="v-pills-coffee" aria-selected="false">Резултати</button>
                    </div>
                </div>
            </div>
            <div>
                <div class="tab-content" id="v-pills-tabContent" data-aos="fade-up" data-aos-delay="200"
                    data-aos-duration="400">
                    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                        aria-labelledby="v-pills-home-tab">
                        <div class="row">
                            <div class="col-lg-5">
                                <div class="tabs-text">
                                    <i>
                                        <img src="/assets/img/about/about-section1.png?v=<?= time() ?>"
                                            alt="marketing-icon">
                                    </i>
                                    <h4>Реклама</h4>
                                    <p>Създаваме и управляваме Meta кампании, съобразени с вашия бизнес и избрания план.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="tabs-img img-hover">
                                    <figure>
                                        <img src="/assets/img/about/tab-imgs.jpg" alt="tabs-img">
                                    </figure>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-profile" role="tabpanel"
                        aria-labelledby="v-pills-profile-tab">
                        <div class="row">
                            <div class="col-lg-5">
                                <div class="tabs-text">
                                    <i>
                                        <img src="/assets/img/about/about-section-3.png?v=<?= time() ?>"
                                            alt="marketing-icon">
                                    </i>
                                    <h4>Потенциални клиенти</h4>
                                    <p>Насочваме рекламата към хора, които проявяват интерес към вашите услуги или
                                        предложения.</p>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="tabs-img img-hover">
                                    <figure>
                                        <img src="/assets/img/about/tab-imgs.jpg" alt="tabs-img">
                                    </figure>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-coffee" role="tabpanel"
                        aria-labelledby="v-pills-coffee-tab">
                        <div class="row">
                            <div class="col-lg-5">
                                <div class="tabs-text">
                                    <i>
                                        <img src="/assets/img/about/about-section2.png?v=<?= time() ?>"
                                            alt="marketing-icon">
                                    </i>
                                    <h4>Резултати</h4>
                                    <p>Получавате потенциалните клиенти директно във вашия LASO профил и можете да се
                                        свържете с тях.</p>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="tabs-img img-hover">
                                    <figure>
                                        <img src="/assets/img/about/tab-imgs.jpg" alt="tabs-img">
                                    </figure>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <section class="gap section-business">
        <div class="container">
            <h3>Laso</h3>
            <div class="row align-items-end">
                <div class="col-lg-6">
                    <div class="heading two">
                        <h2>ПЪРВИ ПО РОДА СИ.</h2>
                    </div>
                    <div class="better-business">
                        <p>Рекламата като абонамент.
                            LASO въвежда абонаментния модел за lead generation реклама в България.
                            Избираш план.
                            Плащаш месечно.
                            Получаваш резултатите в профила си.
                            Просто. Предвидимо. Без усложнения.</p>
                        <div class="count-style">
                            <div class="count-text">
                                <div class="d-flex justify-content-center">
                                    <h2 class="count" data-number="42">42</h2>
                                    <sup>k</sup>
                                </div>
                                <p>Project has been completed</p>
                            </div>
                            <div class="count-text">
                                <div class="d-flex justify-content-center">
                                    <h2 class="count" data-number="5">5</h2>
                                    <sup>%</sup>
                                </div>
                                <p>Companies success rate</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="business-img">
                        <img src="assets/img/business.png" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <div class="gap">

        <div class="container">

            <div class="trusted-by">

                <h5>
                    Довериха ни се <span>бизнеси от различни сфери</span>
                </h5>

                <div id="aboutPage" class="splide logodata" aria-label="Нашите клиенти">

                    <div class="splide__track">

                        <ul class="splide__list">

                            <li class="splide__slide">
                                <div class="partner">
                                    <img src="/assets/img/about/altegra.jpeg" alt="Altegra">
                                </div>
                            </li>

                            <li class="splide__slide">
                                <div class="partner">
                                    <img src="/assets/img/about/dmd.jpeg" alt="DMD">
                                </div>
                            </li>

                            <li class="splide__slide">
                                <div class="partner">
                                    <img src="/assets/img/about/motoreta-kids.jpeg" alt="Motoreta Kids">
                                </div>
                            </li>

                            <li class="splide__slide">
                                <div class="partner">
                                    <img src="/assets/img/about/shift.jpeg" alt="Shift">
                                </div>
                            </li>

                            <li class="splide__slide">
                                <div class="partner">
                                    <img src="/assets/img/about/te.jpeg" alt="TE">
                                </div>
                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <section class=" mt-5 accordion-section about-us-2">
        <div class="container">
            <div class="heading two">
                <h2>Повече възможности за малкия бизнес</h2>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <p>
                        LASO е създаден с една проста идея: когато рекламата работи правилно, тя трябва да помага на
                        бизнеса да расте, а не да се превръща в поредната трудност по пътя му. <br><br>
                        Избираме модел, който позволява на повече предприемачи да достигат до потенциални клиенти, да
                        развиват услугите си и да изграждат нещо устойчиво.
                        Защото вярваме, че малкият бизнес не означава малки амбиции.

                    </p>
                    <div class="accordion mt-5">
                        <div class="accordion-item active">
                            <a href="javascript:void(0)" class="heading">
                                <div class="icon"></div>
                                <div>ПЪРВИ ПО РОДА СИ</div>
                            </a>

                            <div class="content" style="display: block;">
                                <p>Рекламата като абонамент.</p>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <a href="javascript:void(0)" class="heading">
                                <div class="icon"></div>
                                <div>
                                    LASO въвежда абонаментния модел за lead generation реклама в България.
                                </div>
                            </a>

                            <div class="content">
                                <p>
                                    Избираш план.
                                    Плащаш месечно.
                                    Получаваш резултатите в профила си.
                                    Просто. Предвидимо. Без усложнения.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="accordio-img">
                        <img src="/assets/img/about/accordion-new.png" alt="accordio-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="gap">

        <div class="container">

            <div class="heading">

                <img src="/assets/img/heading-img.png" alt="heading-img">

                <h6>ПОВЕЧЕ СТОЙНОСТ. ЕДНА ФИКСИРАНА ЦЕНА</h6>

                <h2>Един абонамент. Всичко необходимо за вашата реклама.</h2>

            </div>

            <div id="laso-services-slider" class="splide" aria-label="Какво включва абонаментът">

                <div class="splide__track">

                    <ul class="splide__list">

                        <!-- Рекламни материали -->
                        <li class="splide__slide">

                            <div class="services">

                                <i>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="3" width="18" height="18" rx="3" />
                                        <path d="M10 8l6 4-6 4z" />
                                    </svg>
                                </i>

                                <a>Рекламни материали</a>

                                <p>
                                    Създаваме видео реклами, а при по-високите
                                    абонаментни планове и статични рекламни визии,
                                    съобразени с вашия бизнес.
                                </p>

                            </div>

                        </li>


                        <!-- Рекламен бюджет -->
                        <li class="splide__slide">

                            <div class="services">

                                <i>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5">
                                        <rect x="2" y="5" width="20" height="14" rx="3" />
                                        <path d="M2 9h20M6 15h4M13 15h4" />
                                    </svg>
                                </i>

                                <a>Включен рекламен бюджет</a>

                                <p>
                                    Рекламният бюджет във Facebook и Instagram
                                    е част от цената на вашия абонамент.
                                    Не е необходимо да плащате допълнително за него.
                                </p>

                            </div>

                        </li>


                        <!-- Стратегия и управление -->
                        <li class="splide__slide">

                            <div class="services">

                                <i>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5">
                                        <circle cx="12" cy="12" r="10" />
                                        <circle cx="12" cy="12" r="6" />
                                        <circle cx="12" cy="12" r="2" />
                                    </svg>
                                </i>

                                <a>Стратегия и управление</a>

                                <p>
                                    Разработваме рекламна стратегия за вашия
                                    бизнес, управляваме и оптимизираме рекламите
                                    с фокус върху привличането на потенциални клиенти.
                                </p>

                            </div>

                        </li>


                        <!-- Потенциални клиенти -->
                        <li class="splide__slide">

                            <div class="services">

                                <i>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5">
                                        <circle cx="9" cy="7" r="3" />
                                        <path d="M2 21v-4a7 7 0 0 1 14 0v4z" />
                                        <path d="M17 4a3 3 0 0 1 0 6M18 14a5 5 0 0 1 4 5v2" />
                                    </svg>
                                </i>

                                <a>Потенциални клиенти</a>

                                <p>
                                    Получавате запитвания от хора, проявили
                                    интерес към вашите услуги, директно
                                    във вашия LASO профил.
                                </p>

                            </div>

                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </section>


    <section class="ads-campaing-section" style="

        padding-top: 100px;
    padding-bottom: 100px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 align-self-start">
                    <div class="propel-img">
                        <img class="propel-stats" src="/assets/img/about/aboutt-new.png" alt="Propel">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="heading two">
                        <h2>Рекламата не трябва да бъде привилегия</h2>
                    </div>
                    <div class="propel-text">
                        <p>Дигиталната реклама често изглежда сложна, изисква време и знания, а професионалното ѝ
                            управление невинаги е финансово достъпно за един малък бизнес.
                            Затова създадохме LASO. <br> <br>
                            За да направим Meta lead generation рекламата по-разбираема, по-достъпна и по-лесна за
                            използване.
                        </p>
                        <div class="propel">
                            <div><i><img src="/assets/img/about/propel-icon-1.png" alt="propel-icon"></i></div>
                            <div>
                                <h5>Без необходимост от големи бюджети</h5>
                                <p>LASO прави професионалната lead generation реклама достъпна и за малкия бизнес.</p>
                            </div>
                        </div>
                        <div class="propel">
                            <div><i><img src="/assets/img/about/propel-icon-2.png" alt="propel-icon"></i></div>
                            <div>
                                <h5>Без сложни процеси или дългосрочни ангажименти</h5>
                                <p>Избираш план, предоставяш необходимата информация и LASO поема рекламата — без сложни
                                    процеси и дългосрочен договор.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initializeLasoAboutPartnersSlider();
            initializeLasoAboutServicesSlider();
        });

        function initializeLasoAboutPartnersSlider() {

            const slider = document.getElementById('aboutPage');

            if (!slider || typeof Splide === 'undefined') {
                return;
            }

            new Splide(slider, {
                type: 'loop',
                perPage: 5,
                perMove: 1,
                gap: '20px',
                arrows: false,
                pagination: false,
                autoplay: true,
                interval: 3000,
                pauseOnHover: true,
                pauseOnFocus: true,
                speed: 800,

                breakpoints: {
                    1200: {
                        perPage: 4
                    },
                    991: {
                        perPage: 3
                    },
                    576: {
                        perPage: 2
                    }
                }

            }).mount();
        }

        function initializeLasoAboutServicesSlider() {

            const slider = document.getElementById('laso-services-slider');

            if (!slider || typeof Splide === 'undefined') {
                return;
            }

            new Splide(slider, {
                type: 'loop',
                perPage: 3,
                perMove: 1,
                gap: '20px',
                pagination: true,
                arrows: true,
                autoplay: true,
                interval: 4000,
                pauseOnHover: true,
                pauseOnFocus: true,

                breakpoints: {
                    1199: {
                        perPage: 3
                    },
                    991: {
                        perPage: 2
                    },
                    575: {
                        perPage: 1
                    }
                }

            }).mount();
        }
    </script>


</x-frontend>

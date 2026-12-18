<x-frontend>


@section('SEO')
    <!-- Primary SEO -->
    <title>LASO | Meta и Facebook реклама за малкия бизнес</title>

    <meta name="description"
        content="LASO предлага Meta и Facebook реклама за малкия бизнес с включен рекламен бюджет, рекламни материали и управление. Привличайте потенциални клиенти с абонамент.">

    <meta name="keywords"
        content="LASO, Meta реклама, Facebook реклама, Instagram реклама, Meta Ads, Facebook Ads, lead generation, генериране на запитвания, реклама за малък бизнес, абонаментна реклама, управление на реклами, реклама за услуги">

    <meta name="robots" content="index, follow, max-image-preview:large">

    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="bg_BG">
    <meta property="og:site_name" content="LASO">

    <meta property="og:title"
        content="LASO | Meta и Facebook реклама за малкия бизнес">

    <meta property="og:description"
        content="Рекламата не трябва да бъде сложна. LASO предлага абонаментна Meta реклама с включен бюджет, рекламни материали и управление на кампаниите. Всичко необходимо, за да привличате нови потенциални клиенти.">

    <meta property="og:url" content="{{ url()->current() }}">

    <meta property="og:image" content="{{ asset('assets/images/seo.jpg') }}">
    <meta property="og:image:secure_url" content="{{ asset('assets/images/seo.jpg') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt"
        content="LASO – Meta и Facebook реклама за малкия бизнес">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">

    <meta name="twitter:title"
        content="LASO | Meta и Facebook реклама за малкия бизнес">

    <meta name="twitter:description"
        content="Привличайте потенциални клиенти с LASO. Абонаментна Meta реклама с включен рекламен бюджет, рекламни материали и професионално управление.">

    <meta name="twitter:image" content="{{ asset('assets/images/seo.jpg') }}">
    <meta name="twitter:image:alt"
        content="LASO – Абонаментна Meta реклама за малкия бизнес">


@endsection



    {{-- HERO --}}
    <section class="hero-section-two">
        <div class="container">
            <div class="row align-items-center gap-5 gap-sm-0">

                <div class="col-lg-6">

                    <div class="hero-two-texr">

                        <h1>
                            Рекламата не трябва да бъде сложна.
                        </h1>

                        <p class="mb-2">
                            Представете си АБОНАМЕНТ за РЕКЛАМА на цена, сравнима с месечните ви разходи за телефон, интернет и телевизия.

                        </p>

                        <p class="mb-2">
                           LASO е абонаментна услуга за Meta реклама, създадена за малкия бизнес в сферата на услугите - с включен рекламен бюджет, рекламни материали и управление на кампаниите.                      Всичко необходимо, за да привличате нови клиенти.

                        </p>



                        {{-- <a href="#pricing" class="btn">
                            Започни
                        </a> --}}

                        <a class="btn" href="#how-it-works">
                            Как работи
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        {{-- <ul class="star">


                            <li>
                                <p>Реклама, насочена към реални запитвания</p>
                            </li>

                        </ul> --}}

                        <img src="/assets/img/hero-shaps.png" alt="LASO" class="hero-shaps">

                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="hero-two-img">

                        <img src="/assets/img/welcome/hero-m.png" alt="LASO клиентски профил">

                        <img src="/assets/img/hero-icon.png" alt="LASO" class="hero-icon">

                        <div class="use-app">

                            <img class="welcome-clients" src="/assets/img/welcome/welcome-clients.jpeg?v=<?php echo time() ?>" alt="LASO клиенти">

                            <h6>
                                Десетки бизнеси вече използват услугата.
                            </h6>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>
    {{-- HERO END --}}

    {{-- <section class="hero-section-one">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-one-text">
                    <h1>We Focus on Growing Your Brand Online</h1>
                    <h5>Web design &amp; development is an umbrella term that describes the process of creating a website</h5>
                    <div><a href="#" class="btn">Get Started</a>
                        <a href="#" class="btn two">find out more</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-one-img">
                    <img src="assets/img/hero-one-img.png" alt="hero-one-img">
                    <div class="shaps-hero"><img src="/assets/img/shaps-1.png" alt="dots-shaps" class="shaps-1"></div>

                </div>
            </div>
        </div>
    </div>
</section> --}}



    {{-- WHAT IS LASO --}}
    <section class="gap">

        <div class="container">

            <div class="row">

                <div class="col-lg-6">

                    <div class="intelligent">

                        <h2>
                            Как работи LASO?
                        </h2>

                        <img src="/assets/img/welcome/intelligent.png" alt="Какво представлява LASO">

                        <img src="/assets/img/dots-shaps.png" alt="LASO" class="dots-shaps">

                        <img src="/assets/img/shaps-1.png" alt="LASO" class="shaps-1">

                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="intelligent-text mt-5 mt-md-0">

                        <p>
                            Представете си услуга, която работи като всеки друг месечен
                            абонамент, който вече имате — телефон, телевизия,
                            стрийминг платформа. Само че вместо забавление,
                            тя ви носи нови клиенти.
                            <br><br>



                        </p>


                        <div class="row">

                            <div class="col-md-6">

                                <i class="fa-regular fa-id-card"></i>

                                <a href="#pricing">
                                    <h4>
                                        Фиксиран месечен или годишен абонамент
                                    </h4>
                                </a>

                                <p>
                                    Без скрити такси и без неприятни изненади.
                                </p>

                            </div>


                            <div class="col-md-6" id="how-it-works">

                                <i class="two">
                                    <img src="/assets/img/intelligent-icon-2.png" alt="Meta реклама">
                                </i>

                                <a href="#how-it-works">
                                    <h4>
                                        Фокус върху запитвания
                                    </h4>
                                </a>

                                <p>
                                    Кампаниите са създадени с конкретната цел
                                    да привличат потенциални клиенти.
                                </p>

                            </div>

                        </div>


                        <div class="video position-relative">

                            <a data-fancybox="" href="https://player.vimeo.com/video/1254936314?h=543645e492">
                                <i>

                                    <svg width="11" height="17" viewBox="0 0 11 17" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11 8.49951L0.5 0.27227L0.5 16.7268L11 8.49951Z" fill="#fff"></path>
                                    </svg>

                                </i>
                            </a>

                            <img src="/assets/img/welcome/thumbnail.jpg" alt="Видео представяне на LASO">

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>
    {{-- WHAT IS LASO END --}}



    {{-- SIMPLE PROCESS --}}
    <section class="gap no-top">

        <div class="container">

            <div class="heading">

                {{-- <img src="/assets/img/heading-img.png" alt="Как работи LASO"> --}}
                <x-laso/>

                <h6>
                    ЛЕСЕН ПРОЦЕС
                </h6>

                <h2>
                    Рекламата в няколко лесни стъпки
                </h2>

            </div>


            <div class="steps-run row">

                <div class="steps shadow col-4">

                    <i>
                        <img src="/assets/img/steps/step1.png" alt="Избирате абонаментен план">

                    </i>

                    <span>1</span>

                    <h4>
                        Избирате абонаментен план
                    </h4>

                    <p>
                        Избирате плана, който най-добре отговаря
                        на нуждите на вашия бизнес.
                    </p>

                </div>


                <div class="steps shadow col-4">

                    <i>
                        <img src="/assets/img/steps/step2.png" alt="Създайте профил">
                    </i>

                    <span>2</span>

                    <h4>
                        Създавате профил и ни давате информация
                    </h4>

                    <p>
                        Попълвате необходимата информация за бизнеса
                        и качвате рекламните си материали.
                    </p>

                </div>


                <div class="steps shadow col-4">

                    <i>
                        <img src="/assets/img/steps/step-3.png" class="step3" alt="Стартиране на реклама">

                    </i>

                    <span>3</span>

                    <h4>
                        Подготвяме и стартираме рекламата
                    </h4>

                    <p>
                        Ние създаваме кампанията, следим резултатите
                        и извършваме постоянна оптимизация.
                    </p>

                </div>

                <div class="steps shadow col-6 mt-4">

                    <i>
                        <img src="/assets/img/steps/step4.png" alt="Стартиране на реклама">
                    </i>

                    <span>4</span>

                    <h4>
                        Получавате потенциални клиенти
                    </h4>

                    <p>
                        Потенциалните клиенти, генерирани чрез рекламата, се появяват директно във вашия LASO профил.
                    </p>

                </div>

                <div class="steps shadow col-6 mt-4">

                    <i>
                        <img src="/assets/img/steps/step5.png" alt="Стартиране на реклама">
                    </i>

                    <span>5</span>

                    <h4>
                        Свързвате се с тях
                    </h4>

                    <p>
                        Вие поемате контакта с потенциалните клиенти — разказвате им за вашата услуга, отговаряте на
                        въпросите им и им показвате защо вашият бизнес е правилният избор за тях.
                    </p>

                </div>

            </div>

        </div>

    </section>
    {{-- SIMPLE PROCESS END --}}



    {{-- FOR WHO --}}
    <section class="section-mobil" style="background-image: url(/assets/img/footer.jpg);">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <div class="img-mobil">

                        <img src="/assets/img/welcome/welcome-phones.jpeg" alt="LASO за малкия бизнес">

                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="download-app">

                        <h2>
                            За кого е подходящ LASO?
                        </h2>

                        <p>
                            Създаден е предимно за бизнеси в сферата на услугите.

                        </p>

                        <ul class="list">

                            <li>
                                <img src="/assets/img/check.png" alt="check">
                                Здравни и медицински услуги
                            </li>

                            <li>
                                <img src="/assets/img/check.png" alt="check">
                                Строителни и ремонтни услуги
                            </li>

                            <li>
                                <img src="/assets/img/check.png" alt="check">
                                Домашни услуги
                            </li>

                            <li>
                                <img src="/assets/img/check.png" alt="check">
                                Дигитални услуги
                            </li>

                            <li>
                                <img src="/assets/img/check.png" alt="check">
                                Брокерски и имотни услуги
                            </li>


                            <li>
                                <img src="/assets/img/check.png" alt="check">
                                Специализирани услуги в различни сфери
                            </li>

                                <li>
                                <img src="/assets/img/check.png" alt="check">
                                И много други
                            </li>

                        </ul>

                        <div class="d-sm-flex">

                            <a href="{{ route('pricing') }}" class="btn customBtnPricing">
                                Разгледай плановете
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <img src="/assets/img/shaps.png" alt="LASO" class="dots-shaps">

    </section>
    {{-- FOR WHO END --}}

    <section class="gap no-top mt-5">

        <div class="container">
            <div class="text-center">
                <h3>Какво е LASO и какво НЕ е?</h3>
                <p class="mb-5 mt-3">
                    Реклама с една ясна цел.
                    LASO създава и управлява Meta реклами, насочени към генериране на запитвания от потенциални клиенти.

                </p>
            </div>
            <div class="row">
                <div class="video two position-relative">
                    <a data-fancybox="" href="https://player.vimeo.com/video/1254936743?h=19947604e4">
                        <i>
                            <svg width="11" height="17" viewBox="0 0 11 17" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 8.49951L0.5 0.27227L0.5 16.7268L11 8.49951Z" fill="#fff"></path>
                            </svg>
                        </i>
                    </a>
                    <img src="/assets/img/welcome/thumbnail-2.jpeg" alt="img">
                </div>
            </div>
        </div>
    </section>


    
    {{-- WHAT YOU GET --}}
    <section class="gap blog-section" style="background-image: url(/assets/img/background-1.png);">

        <div class="container">

            <div class="heading">

                <x-laso/>
                <h6>
                    ВСИЧКО НЕОБХОДИМО ЗА ВАШАТА РЕКЛАМА
                </h6>

                <h2>
                    Какво получавате с LASO?
                </h2>

            </div>


            <div class="row">

                <div class="col-lg-4">

                    <div class="solutions">

                        <i>
                            <img src="/assets/img/welcome/img1.png" alt="Meta кампания за потенциални клиенти">
                        </i>

                        <a href="{{ route('pricing') }}">
                            Meta кампания за потенциални клиенти

                        </a>

                        <p>
                            Професионално създадена Meta реклама,
                            фокусирана върху генериране на запитвания.
                        </p>

                    </div>


                    <div class="solutions two mb-0">

                        <i>
                            <img src="/assets/img/welcome/img2.png" class="img2" alt="Създаване на рекламни материали според плана">
                        </i>

                        <a href="{{ route('pricing') }}">
                            Създаване на рекламни материали според плана
                        </a>

                        <p>
                            Получавате рекламни материали според избрания план - видео, банери и други формати.
                        </p>

                    </div>

                </div>


                <div class="col-lg-4">

                    <div class="solutions-img">
                        <img src="/assets/img/welcome/welcom-solutions.jpeg" alt="LASO клиентски профил">
                    </div>


                    <div class="solutions">

                        <i>
                           <img src="/assets/img/welcome/img3.png" alt="Клиентски профил">
                        </i>

                        <a href="{{ route('pricing') }}">
                            Клиентски профил
                        </a>

                        <p>
                            Получавате собствен LASO профил, в който виждате и управлявате получените потенциални клиенти.
                        </p>

                    </div>

                </div>


                <div class="col-lg-4">

                    <div class="solutions three">

                        <i>
                            <img src="/assets/img/welcome/img4.png" alt="Имейл съпорт спрямо плана">
                        </i>

                        <a href="{{ route('pricing') }}">
                            Имейл съпорт спрямо плана
                        </a>

                        <p>
                            Получавате имейл поддръжка с брой заявки според избрания абонаментен план.
                        </p>

                    </div>


                    <div class="solutions for mb-0">

                        <i>
                            <img src="/assets/img/welcome/img5.png" alt="Месечен или годишен абонамент">
                        </i>

                        <a href="{{ route('pricing') }}">
                            Месечен или годишен абонамент
                        </a>

                        <p>
                            Избирате между месечно и годишно плащане според предпочитанията си.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>
    {{-- WHAT YOU GET END --}}

    <section>
    <div class="container">
        <div class="own-solutions">
            <div class="own-solutions-text">
                <h2>Повече потенциални клиенти за вашия бизнес</h2>
                <p>Всичко необходимо, за да достигате до нови потенциални клиенти чрез Meta реклама. </p>
                <a href="{{ route('pricing') }}" class="btn">Започнете с LASO</a>
            </div>
            <img src="/assets/img/welcome/business-p.png" alt="business">
        </div>
    </div>
</section>


    {{-- FAQ --}}
    <section class="gap">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <div class="heading two">

                        <h6>
                            ЧЕСТО ЗАДАВАНИ ВЪПРОСИ
                        </h6>

                        <h2>
                            Всичко, което трябва да знаете за LASO
                        </h2>

                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="d-flex align-items-center phone">

                        <span>
                            Имате въпрос?
                        </span>

                        <a href="{{ route('contact') }}" class="btn">
                            Свържете се с нас
                        </a>

                    </div>

                </div>

            </div>


            <div class="row align-items-center">

                <div class="col-lg-6">

                    <div class="accordio-img-style">

                        <img src="/assets/img/welcome/desk-2.jpeg" alt="LASO реклама" class="accordio-img-1">

                        <img src="/assets/img/welcome/desk-1.jpeg" alt="LASO Meta Ads" class="accordio-img-2">

                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="accordion two">

                        {{-- FACEBOOK PAGE --}}
                        <div class="accordion-item active">

                            <a href="javascript:void(0)" class="heading">

                                <div class="icon"></div>

                                <div class="title">
                                    Имам ли нужда от Facebook страница?
                                </div>

                            </a>


                            <div class="content" style="display: block;">

                                <p>
                                    Да. Необходима е Facebook страница.
                                </p>

                            </div>

                        </div>


                        {{-- META BUSINESS MANAGER --}}
                        <div class="accordion-item">

                            <a href="javascript:void(0)" class="heading">

                                <div class="icon"></div>

                                <div class="title">
                                    Включен ли е рекламният бюджет в цената на абонамента?

                                </div>

                            </a>


                            <div class="content">

                                <p>
                                    Да! Рекламният бюджет във Facebook и Instagram е включен в цената на всеки абонаментен план на LASO.

Не е необходимо да заплащате отделно за рекламни материали, управление на рекламата или рекламен бюджет.

                                </p>

                                <p>
                                    LASO се грижи за всичко това в рамките на избрания от вас абонамент.

Една фиксирана цена, без допълнителни разходи за включената в плана реклама.
                                </p>

                            </div>

                        </div>


                        {{-- AFTER PAYMENT --}}
                        <div class="accordion-item">

                            <a href="javascript:void(0)" class="heading">

                                <div class="icon"></div>

                                <div class="title">
                                    Какво се случва след плащането?
                                </div>

                            </a>


                            <div class="content">

                                <p>
                                    Получаваш известие на имейла си за закупения абонамент и достъп до своя LASO профил.
                                </p>

                                <p>
                                    Наш представител ще се свърже с теб, за да получи необходимите достъпи до Facebook
                                    страницата и да ти помогне да създадеш Meta Business Manager, ако нямаш такъв.
                                </p>

                                <p>
                                    Това обикновено се извършва чрез кратка онлайн среща.
                                </p>

                                <p>
                                    След това получаваш достъп до своя LASO профил, където предоставяш необходимата
                                    информация за твоя бизнес и рекламните материали.
                                </p>

                                <p>
                                    Оттам нататък LASO подготвя рекламата.
                                </p>

                            </div>

                        </div>


                        {{-- AD START --}}
                        <div class="accordion-item">

                            <a href="javascript:void(0)" class="heading">

                                <div class="icon"></div>

                                <div class="title">
                                    Кога стартира рекламата?
                                </div>

                            </a>


                            <div class="content">

                                <p>
                                    До <strong>7 работни дни</strong>, след като всички необходими материали и достъпи
                                    са налични.
                                </p>

                            </div>

                        </div>


                        {{-- CANCEL SUBSCRIPTION --}}
                        <div class="accordion-item">

                            <a href="javascript:void(0)" class="heading">

                                <div class="icon"></div>

                                <div class="title">
                                    Мога ли да прекратя абонамента?
                                </div>

                            </a>


                            <div class="content">

                                <p>
                                    Да.
                                </p>

                                <p>
                                    <strong>
                                        Няма дългосрочен договор. Можеш да прекратиш абонамента си по всяко време.
                                    </strong>
                                </p>

                            </div>

                        </div>


                        {{-- GUARANTEED CLIENTS --}}
                        <div class="accordion-item">

                            <a href="javascript:void(0)" class="heading">

                                <div class="icon"></div>

                                <div class="title">
                                    Гарантирате ли определен брой клиенти или продажби?
                                </div>

                            </a>


                            <div class="content">

                                <p>
                                    Не.
                                </p>

                                <p>
                                    LASO е създаден да генерира <strong>запитвания от потенциални клиенти</strong>, но
                                    броят запитвания, продажбите и приходите зависят от множество фактори.
                                </p>

                                <p>
                                    Нашата работа е да създаваме, управляваме и оптимизираме рекламата възможно
                                    най-добре.
                                </p>

                                <p>
                                    Зад модела на LASO стои стратегия, която работи успешно за множество бизнеси в
                                    сферата на услугите, когато бизнесът има реално търсене и пазар.
                                </p>

                            </div>

                        </div>


                        {{-- LASO PRICE --}}
                        <div class="accordion-item">

                            <a href="javascript:void(0)" class="heading">

                                <div class="icon"></div>

                                <div class="title">
                                    Колко струва LASO?
                                </div>

                            </a>


                            <div class="content">

                                <p>
                                    LASO работи на месечен или годишен абонамент.
                                </p>

                                <p>
                                    <a href="{{ route('pricing') }}">
                                        Виж актуалните планове.
                                    </a>
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>
    {{-- FAQ END --}}




    {{-- PRICING --}}
    {{-- <section class="gap blog-section" id="pricing" style="background-image: url(/assets/img/background-1.png);">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-7">

                    <div class="heading two">

                        <h6>
                            АБОНАМЕНТНИ ПЛАНОВЕ
                        </h6>

                        <h2>
                            Реклама на цена, която не боли месечния ви бюджет
                        </h2>

                        <p>
                            Представете си абонамент за реклама,
                            който не струва много повече от месечния ви
                            абонамент за телефон или телевизия.

                            Избирате план. Плащате месечно, без изненади.
                            Ние се грижим за рекламата — и за запитванията,
                            които тя носи.
                        </p>

                    </div>

                </div>


                <div class="col-lg-5">

                    <div class="nav nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">

                        <button class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-home" type="button" role="tab"
                            aria-controls="v-pills-home" aria-selected="true">
                            Месечно
                        </button>

                    </div>

                </div>

            </div>


            <div class="tab-content" id="v-pills-tabContent">

                <div class="tab-pane fade active show" id="v-pills-home" role="tabpanel"
                    aria-labelledby="v-pills-home-tab">

                    <div class="row">

                        <div class="col-lg-6">

                            <div class="pricing">

                                <div class="professional">

                                    <h3>
                                        Професионален
                                    </h3>

                                    <p>
                                        Практичен абонаментен план за малки бизнеси,
                                        които искат професионално управление
                                        на своите lead generation реклами.
                                    </p>

                                </div>


                                <div class="professional-text"
                                    style="background-image: url(/assets/img/background-p.png);">

                                    <ul class="list">

                                        <li>
                                            <img src="/assets/img/check.png" alt="check">
                                            Lead generation Meta кампания
                                        </li>

                                        <li>
                                            <img src="/assets/img/check.png" alt="check">
                                            Професионално създаване на рекламата
                                        </li>

                                        <li>
                                            <img src="/assets/img/check.png" alt="check">
                                            Постоянна оптимизация
                                        </li>

                                        <li>
                                            <img src="/assets/img/check.png" alt="check">
                                            Личен клиентски профил
                                        </li>

                                        <li>
                                            <img src="/assets/img/check.png" alt="check">
                                            Проследяване на статуса
                                        </li>

                                    </ul>


                                    <h4>
                                        $64
                                        <span>/ месец</span>
                                    </h4>


                                    <a href="#" class="btn">
                                        Избери план
                                    </a>

                                </div>

                            </div>

                        </div>


                        <div class="col-lg-6">

                            <div class="pricing">

                                <div class="professional">

                                    <h3>
                                        Бизнес
                                    </h3>

                                    <p>
                                        За бизнеси, които искат повече подкрепа,
                                        развитие и постоянна работа по рекламните кампании.
                                    </p>

                                </div>


                                <div class="professional-text"
                                    style="background-image: url(/assets/img/background-p.png);">

                                    <ul class="list">

                                        <li>
                                            <img src="/assets/img/check.png" alt="check">
                                            Lead generation Meta кампания
                                        </li>

                                        <li>
                                            <img src="/assets/img/check.png" alt="check">
                                            Професионално създаване на рекламата
                                        </li>

                                        <li>
                                            <img src="/assets/img/check.png" alt="check">
                                            Постоянна оптимизация
                                        </li>

                                        <li>
                                            <img src="/assets/img/check.png" alt="check">
                                            Личен клиентски профил
                                        </li>

                                        <li>
                                            <img src="/assets/img/check.png" alt="check">
                                            Разширена поддръжка
                                        </li>

                                    </ul>


                                    <h4>
                                        $112
                                        <span>/ месец</span>
                                    </h4>


                                    <a href="#" class="btn">
                                        Избери план
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section> --}}
    {{-- PRICING END --}}



    {{-- WHAT LASO IS / IS NOT --}}
    {{-- <section class="gap blog-section">

        <div class="container">

            <div class="heading">

                <img src="/assets/img/heading-img.png" alt="LASO">

                <h6>
                    ЯСНА И ПРОСТА УСЛУГА
                </h6>

                <h2>
                    Какво е LASO и какво не е?
                </h2>

            </div>


            <div class="row">

                <div class="col-lg-4 col-md-6">

                    <div class="blog-style img-hover">

                        <figure>

                            <img src="https://placehold.co/401x323" alt="Какво е LASO">

                        </figure>


                        <div class="blog-style-text">

                            <h6>
                                <span>LASO</span>
                                — Какво представлява услугата?
                            </h6>

                            <a href="#">
                                Реален специалист управлява рекламата вместо вас
                            </a>

                            <p>
                                LASO е абонаментна услуга за управление на
                                <strong>lead generation реклами</strong> в Meta —
                                реклами, създадени с една единствена цел:
                                да генерират реални запитвания от потенциални клиенти
                                за вашия бизнес.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="col-lg-4 col-md-6">

                    <div class="blog-style img-hover">

                        <div class="blog-style-text">

                            <h6>
                                <span>LASO</span>
                                — Не е курс или софтуер
                            </h6>

                            <a href="#">
                                Ние управляваме рекламата вместо вас
                            </a>

                            <p>
                                Ние не продаваме курс.
                                Не продаваме софтуер, който сами трябва да използвате.

                                Ние управляваме рекламата вместо вас —
                                срещу една предвидима месечна цена,
                                също като всеки друг абонамент,
                                който вече плащате.
                            </p>

                        </div>


                        <figure>

                            <img src="https://placehold.co/401x323" alt="LASO Meta реклама">

                        </figure>

                    </div>

                </div>


                <div class="col-lg-4 col-md-6">

                    <div class="blog-style img-hover mb-0">

                        <figure>

                            <img src="https://placehold.co/401x323" alt="Какво не е LASO">

                        </figure>


                        <div class="blog-style-text">

                            <h6>
                                <span>LASO</span>
                                — Какво НЕ е?
                            </h6>

                            <a href="#">
                                Без празни обещания и без изкуствени показатели
                            </a>

                            <p>
                                LASO НЕ е курс по дигитален маркетинг,
                                еднократна реклама, продажба на последователи,
                                продажба на харесвания, гаранция за определен
                                брой продажби или автоматична система без човешка намеса.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="button-center">

                    <a href="#pricing" class="btn">
                        Започни с LASO
                    </a>

                </div>

            </div>

        </div>

    </section> --}}
    {{-- WHAT LASO IS / IS NOT END --}}



    {{-- TESTIMONIALS / TRUST --}}
    {{-- <div class="gap no-top">

        <div class="container">

            <div class="trusted-by">

                <h5>
                    LASO е създаден за
                    <span>
                        малкия бизнес в сферата на услугите
                    </span>
                </h5>


                <div class="logodata owl-carousel owl-theme">

                    <div class="partner item">

                        <img alt="Салони за красота" src="https://placehold.co/172x80?text=Салони">

                    </div>


                    <div class="partner item">

                        <img alt="Медицински кабинети" src="https://placehold.co/172x80?text=Кабинети">

                    </div>


                    <div class="partner item">

                        <img alt="Автосервизи" src="https://placehold.co/172x80?text=Автосервизи">

                    </div>


                    <div class="partner item">

                        <img alt="Фитнеси" src="https://placehold.co/172x80?text=Фитнеси">

                    </div>


                    <div class="partner item">

                        <img alt="Домашни услуги" src="https://placehold.co/172x80?text=Услуги">

                    </div>

                </div>

            </div>

        </div>

    </div> --}}
    {{-- TESTIMONIALS / TRUST END --}}

    <script>
        // document.addEventListener('DOMContentLoaded', function() {
        //     new Splide('#laso-process-slider', {
        //         type: 'loop',
        //         perPage: 4,
        //         perMove: 1,
        //         gap: '20px',
        //         pagination: true,
        //         arrows: true,
        //         autoplay: true,
        //         interval: 4000,
        //         pauseOnHover: true,
        //         pauseOnFocus: true,
        //         breakpoints: {
        //             1199: {
        //                 perPage: 3,
        //             },
        //             991: {
        //                 perPage: 2,
        //             },
        //             575: {
        //                 perPage: 1,
        //             },
        //         },
        //     }).mount();
        // });
    </script>

</x-frontend>

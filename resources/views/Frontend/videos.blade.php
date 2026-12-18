<x-frontend>

    @section('SEO')
        <!-- Primary SEO -->
        <title>Видео уроци за Facebook и бизнеса | LASO</title>

        <meta name="description"
            content="Разгледай безплатните видео уроци на LASO. Научи как да създадеш Facebook страница, да се свързваш с потенциални клиенти и да развиваш бизнеса си.">

        <meta name="keywords"
            content="LASO, видео уроци, Facebook страница, как да създам Facebook страница, Meta реклама, Facebook реклама, потенциални клиенти, lead generation, видео инструкции, дигитален маркетинг, малък бизнес">

        <meta name="robots" content="index, follow, max-image-preview:large">

        <link rel="canonical" href="{{ url()->current() }}">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:locale" content="bg_BG">
        <meta property="og:site_name" content="LASO">

        <meta property="og:title"
            content="Видео уроци за Facebook и бизнеса | LASO">

        <meta property="og:description"
            content="Всичко необходимо на едно място! Кратки и практични видео инструкции за създаване на Facebook страница, комуникация с потенциални клиенти и развитие на малкия бизнес.">

        <meta property="og:url" content="{{ url()->current() }}">

        <meta property="og:image" content="{{ asset('assets/images/seo.jpg') }}">
        <meta property="og:image:secure_url" content="{{ asset('assets/images/seo.jpg') }}">
        <meta property="og:image:type" content="image/jpeg">

        <meta property="og:image:alt"
            content="LASO – Видео уроци и практически инструкции за бизнеса">

        <!-- Twitter / X -->
        <meta name="twitter:card" content="summary_large_image">

        <meta name="twitter:title"
            content="Видео уроци за Facebook и бизнеса | LASO">

        <meta name="twitter:description"
            content="Научи как да създадеш Facebook страница и как да комуникираш с потенциални клиенти. Практични видео уроци от LASO.">

        <meta name="twitter:image" content="{{ asset('assets/images/seo.jpg') }}">
    @endsection


    <!-- Banner -->
    <section class="bannr"
        style="background-image: url(/assets/img/background-1.png);">

        <div class="container">

            <div class="row align-items-end heading two">

                <div class="col-lg-6">

                    <div class="bannr-text">

                        <h2 class="text-theme">ВИДЕО УРОЦИ</h2>

                        <p class="text-black">
                            Всичко необходимо, на едно място.
                            Кратки видео инструкции, които ти показват
                            точно какво да направиш.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- Video 1 -->
    <section class="gap no-top mt-5">

        <div class="container">

            <div class="text-center">

                <h3>Как да създадете Facebook страница</h3>

                <p class="mb-5 mt-3">
                    Научи как да създадеш и подготвиш Facebook
                    страница за своя бизнес стъпка по стъпка.
                </p>

            </div>

            <div class="row">

                <div class="video two position-relative">

                    <a data-fancybox=""
                        href="https://player.vimeo.com/video/1254936960?h=acc2e13763"
                        aria-label="Гледай видео урока">

                        <i>
                            <svg width="11" height="17"
                                viewBox="0 0 11 17" fill="none"
                                xmlns="http://www.w3.org/2000/svg">

                                <path
                                    d="M11 8.49951L0.5 0.27227L0.5 16.7268L11 8.49951Z"
                                    fill="#fff">
                                </path>

                            </svg>
                        </i>

                    </a>

                    <img src="/assets/img/videos/how-to-create.jpeg"
                        alt="Как да създадете Facebook страница">

                </div>

            </div>

        </div>

    </section>


    <!-- Video 2 -->
    <section class="gap no-top mt-5">

        <div class="container">

            <div class="text-center">

                <h3>Как да общувате с потенциалните си клиенти</h3>

                <p class="mb-5 mt-3">
                    Научи как да направиш първия контакт с
                    потенциален клиент и как да започнеш
                    разговор по правилния начин.
                </p>

            </div>

            <div class="row">

                <div class="video two position-relative">

                    <a data-fancybox=""
                        href="https://player.vimeo.com/video/1254937171?h=4ba0213a42"
                        aria-label="Гледай видео урока">

                        <i>
                            <svg width="11" height="17"
                                viewBox="0 0 11 17" fill="none"
                                xmlns="http://www.w3.org/2000/svg">

                                <path
                                    d="M11 8.49951L0.5 0.27227L0.5 16.7268L11 8.49951Z"
                                    fill="#fff">
                                </path>

                            </svg>
                        </i>

                    </a>

                    <img src="/assets/img/videos/how-to-commute.jpeg"
                        alt="Как да общувате с потенциалните си клиенти">

                </div>

            </div>

        </div>

    </section>

</x-frontend>

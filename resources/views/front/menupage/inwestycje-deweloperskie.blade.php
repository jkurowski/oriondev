@extends('layouts.page', ['body_class' => 'position-relative', 'body_id' => 'page-inwestycje-deweloperskie'])

@section('meta_title', 'Inwestycje deweloperskie w Łodzi')
@section('seo_title', 'Inwestycje deweloperskie w Łodzi - ORION DEVELOPMENT')
@section('seo_description', 'Poznaj aktualne i zrealizowane inwestycje deweloperskie ORION DEVELOPMENT w Łodzi. Sprawdź dostępne mieszkania!')
@section('seo_robots', 'index, follow')

@section('content')
    <div class="container-fluid mieszkania-submenu">
        <div class="row">
            <div class="col-12 text-center">
                <h1>Inwestycje deweloperskie ORION DEVELOPMENT</h1>
            </div>
        </div>
    </div>

    <main id="page">
        <div class="container">
            <article class="orion-editorial-page">
                <div class="row g-4 g-lg-5 orion-editorial-page__intro">
                    <div class="col-12 col-lg-7 d-flex align-items-center">
                        <p>Od 1997 roku zrealizowaliśmy 10 projektów wielorodzinnych, oddając nabywcom 765 lokali. Nasze <strong>inwestycje deweloperskie w Łodzi</strong> powstają z myślą o wieloletniej trwałości konstrukcji i spójnym wpisaniu budynków w otoczenie. Zróżnicowane metraże – od ok. 41 do ponad 80 m² – odpowiadają singlom oraz większym rodzinom. Każdą działkę badamy wcześniej pod kątem nasłonecznienia, dojazdu, a także dostępu do szkół i usług. Sprawdź naszą ofertę!</p>
                    </div>
                    <div class="col-12 col-lg-5 d-flex justify-content-center justify-content-lg-end align-items-center mt-4 mt-lg-0">
                        <img src="{{ asset('images/duo-park-thumb.jpg') }}" alt="Wizualizacja budynków inwestycji Duo Park" class="orion-editorial-page__image">
                    </div>
                </div>

                <div class="orion-editorial-page__content">
                    <h2>Aktualne inwestycje budowlane w Łodzi</h2>
                    <p>Obecnie nasza aktywność koncentruje się w południowej części miasta, gdzie rozwijamy dwa projekty o odmiennym charakterze zabudowy. Główną ofertę w otwartej sprzedaży stanowi dziś osiedle nad rzeką Jasień.</p>
                    <ol>
                        <li><strong><a href="https://oriondevelopment.pl/i/duo-park">Duo Park</a></strong> (ul. Jasień 20/28) – to <strong>nowe osiedle</strong>, obejmujące dwa czterokondygnacyjne obiekty. W budynku AB trwa sprzedaż lokali z odbiorem w marcu 2028 roku. Pomiędzy nieruchomościami zaplanowano dziedziniec, a windy zjeżdżają bezpośrednio do podziemnej hali garażowej.</li>
                        <li><a href="https://oriondevelopment.pl/i/krolewska-26"><strong>Królewska 26</strong></a> (ul. Królewska 26) – projekt zaplanowano jako <strong>kameralne osiedle</strong> z jednym budynkiem mieszczącym 30 apartamentów tuż obok Stawów Jana. Ze względu na niewielką pulę lokali oraz aktualny etap realizacji w sprawie ewentualnych wolnych mieszkań prosimy o bezpośredni kontakt z doradcą. Starannie dobrane materiały elewacyjne i wykończenie części wspólnych nadają obiektowi elegancki charakter.</li>
                    </ol>

                    <h2>Zrealizowane projekty na mapie miasta</h2>
                    <p>Dorobek firmy ORION DEVELOPMENT można obejrzeć na żywo w różnych dzielnicach <strong>Łodzi.</strong></p>
                    <ol>
                        <li><strong>INSPIRO</strong> (ul. Urzędnicza 16) – <strong>inwestycja mieszkaniowa</strong> ukończona w czerwcu 2024 roku. To siedmiokondygnacyjny budynek z 30 lokalami o powierzchni 49–60 m². Średniowysoka zabudowa z garażem podziemnym przyciągnęła nabywców bliskością ul. Limanowskiego i Zgierskiej. Wszystkie mieszkania zostały sprzedane, a obiekt na stałe wpisał się w krajobraz dzielnicy.</li>
                        <li><strong>Ogrody Królewska</strong> (ul. Norwida 19) – oddane w październiku 2021 roku <strong>mieszkania na</strong> tym <strong>osiedlu</strong> powstały z myślą o osobach szukających spokojnych, bocznych ulic. Uporządkowana zieleń i przemyślana bryła utworzyły tu cichą enklawę poza głównym ruchem tranzytowym. Zastosowane rozwiązania architektoniczne dobrze znoszą próbę czasu.</li>
                        <li><strong>Sadowa 17</strong>, <strong>Murarska 15</strong> i wcześniejsze realizacje – W latach 2017–2019 na Bałutach oddaliśmy dwa miejskie budynki wielorodzinne. Wcześniejsze doświadczenie zbieraliśmy przy ul. Pocztowej 13 (09.2011 r.) i ul. Kochanowskiego 4 (10.2010 r.).</li>
                    </ol>

                    <figure class="orion-editorial-page__banner">
                        <img src="{{ asset('images/wizualizacja-inwestycji-big.jpg') }}" alt="Wizualizacja budynków mieszkalnych ORION DEVELOPMENT" class="orion-editorial-page__image">
                    </figure>

                    <h2>Co wyróżnia nasze inwestycje deweloperskie?</h2>
                    <p>Współpracujemy z doświadczonymi ekipami budowlanymi, utrzymując stały standard techniczny na kolejnych realizacjach. Nabywcy mogą liczyć na przejrzyste umowy deweloperskie, pomoc przy finansowaniu oraz opcję kompleksowego wykończenia wnętrz. <strong>Łódź</strong> stale się rozwija, dlatego aktywnie poszukujemy kolejnych gruntów pod nową zabudowę mieszkaniową. W projektach <strong>nowych osiedli</strong> stawiamy na energooszczędne technologie ograniczające straty ciepła i ponadczasową estetykę.</p>
                    <p>Chcesz porównać standard prac albo zobaczyć mieszkanie pokazowe w gotowym etapie Duo Park? Sprawdź poszczególne inwestycje na naszej stronie lub odwiedź biuro przy al. Tadeusza Kościuszki 32 lok. 2 w <strong>Łodzi</strong>. Przygotujemy komplet rzutów i aktualny cennik.</p>
                </div>
            </article>

            <div class="orion-cta">
                <div class="orion-cta-text">
                    <h3>Sprawdź aktualną ofertę Duo Park.</h3>
                </div>
                <a class="orion-cta-btn" href="https://oriondevelopment.pl/i/duo-park">Poznaj Duo Park</a>
            </div>
        </div>
    </main>
@endsection

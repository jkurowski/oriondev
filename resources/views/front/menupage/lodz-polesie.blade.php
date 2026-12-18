@extends('layouts.page', ['body_class' => 'position-relative', 'body_id' => 'page-lodz-polesie'])

@section('meta_title', 'Polesie')
@section('seo_title', 'Mieszkania deweloperskie - Polesie, Łódź - ORION DEVELOPMENT')
@section('seo_description', 'Odkryj zalety dzielnicy Polesie w Łodzi: Park na Zdrowiu, Orientarium, świetna komunikacja i osiedle Ogrody Królewska. Sprawdź ofertę!')
@section('seo_robots', 'index, follow')

@section('content')
    <div class="container-fluid mieszkania-submenu">
        <div class="row">
            <div class="col-12 text-center">
                <h1>Polesie – zielona dzielnica do zamieszkania</h1>
            </div>
        </div>
    </div>

    <main id="page">
        <div class="container">
            <article class="orion-editorial-page">
                <div class="row g-4 g-lg-5 orion-editorial-page__intro">
                    <div class="col-12 col-lg-7 d-flex align-items-center">
                        <p>Zachodnia część miasta przyciąga osoby szukające równowagi między miejską wygodą a bliskością natury. Rozległe parki sąsiadują tu z rozwiniętą siecią usług, szkół oraz tras komunikacyjnych. Nic dziwnego, że <strong>mieszkania deweloperskie na Polesiu w Łodzi</strong> cieszą się dużym zainteresowaniem rodzin oraz młodych profesjonalistów. Dzielnica obejmuje zróżnicowaną zabudowę – od Starego Polesia po spokojne osiedla na Karolewie, <a href="https://oriondevelopment.pl/lodz-retkinia">Retkini</a> czy Złotnie. Każdy znajdzie tu tempo życia na miarę swoich potrzeb, bez rezygnacji z szybkiego dojazdu do centrum.</p>
                    </div>
                    <div class="col-12 col-lg-5 d-flex justify-content-center justify-content-lg-end align-items-center mt-4 mt-lg-0">
                        <img src="{{ asset('images/wizualizacja-inwestycji-big.jpg') }}" alt="Wizualizacja nowoczesnego budynku mieszkalnego" class="orion-editorial-page__image">
                    </div>
                </div>

                <div class="orion-editorial-page__content">
                    <h2>Co sprawia, że Polesie przyciąga mieszkańców?</h2>
                    <p>Największym atutem tej części miasta pozostaje skala terenów zielonych i zaplecze rekreacyjne na wyciągnięcie ręki. Sercem okolicy jest rozległy Park im. Józefa Piłsudskiego na Zdrowiu, gdzie mieszkańcy biegają, jeżdżą na rowerze lub odpoczywają nad stawami. Właśnie sąsiedztwo przyrody sprawia, że lokalny <strong>rynek pierwotny</strong> stawia tu na kameralne, przyjazne projekty.</p>
                    <p>Warto wyróżnić najważniejsze punkty budujące charakter <strong>Polesia:</strong></p>
                    <ul>
                        <li><strong>Zieleń i wypoczynek</strong> – Park na Zdrowiu, Park Poniatowskiego, Ogród Botaniczny oraz Las Lublinek.</li>
                        <li><strong>Sport i rozrywka</strong> – hala Atlas Arena, Aquapark Fala, baseny osiedlowe i sieć tras rowerowych.</li>
                        <li><strong>Węzły komunikacyjne</strong> – Dworzec Łódź Kaliska oraz szybki dojazd do Portu Lotniczego im. Władysława Reymonta.</li>
                        <li><strong>Edukacja i zakupy</strong> – szkoły, przedszkola, bliskość Politechniki Łódzkiej, sklepy i lokalne usługi.</li>
                    </ul>

                    <h2>Sprawny dojazd i codzienna wygoda</h2>
                    <p>Przemieszczanie się ułatwiają główne arterie: aleja Włókniarzy, aleja Bandurskiego oraz ulice Krzemieniecka i Retkińska. Tramwajem lub autobusem w kilkanaście minut dotrzesz stąd w ścisłe Śródmieście, dzięki czemu <strong>Łódź</strong> stoi otworem nawet bez samochodu. Bliskość centrum oznacza także krótki dojazd do Manufaktury i ulicy Piotrkowskiej. Na miejscu działają przychodnie, biblioteki, restauracje oraz kawiarnie tworzące sąsiedzki klimat. Dlatego osoby przeglądające <strong>mieszkania deweloperskie</strong> na <strong>Polesiu</strong> zwracają uwagę na kompletne zaplecze wokół własnego bloku. Codzienne sprawy załatwisz tu sprawnie w obrębie jednej okolicy.</p>

                    <figure class="orion-editorial-page__banner">
                        <img src="{{ asset('images/duo-park-hero.jpg') }}" alt="Wizualizacja nowoczesnego osiedla mieszkaniowego" class="orion-editorial-page__image">
                    </figure>

                    <h2>Ogrody Królewska – inwestycja ORION DEVELOPMENT</h2>
                    <p>Przykładem przemyślanego budownictwa w tej części miasta jest inwestycja <strong><a href="https://oriondevelopment.pl/inwestycje-zrealizowane">Ogrody Królewska</a> przy ul. Norwida 19 na Karolewie</strong>. Gdy kończyliśmy ten projekt w październiku 2021 roku, zależało nam, aby <strong>nowe mieszkania</strong> powstały przy spokojnej, bocznej ulicy blisko głównych przystanków. Kilka minut dzieli ten adres od Dworca Łódź Kaliska, Parku na Zdrowiu, Aquaparku Fala i Politechniki Łódzkiej. Osiedle pokazuje standard, jakiego możesz oczekiwać, wybierając nasze <strong>mieszkanie na sprzedaż</strong> w aktualnych realizacjach. Zadowolenie mieszkańców widoczne po latach potwierdza solidne wykonanie budynku. Tę samą staranność przenosimy na nasze kolejne realizacje. Chciałbyś dowiedzieć się więcej? Zadzwoń, napisz lub odwiedź nas w siedzibie firmy!</p>
                </div>
            </article>

            <div class="orion-cta">
                <div class="orion-cta-text">
                    <h3>Poznaj zrealizowane inwestycje ORION DEVELOPMENT.</h3>
                </div>
                <a class="orion-cta-btn" href="https://oriondevelopment.pl/inwestycje-zrealizowane">Zobacz inwestycje</a>
            </div>
        </div>
    </main>
@endsection

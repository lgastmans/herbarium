@extends('public.layouts.app')

@section('title', 'About')
@section('page-class', 'page-about')

@section('content')
    <div class="editorial">
        <header class="about-hero">
            <div class="container">
                <h1>About the herbarium</h1>
                <p>Documenting plant diversity. Preserving botanical knowledge.</p>
            </div>
        </header>

        <section class="container about-section" aria-labelledby="history-title">
            <h2 class="section-title" id="history-title">History of the Herbarium AURO</h2>
            <div class="media-split">
                <div class="media-split__copy">
                    <p>Founded by Walter Gastmans at Shakti, Auroville, in 1983, the Herbarium documents the plants of Auroville, its bioregion and the Andaman Islands. It holds 12,274 plant accessions representing nearly 3,000 species.</p>
                    <p>In 2019, thanks to Neil Meikleham, the collection came under the care of Auroville Botanical Gardens. Today, it supports research, education and conservation while preserving the work of earlier botanists.</p>
                </div>
                <img class="media-split__photo" src="{{ asset('editorial/history.jpg') }}" width="159" height="199" alt="Two people with field packs on a rocky outcrop during an early collecting trip">
            </div>
        </section>

        <div class="container">
            <dl class="about-figures">
                <div><dt>Collection established</dt><dd>1983</dd></div>
                <div><dt>Plant accessions</dt><dd>12,274</dd></div>
                <div><dt>Species represented</dt><dd>Nearly 3,000</dd></div>
            </dl>
        </div>

        <section class="container about-section" aria-labelledby="virtual-title">
            <h2 class="section-title" id="virtual-title">The Virtual Herbarium</h2>
            <div class="media-split media-split--photo-first">
                <div class="media-split__copy">
                    <p>Open to everyone, the Virtual Herbarium combines detailed plant descriptions with specimen and habitat photographs. Its records cover identification, ecology, seasonal cycles, traditional uses and conservation.</p>
                    <p>Created at Pitchandikulam and expanded at the Gardens under Marie Demont, it now covers over 300 species, with major contributions from Ancolie Dove, A. Sivasankaran, R. Sivaganesan and Mukta den Hollander.</p>
                    <a class="text-link" href="https://www.aurovilleherbarium.org/index.php">Explore the Virtual Herbarium</a>
                </div>
                <img class="media-split__photo" src="{{ asset('editorial/virtual-herbarium.jpg') }}" width="159" height="199" alt="Two people photographing a small plant in the grass" loading="lazy">
            </div>
        </section>

        <section class="about-band" aria-labelledby="gardens-title">
            <div class="container about-section">
                <h2 class="section-title" id="gardens-title">Auroville Botanical Gardens</h2>
                <div class="media-split">
                    <div class="media-split__copy">
                        <p>Founded in 2000 by Paul Blanchflower, Walter Gastmans and Auronevi, the 50-acre Gardens grew from former cashew farmland into a centre for conservation, research and education.</p>
                        <p>Its arboretum, forest conservation area, specialised gardens and native plant nursery support South India’s indigenous flora. The Herbarium strengthens this work by documenting plants and sharing botanical knowledge.</p>
                        <a class="text-link" href="https://auroville-botanical-gardens.org/">Visit the Botanical Gardens</a>
                    </div>
                    <img class="media-split__photo" src="{{ asset('editorial/botanical-gardens.jpg') }}" width="159" height="199" alt="A sandy path leading to a tiled-roof building at the Botanical Gardens" loading="lazy">
                </div>
            </div>
        </section>

        <section class="container about-section" aria-labelledby="tdef-title">
            <h2 class="section-title" id="tdef-title">The Tropical Dry Evergreen Forest</h2>
            <div class="media-split media-split--photo-first">
                <div class="media-split__copy">
                    <p>Native to India’s Coromandel Coast, the Tropical Dry Evergreen Forest is an increasingly threatened ecosystem. Once widespread, it survives mainly in scattered fragments and sacred groves.</p>
                    <p>The Gardens help protect this biodiversity through surveys, seed collection, research and restoration. The Herbarium records its plant species, preserving knowledge for the future.</p>
                    <a class="text-link" href="https://www.auroville-tdef.info">Discover the TDEF</a>
                </div>
                <img class="media-split__photo" src="{{ asset('editorial/tdef.jpg') }}" width="159" height="199" alt="A tree in a sacred grove, surrounded by red and white striped shrines" loading="lazy">
            </div>
        </section>

        <section class="container about-section" aria-labelledby="team-title">
            <h2 class="section-title" id="team-title">Meet the Team</h2>
            <div class="media-split">
                <div class="media-split__copy">
                    <p>Botanists, gardeners, researchers, photographers, volunteers and digital specialists work together to collect, identify, preserve and document plants, making the collection accessible to a wider community.</p>
                    <p>Marie Demont leads the ongoing digitisation project, supported by dedicated volunteers, including Jessamijn Miedema and Charlotte Desmesures. Together, they help preserve India’s botanical heritage.</p>
                </div>
                <img class="media-split__photo" src="{{ asset('editorial/virtual-herbarium.jpg') }}" width="159" height="199" alt="Two members of the team photographing a small plant in the field" loading="lazy">
            </div>
        </section>

        <div class="container">
            <section class="about-involved" aria-labelledby="involved-title">
                <h2 id="involved-title">Get involved</h2>
                <p>To volunteer, plan a visit or get in touch, please <a class="text-link" href="{{ route('public.contact') }}">contact us</a>.</p>
            </section>
        </div>
    </div>
@endsection

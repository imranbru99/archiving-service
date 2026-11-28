@extends('layouts.app')

@section('title', 'Coldstack Archive')
@section('meta_description', 'Twin Cities long-term archiving with climate vaults, accession logs, and digital handoff — so museums, clinics, and firms keep decades readable.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Coldstack<br>Archive</h1>
        <p>Twin Cities long-term archiving with climate vaults, accession logs, and digital handoff — so museums, clinics, and firms keep decades readable.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan an accession</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View archive services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Coldstack Archive delivers climate vault storage, accession & finding aids, long-term retention planning, vault retrieval, digital handoff scanning, and deaccession support across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['climate-vault-storage','Climate Vault Storage','Logged temperature zones.','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
                ['accession-finding-aids','Accession & Finding Aids','Barcode intake catalogs.','https://images.unsplash.com/photo-1568992687947-868a62a9f521?auto=format&fit=crop&w=1600&q=80'],
                ['digital-handoff-scan','Digital Handoff Scan','Priority series digitized.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Twin Cities institutions choose Coldstack</h2>
        <p class="lede">An archive team that treats vault climate, accession, and retrieval as one system — not a locked room and a spreadsheet.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Climate-logged vaults</h3>
                <p>Temperature and humidity checks attach to each vault zone.</p>
            </div>
            <div class="panel">
                <h3>Accession discipline</h3>
                <p>Every intake gets a finding aid stub and barcode.</p>
            </div>
            <div class="panel">
                <h3>Hybrid handoff</h3>
                <p>Digital copies and physical vault slots share one job timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Coldstack ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>3.2k</strong> Accessioned lots</div>
                    <div class="metric"><strong>$96k</strong> Vault pipeline</div>
                    <div class="metric"><strong>7</strong> Vault pulls today</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

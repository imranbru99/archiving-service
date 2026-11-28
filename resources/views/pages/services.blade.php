@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Coldstack Archive delivers climate vault storage, accession & finding aids, long-term retention planning, vault retrieval, digital handoff scanning, and deaccession support across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['climate-vault-storage','Climate Vault Storage','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
                ['accession-finding-aids','Accession & Finding Aids','https://images.unsplash.com/photo-1568992687947-868a62a9f521?auto=format&fit=crop&w=1600&q=80'],
                ['long-term-retention-plan','Long-Term Retention Plan','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['vault-retrieval','Vault Retrieval','https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=80'],
                ['digital-handoff-scan','Digital Handoff Scan','https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1600&q=80'],
                ['deaccession-support','Deaccession Support','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

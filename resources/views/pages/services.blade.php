@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ledgerpeak offers graduate admissions, mba & degree programs, case competition lab, career & alumni services, midtown housing & registrar, executive education pathways across Manhattan, Brooklyn, Queens, Jersey City & Metro NY.</p>
        <div class="grid-3">
            @foreach([
                ['graduate-admissions','Graduate Admissions','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['mba-degree-programs','MBA & Degree Programs','https://images.unsplash.com/photo-1486401976116-b5568a2f7fcc?auto=format&fit=crop&w=1600&q=80'],
                ['case-competition-lab','Case Competition Lab','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['career-alumni-services','Career & Alumni Services','https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1600&q=80'],
                ['midtown-housing-registrar','Midtown Housing & Registrar','https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1600&q=80'],
                ['executive-education','Executive Education','https://images.unsplash.com/photo-1551836022-c9c2c4b7e6e4?auto=format&fit=crop&w=1600&q=80'],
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

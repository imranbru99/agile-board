@extends('layouts.app')

@section('title', 'Agilewall')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Nairobi</p>
        <h1>Agilewall</h1>
        <p>Agilewall is a story on a sprint column with points and a ready flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Agile</a>
        </div>
        <ul><li><strong>Story</strong> — stored on each Agile Board record.</li><li><strong>Column</strong> — stored on each Agile Board record.</li><li><strong>Points</strong> — stored on each Agile Board record.</li><li><strong>Ready</strong> — stored on each Agile Board record.</li></ul>
    </div>
</section>
@endsection

@extends('layouts.app')

@section('title', 'Sacredstacks')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Multi-faith</p>
        <h1>Sacredstacks</h1>
        <p>Sacredstacks shelves a sacred or classic text, the tradition, the translation, and who borrowed the copy.</p>
        <p>The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition\'s own calendar beside the Gregorian date.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Library</a></div>
        <ul><li><strong>Title</strong> — recorded on each library row.</li><li><strong>Tradition</strong> — recorded on each library row.</li><li><strong>Translation</strong> — recorded on each library row.</li><li><strong>Borrowed</strong> — recorded on each library row.</li><li><strong>Borrower</strong> — recorded on each library row.</li><li><strong>Returned</strong> — recorded on each library row.</li><li><strong>How the copy is handled</strong> — recorded on each library row.</li></ul>
    </div>
</section>
@endsection

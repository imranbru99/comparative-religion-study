@extends('layouts.app')

@section('title', 'Sidebyside')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Multi-faith</p>
        <h1>Sidebyside</h1>
        <p>Sidebyside sets two traditions beside one theme, records what each actually says, and flags anything you have not checked with a teacher.</p>
        <p>The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition\'s own calendar beside the Gregorian date.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Study</a></div>
        <ul><li><strong>Theme</strong> — recorded on each study row.</li><li><strong>First tradition</strong> — recorded on each study row.</li><li><strong>Second tradition</strong> — recorded on each study row.</li><li><strong>Studied</strong> — recorded on each study row.</li><li><strong>Checked with a teacher</strong> — recorded on each study row.</li><li><strong>Sources</strong> — recorded on each study row.</li><li><strong>What each says</strong> — recorded on each study row.</li></ul>
    </div>
</section>
@endsection

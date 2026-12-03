@extends('layouts.app')
@section('title', 'Vividforge')
@section('meta_description', 'For construction in Lisbon, Vividforge uses Training Tracker Construction instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lisbon · Construction</p>
<h1>Training Tracker Construction</h1>
<p>For construction in Lisbon, Vividforge uses Training Tracker Construction instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Vividforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Vividforge keeps</h2>
<p class="lede">These six books are the operating record for Training Tracker Construction. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Training Tracker Construction</h3><p>Job code, Site, Percent done, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Training Tracker Construction</h3><p>Account, Contact, Open balance, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Vividforge</h3><p>Payer, Net, Method, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Role title, Hired, Hours this week, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Training Tracker Construction</h3><p>Item, Lead days, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Vividforge</h3><p>Witness, Minutes, Cost impact, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Vividforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@training-tracker-construction.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@training-tracker-construction.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

@extends('layouts.app')
@section('title', 'Ambermill')
@section('meta_description', 'Ambermill keeps Hotel Analytics on one screen so a hospitality team in Buenos Aires can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Hospitality</p>
<h1>Hotel Analytics</h1>
<p>Ambermill keeps Hotel Analytics on one screen so a hospitality team in Buenos Aires can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ambermill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ambermill keeps</h2>
<p class="lede">These six books are the operating record for Hotel Analytics. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Analytics</h3><p>Folio, Room, Checked in, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Analytics</h3><p>Guest, Folio, Nights, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ambermill</h3><p>Money record, Due, Net, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Hourly rate, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Analytics</h3><p>Supplier, Pack quantity, Next delivery, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ambermill</h3><p>Entry, Owner, File reference, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ambermill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@hotel-analytics.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@hotel-analytics.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

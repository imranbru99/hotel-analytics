@extends('layouts.app')
@section('title', 'Hotel Analytics')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Ambermill keeps Hotel Analytics on one screen so a hospitality team in Buenos Aires can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Analytics</h3><p>Folio, Room, Checked in, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Analytics</h3><p>Guest, Folio, Nights, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ambermill</h3><p>Money record, Due, Net, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Hourly rate, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Analytics</h3><p>Supplier, Pack quantity, Next delivery, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ambermill</h3><p>Entry, Owner, File reference, Minutes</p></div></a></div>
</div></section>
@endsection

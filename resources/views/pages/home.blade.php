@extends('layouts.app')
@section('title', 'Quarrymill')
@section('meta_description', 'Hotel Forecasting is the operating desk Quarrymill uses in Jakarta for hospitality work: customers, stock, money, and the people on the hotel.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Jakarta · Hospitality</p>
<h1>Hotel Forecasting</h1>
<p>Hotel Forecasting is the operating desk Quarrymill uses in Jakarta for hospitality work: customers, stock, money, and the people on the hotel.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quarrymill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quarrymill keeps</h2>
<p class="lede">These six books are the operating record for Hotel Forecasting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Forecasting</h3><p>Folio, Room, Checked in, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Forecasting</h3><p>Guest, Folio, Nights, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarrymill</h3><p>Money record, Net, Tax, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Jakarta</h3><p>Person, Phone, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Forecasting</h3><p>Supplier, Lead days, Next delivery, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarrymill</h3><p>Entry, Follow up, Severity, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quarrymill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@hotel-forecasting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@hotel-forecasting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

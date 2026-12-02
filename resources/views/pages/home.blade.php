@extends('layouts.app')
@section('title', 'Cedarlane')
@section('meta_description', 'Cedarlane keeps Stock Control App on one screen so a retail team in Karachi can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Retail</p>
<h1>Stock Control App</h1>
<p>Cedarlane keeps Stock Control App on one screen so a retail team in Karachi can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cedarlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cedarlane keeps</h2>
<p class="lede">These six books are the operating record for Stock Control App. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Stock Control App</h3><p>Counter, SKU, Aisle, On hand</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Stock Control App</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cedarlane</h3><p>Money record, Payer, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Role title, Hourly rate, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Stock Control App</h3><p>Supplier, Item, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cedarlane</h3><p>Entry, Happened, Follow up, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cedarlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@stock-control-app.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@stock-control-app.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

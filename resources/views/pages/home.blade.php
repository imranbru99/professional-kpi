@extends('layouts.app')
@section('title', 'Silvergate')
@section('meta_description', 'Istanbul is where Silvergate put Professional KPI. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Professional services</p>
<h1>Professional KPI</h1>
<p>Istanbul is where Silvergate put Professional KPI. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Silvergate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Silvergate keeps</h2>
<p class="lede">These six books are the operating record for Professional KPI. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional KPI</h3><p>Matter, Client, Tax, Balance</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional KPI</h3><p>Account, Contact, Reference, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silvergate</h3><p>Money record, Paid, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Person, Active, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional KPI</h3><p>Item, Supplier SKU, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silvergate</h3><p>Owner, File reference, Minutes, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Silvergate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-kpi.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-kpi.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

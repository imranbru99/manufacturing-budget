@extends('layouts.app')
@section('title', 'Swifthouse')
@section('meta_description', 'Swifthouse\'s Manufacturing Budget is the manufacturing record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Shanghai · Manufacturing</p>
<h1>Manufacturing Budget</h1>
<p>Swifthouse\'s Manufacturing Budget is the manufacturing record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Swifthouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Swifthouse keeps</h2>
<p class="lede">These six books are the operating record for Manufacturing Budget. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Manufacturing Budget</h3><p>Budget name, Period, Planned, Good quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Manufacturing Budget</h3><p>Account, Contact, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swifthouse</h3><p>Payer, Issued, Due, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Role title, Shift, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Manufacturing Budget</h3><p>Item, Supplier SKU, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swifthouse</h3><p>Witness, File reference, Minutes, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Swifthouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@manufacturing-budget.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@manufacturing-budget.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

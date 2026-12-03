@extends('layouts.app')
@section('title', 'Manufacturing Budget')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Swifthouse\'s Manufacturing Budget is the manufacturing record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Manufacturing Budget</h3><p>Budget name, Period, Planned, Good quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Manufacturing Budget</h3><p>Account, Contact, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swifthouse</h3><p>Payer, Issued, Due, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Role title, Shift, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Manufacturing Budget</h3><p>Item, Supplier SKU, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swifthouse</h3><p>Witness, File reference, Minutes, Happened</p></div></a></div>
</div></section>
@endsection

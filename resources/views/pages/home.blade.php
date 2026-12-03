@extends('layouts.app')
@section('title', 'Metrohouse')
@section('meta_description', 'Employee Tracker Production is the operating desk Metrohouse uses in Lagos for manufacturing work: customers, stock, money, and the people on the plant.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lagos · Manufacturing</p>
<h1>Employee Tracker Production</h1>
<p>Employee Tracker Production is the operating desk Metrohouse uses in Lagos for manufacturing work: customers, stock, money, and the people on the plant.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Metrohouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Metrohouse keeps</h2>
<p class="lede">These six books are the operating record for Employee Tracker Production. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Employee Tracker Production</h3><p>Work order, Batch, Good quantity, Released</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Employee Tracker Production</h3><p>Account, Contact, City, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Metrohouse</h3><p>Payer, Issued, Due, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lagos</h3><p>Role title, Shift, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Employee Tracker Production</h3><p>Item, Supplier SKU, Last cost, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Metrohouse</h3><p>Witness, Visible to the team, Happened, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Metrohouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@employee-tracker-production.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@employee-tracker-production.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

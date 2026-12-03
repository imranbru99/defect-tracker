@extends('layouts.app')
@section('title', 'Primehouse')
@section('meta_description', 'Primehouse\'s Defect Tracker is the manufacturing record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Casablanca · Manufacturing</p>
<h1>Defect Tracker</h1>
<p>Primehouse\'s Defect Tracker is the manufacturing record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Primehouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Primehouse keeps</h2>
<p class="lede">These six books are the operating record for Defect Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Defect Tracker</h3><p>Work order, Batch, Good quantity, Released</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Defect Tracker</h3><p>Account, Contact, City, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primehouse</h3><p>Payer, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Role title, Shift, Hourly rate, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Defect Tracker</h3><p>Item, Supplier SKU, Last cost, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primehouse</h3><p>Witness, File reference, Extra note, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Primehouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@defect-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@defect-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

@extends('layouts.app')
@section('title', 'Defect Tracker')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Primehouse\'s Defect Tracker is the manufacturing record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Defect Tracker</h3><p>Work order, Batch, Good quantity, Released</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Defect Tracker</h3><p>Account, Contact, City, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primehouse</h3><p>Payer, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Role title, Shift, Hourly rate, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Defect Tracker</h3><p>Item, Supplier SKU, Last cost, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primehouse</h3><p>Witness, File reference, Extra note, Happened</p></div></a></div>
</div></section>
@endsection

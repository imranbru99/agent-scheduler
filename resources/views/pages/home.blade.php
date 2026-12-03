@extends('layouts.app')
@section('title', 'Velvettable')
@section('meta_description', 'Auckland is where Velvettable put Agent Scheduler. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Auckland · Real estate</p>
<h1>Agent Scheduler</h1>
<p>Auckland is where Velvettable put Agent Scheduler. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Velvettable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Velvettable keeps</h2>
<p class="lede">These six books are the operating record for Agent Scheduler. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Agent Scheduler</h3><p>Property, Address, Agent, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Agent Scheduler</h3><p>Account, Contact, Customer since, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Velvettable</h3><p>Currency, Late fee, Money note, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Phone, Hours this week, Review, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Agent Scheduler</h3><p>Ships from, Supply note, Tax number, Currency</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Velvettable</h3><p>Witness, File reference, Extra note, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Velvettable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@agent-scheduler.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@agent-scheduler.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

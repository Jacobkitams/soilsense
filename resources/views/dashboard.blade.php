@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="bg-soil-card border border-soil-border rounded-xl p-6">
        <p class="text-soil-ink">{{ __("You're logged in!") }}</p>
    </div>
@endsection

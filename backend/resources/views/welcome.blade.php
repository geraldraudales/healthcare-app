@extends('layouts.app')

@section('content')
<div class="container">
    <div 
        id="daily-schedule-app"
        data-user-id="{{ auth()->id() ?? 1 }}"
        data-date="{{ now()->format('Y-m-d') }}"
        data-api-url="{{ url('/api/schedule/daily') }}"
    ></div>
</div>
@endsection
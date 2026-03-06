@extends('layouts.app')

@section('content')

<a href="{{ url('/') }}" class="back">← Back</a>

<h1>Select Service</h1>

@foreach($categories as $category)

    <div style="margin-top:50px;">
        <h2 style="border-bottom:1px solid #333; padding-bottom:10px;">
            {{ $category->name }}
        </h2>

        @foreach($category->services as $service)

            <div class="card">

                <div>
                    <h3 style="margin:0 0 5px 0;">
                        {{ $service->name }}
                    </h3>

                    <small style="color:#aaa;">
                        {{ $service->duration }} mins
                    </small>
                </div>

                <div class="service-right">
                    <div style="font-weight:bold; margin-bottom:10px;">
                        RM {{ number_format($service->price,2) }}
                    </div>

                    <a href="{{ route('booking.staff', $service->id) }}"
                       class="btn">
                        Select
                    </a>
                </div>

            </div>

        @endforeach
    </div>

@endforeach

@endsection
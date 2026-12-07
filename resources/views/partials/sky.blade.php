@php
    /**
     * Reusable animated sky backdrop.
     *
     * "landing" keeps the original full sky (sun, stars, clouds and light
     * rain). Every other variant is tuned to the page it belongs to:
     * day, clear, cloudy, rain, storm, snow, mist, night, dusk,
     * sunrise, aurora, dawn.
     *
     * @param  string  $variant
     */
    $variant = $variant ?? 'landing';
@endphp

<div class="sky sky--{{ $variant }}" aria-hidden="true">
    <div class="sky__gradient"></div>
    <div class="sky__aurora"></div>
    <div class="stars"></div>
    <div class="sun"></div>
    <div class="moon"></div>

    <div class="cloud cloud--1"></div>
    <div class="cloud cloud--2"></div>
    <div class="cloud cloud--3"></div>
    <div class="cloud cloud--4"></div>

    <div class="rain"></div>
    <div class="snow"></div>
    <div class="mist"></div>
    <div class="lightning"></div>

    <div class="shooting-star shooting-star--1"></div>
    <div class="shooting-star shooting-star--2"></div>
    <div class="shooting-star shooting-star--3"></div>
</div>

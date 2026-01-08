@extends('landing.layout.app')

@section('content')

    <section id="billboard" class="position-relative overflow-hidden bg-light-blue">
        @include('landing.layout.billboard')
    </section>

    <section id="company-services" class="padding-large">
        @include('landing.layout.company')
    </section>

    <section id="mobile-products" class="product-store position-relative padding-large no-padding-top">
        @include('landing.layout.mobile')
    </section>

    <section id="smart-watches" class="product-store padding-large position-relative">
        @include('landing.layout.computer')
    </section>

    <section id="yearly-sale" class="bg-light-blue overflow-hidden mt-5 padding-xlarge" style="background-image: url('images/single-image1.png');background-position: right; background-repeat: no-repeat;">
        @include('landing.layout.sale')
    </section>

    <section id="latest-blog" class="padding-large">
        @include('landing.layout.blog')
    </section>

    <section id="testimonials" class="position-relative">
        @include('landing.layout.testimonials')
    </section>

    <section id="subscribe" class="container-grid padding-large position-relative overflow-hidden">
        @include('landing.layout.subscribe')
    </section>

    <section id="instagram" class="padding-large overflow-hidden no-padding-top">
        @include('landing.layout.instagram')
    </section>
@endsection

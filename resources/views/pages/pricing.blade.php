@extends('layouts.app')

@section('title', 'Tapas Yoga :: Pricing')

@section('content')
    <div class="content_wrapper clearfix">
        <div class="sections_group">
            <div class="entry-content">
                <div class="section mcb-section bg-cover" style="padding-top:300px;padding-bottom:150px;background-image:url('{{ asset('assets/images/top-section-bg.png') }}');background-repeat:no-repeat;background-position:center bottom;">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one-fifth column_placeholder">
                                    <div class="placeholder">
                                        &nbsp;
                                    </div>
                                </div>
                                <div class="column mcb-column three-fifth column_column">
                                    <div class="column_attr clearfix align_center">
                                        <h2>The natural way of gaining a perfect body & mind</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section" style="padding-top:0px;padding-bottom:0px;background-color:">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix align_center">
                                        <h3>Pay as you wish
                                            <br> monthly or yearly</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section" style="padding-top:0px;padding-bottom:0px;background-color:">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one-second  valign-top bg-contain clearfix" style="padding:90px 6% 60px;background-color:#36ab86;background-image:url('{{ asset('assets/images/light-green-bg.jpg') }}');background-repeat:no-repeat;background-position:center top;">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column column-margin-0px">
                                    <div class="column_attr clearfix align_center" style="background-color:#fff;padding:40px;">
                                        <h4><b>Monthly</b></h4>
                                        <h2>&#8377;445</h2>
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <p>
                                            Fusce ut velit laoreet, tempus arcu eu, molestie tortor. Nam vel justo cursus, faucibus lorem eget, egestas eros.
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p>
                                            Maecenas eleifend erat at
                                        </p>
                                        <hr>
                                        <p>
                                            Justo fringilla imperdiet id ac magna.
                                        </p>
                                        <hr>
                                        <hr class="no_line" style="margin: 0 auto 30px;">
                                    </div>
                                </div>
                                <div class="column mcb-column one column_button">
                                    <div class="button_align align_center">
                                        <a class="button  button_full_width button_size_2 button_dark button_js" href="{{ route('contact') }}"><span class="button_label">View more details</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-second  valign-top bg-contain clearfix" style="padding:90px 6% 60px;background-color:#1f6751;background-image:url('{{ asset('assets/images/dark-green-bg.jpg') }}');background-repeat:no-repeat;background-position:center top;">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column column-margin-0px">
                                    <div class="column_attr clearfix align_center" style="background-color:#fff;padding:40px;">
                                        <h4><b>Annual</b></h4>
                                        <h2>&#8377;2499</h2>
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <p>
                                            Fusce ut velit laoreet, tempus arcu eu, molestie tortor. Nam vel justo cursus, faucibus lorem eget, egestas eros.
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p>
                                            Maecenas eleifend erat at
                                        </p>
                                        <hr>
                                        <p>
                                            Justo fringilla imperdiet id ac magna.
                                        </p>
                                        <hr>
                                        <hr class="no_line" style="margin: 0 auto 30px;">
                                    </div>
                                </div>
                                <div class="column mcb-column one column_button">
                                    <div class="button_align align_center">
                                        <a class="button  button_full_width button_size_2 button_dark button_js" href="{{ route('contact') }}"><span class="button_label">View more details</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section" style="padding-top:125px;padding-bottom:0px;background-color:">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix align_center">
                                        <h3>Premium and Group
                                            <br> membership plans</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section" style="padding-top:0px;padding-bottom:75px;background-color:">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one-second  valign-top bg-contain clearfix" style="padding:90px 6% 60px;background-color:#9e740e;background-image:url('{{ asset('assets/images/gold-bg.jpg') }}');background-repeat:no-repeat;background-position:center top;">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column column-margin-0px">
                                    <div class="column_attr clearfix align_center" style="background-color:#d19c1d;padding:40px;">
                                        <h4 style="color:#fff;"><b>PREMIUM</b></h4>
                                        <h2 style="color:#fff;">&#8377;499</h2>
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <p style="color:#fff;">
                                            Fusce ut velit laoreet, tempus arcu eu, molestie tortor. Nam vel justo cursus, faucibus lorem eget, egestas eros.
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p style="color:#fff;">
                                            Maecenas eleifend erat at
                                        </p>
                                        <hr style="background:#fff;">
                                        <p style="color:#fff;">
                                            Justo fringilla imperdiet id ac magna.
                                        </p>
                                        <hr style="background:#fff;">
                                        <hr class="no_line" style="margin: 0 auto 30px;">
                                    </div>
                                </div>
                                <div class="column mcb-column one column_button">
                                    <div class="button_align align_center">
                                        <a class="button  button_full_width button_size_2 button_js" href="{{ route('contact') }}" style="background-color:#ffffff!important;color:#1f6751;"><span class="button_label">View more details</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-second  valign-top bg-contain clearfix" style="padding:90px 6% 60px;background-color:#1f6751;background-image:url('{{ asset('assets/images/dark-green-bg.jpg') }}');background-repeat:no-repeat;background-position:center top;">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column column-margin-0px">
                                    <div class="column_attr clearfix align_center" style="background-color:#fff;padding:40px;">
                                        <h4><b>Annual</b></h4>
                                        <h2>&#8377;2999</h2>
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <p>
                                            Fusce ut velit laoreet, tempus arcu eu, molestie tortor. Nam vel justo cursus, faucibus lorem eget, egestas eros.
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p>
                                            Maecenas eleifend erat at
                                        </p>
                                        <hr>
                                        <p>
                                            Justo fringilla imperdiet id ac magna.
                                        </p>
                                        <hr>
                                        <hr class="no_line" style="margin: 0 auto 30px;">
                                    </div>
                                </div>
                                <div class="column mcb-column one column_button">
                                    <div class="button_align align_center">
                                        <a class="button  button_full_width button_size_2 button_dark button_js" href="{{ route('contact') }}"><span class="button_label">View more details</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section bg-cover" style="padding-top:50px;padding-bottom:175px;background-image:url('{{ asset('assets/images/bottom-section-bg.jpg') }}');background-repeat:no-repeat;background-position:center bottom;">
                    {{-- Reserved section --}}
                </div>
            </div>
        </div>
    </div>
@endsection

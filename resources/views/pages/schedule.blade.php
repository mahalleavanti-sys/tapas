@extends('layouts.app')

@section('title', 'Tapas Yoga :: Schedule')

@section('content')
    <div class="content_wrapper clearfix">
        <div class="sections_group">
            <div class="entry-content">
                <div class="section mcb-section bg-cover"
                    style="padding-top:300px;padding-bottom:150px;background-image:url('{{ asset('assets/images/top-section-bg.png') }}');background-repeat:no-repeat;background-position:center bottom;">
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
                <div class="section mcb-section" style="padding-top:25px;padding-bottom:25px;">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_image">
                                    <div class="image_frame image_item no_link scale-with-grid no_border">
                                        <div class="image_wrapper"><img class="scale-with-grid"
                                                src="{{ asset('assets/images/schedule-1.jpg') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap  two-fifth  valign-top clearfix" style="padding:0 2%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column five-sixth column_column">
                                    <div class="column_attr clearfix">
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <h3>Inhale the future, Exhale the past!</h3>
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <p>
                                            Experience the myriad health benefits of yoga with us. Start with
                                            our complimentary demo class at Tapas Yoga Studio. Discover improved
                                            well-being, strength, and serenity. Let us guide you on this
                                            transformative journey towards a healthier and more balanced life.
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 15px;">
                                        <a class="button  button_size_2 button_dark button_js"
                                            href="{{ route('contact') }}"><span class="button_label">View more
                                                details</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap  three-fifth  valign-top move-up clearfix"
                            style="padding:20px;margin-top:-100px" data-mobile="no-up">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column yoga3-shadow">
                                    <div class="column_attr clearfix align_center"
                                        style="background-color:#fff;padding:30px;">
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <h4>Schedule 2026</h4>
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <table>
                                            <tr>
                                                <th></th>
                                                <th>Mon</th>
                                                <th>Wed</th>
                                                <th>Fri</th>
                                            </tr>
                                            <tr>
                                                <td class="themecolor"><b>2:00 am</b></td>
                                                <td>Basic Yoga
                                                    <br> Group A
                                                </td>
                                                <td>-</td>
                                                <td>-</td>
                                            </tr>
                                            <tr>
                                                <td class="themecolor"><b>4:00 am</b></td>
                                                <td>-</td>
                                                <td>Basic Yoga
                                                    <br> Group A
                                                </td>
                                                <td>Basic Yoga
                                                    <br> Group B
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="themecolor"><b>6:00 am</b></td>
                                                <td>-</td>
                                                <td>Basic Yoga
                                                    <br> Group A
                                                </td>
                                                <td>-</td>
                                            </tr>
                                            <tr>
                                                <td class="themecolor"><b>8:00 am</b></td>
                                                <td>Basic Yoga
                                                    <br> Group A
                                                </td>
                                                <td>-</td>
                                                <td>Basic Yoga
                                                    <br> Group B
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section mcb-section bg-cover"
                    style="padding-top:50px;padding-bottom:150px;background-image:url('{{ asset('assets/images/bottom-section-bg.jpg') }}');background-repeat:no-repeat;background-position:center bottom;">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_image">
                                    <div
                                        class="image_frame image_item no_link scale-with-grid aligncenter no_border">
                                        <div class="image_wrapper"><img class="scale-with-grid"
                                                src="{{ asset('assets/images/decor.png') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

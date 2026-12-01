@extends('layouts.app')

@section('title', 'Tapas Yoga :: Blog')

@section('content')
    <div class="content_wrapper clearfix">
        <div class="sections_group">
            <div class="entry-content">

                <div class="section mcb-section bg-cover" style="padding-top:150px;padding-bottom:75px;background-image:url('{{ asset('assets/images/top-section-bg.png') }}');background-repeat:no-repeat;background-position:center bottom;">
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
                                        <h2>Blogs</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section mcb-section  no-margin-h no-margin-v equal-height" style="padding-top:40px;padding-bottom:80px;background-repeat:no-repeat;background-position:center top;">
                    <div class="section_wrapper mcb-section-inner">

                        <div class="wrap mcb-wrap one-second  valign-top clearfix" style="">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column" id="blogConent_1">
                                    <div class="column_attr clearfix" style="background-repeat:no-repeat;background-position:left top;padding:20px 20px;">
                                        <img class="" src="{{ asset('assets/images/blog/benefits-of-yoga.jpg') }}">
                                        <h4>Benefits Of Yoga</h4>
                                        <p class="">
                                            You undoubtedly feel more at ease now if you practice your downward dog yoga stance today. You can feel better all over if you practice yoga regularly, regardless of your degree of skill.  People of all ages can benefit from yoga's physical and mental health benefits.
                                        </p>
                                        <a class="button  button_size_2 button_dark button_js" href="{{ route('blog.show', 'benefits-of-yoga') }}"><span class="button_label">View more details</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="wrap mcb-wrap one-second  valign-top clearfix" style="">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column" id="blogConent_4">
                                    <div class="column_attr clearfix" style="background-repeat:no-repeat;background-position:left top;padding:20px 20px;">
                                        <img class="" src="{{ asset('assets/images/blog/for-pregnant-women.jpg') }}">
                                        <h4>Prenatal Yoga For Pregnant Women</h4>
                                        <p class="">
                                           Are you expecting a child? Best wishes! You must be experiencing simultaneous feelings of excitement, fear, happiness, and overwhelm. It's challenging to pinpoint exactly how you're feeling, isn't it?
                                        </p>
                                         <a class="button  button_size_2 button_dark button_js" href="{{ route('blog.show', 'prenatal-yoga-for-pregnant-women') }}"><span class="button_label">View more details</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="wrap mcb-wrap one-second  valign-top clearfix" style="">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column" id="blogConent_3">
                                    <div class="column_attr clearfix" style="background-repeat:no-repeat;background-position:left top;padding:20px 20px;">
                                         <img class="" src="{{ asset('assets/images/blog/help-in-sciatica-pain.jpg') }}">
                                        <h4>Best Yoga Poses Help In Sciatica Pain</h4>
                                        <p class="">
                                            If you suffer from sciatica, you are aware of how painful it can be, both literally and figuratively. Your back, legs, and buttocks may be impacted. You may have moderate to severe pain along with symptoms including burning, tingling, numbness, and paralysis.
                                        </p>
                                        <a class="button  button_size_2 button_dark button_js" href="{{ route('blog.show', 'best-yoga-poses-help-in-sciatica-pain') }}"><span class="button_label">View more details</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="wrap mcb-wrap one-second  valign-top clearfix" style="">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column" id="blogConent_2">
                                    <div class="column_attr clearfix" style="background-repeat:no-repeat;background-position:left top;padding:20px 20px;">
                                        <img class="" src="{{ asset('assets/images/blog/postpartum-depression.jpg') }}">
                                        <h4>How To Overcome Postpartum Depression Through Yoga?</h4>
                                        <p class="">
                                            Most women have a difficult time dealing with the aftereffects of pregnancy, which include weight gain, muscle sagging, joint discomfort, backache, exhaustion, hormonal imbalance, elevated blood pressure, and weakness from deficiencies.
                                        </p>
                                        <a class="button  button_size_2 button_dark button_js" href="{{ route('blog.show', 'how-to-overcome-postpartum-depression-through-yoga') }}"><span class="button_label">View more details</span></a>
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

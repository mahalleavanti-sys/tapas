@extends('layouts.app')

@section('title', 'Tapas Yoga :: About Us')

@section('content')
    <div class="content_wrapper clearfix">
        <div class="sections_group">
            <div class="entry-content">
                <div class="section mcb-section  dark full-screen bg-cover" style="padding-top:0px;padding-bottom:0px;background-image:url('{{ asset('assets/images/fitness-woman-resting.jpg') }}');background-repeat:no-repeat;background-position:center;">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one-fourth column_placeholder">
                                    <div class="placeholder">
                                        &nbsp;
                                    </div>
                                </div>
                                <div class="column mcb-column one-second column_column">
                                    <div class="column_attr clearfix align_center">
                                        <h2>The natural way of gaining perfect body & health</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section  no-margin-h no-margin-v equal-height" style="padding-top:40px;padding-bottom:80px;background-color:#1f6c54;background-image:url('{{ asset('assets/images/about-gren-bg.jpg') }}');background-repeat:no-repeat;background-position:center top;">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column column-margin-50px">
                                    <div class="column_attr clearfix align_center">
                                        <h3 style="color:#fff;">Discover the power within...</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <!-- <div class="column mcb-column one-second column_column">
                                    <div class="column_attr clearfix bg-cover" style="background-image:url('{{ asset('assets/images/girl1.jpg') }}');background-repeat:no-repeat;background-position:center;">
                                        <hr class="no_line" style="margin: 0 auto 400px;">
                                    </div>
                                </div> -->
                                <div class="column mcb-column ">
                                    <div class="column_attr clearfix" style="background-color:#fff;padding:70px 10%;">
                                        <!-- <h4>Discover the power within...</h4> -->
                                        <p>
                                            Life is a journey of self-discovery, passion, and balance. I'm Pritam, a relentless entrepreneur with a love for health and food, hailing from Nagpur, while I built an IT company, my true love is good food, health, and endless cups of coffee. Balance is key - a healthy body and mind make work soar, which is why I preach well-being to anyone who'll listen. My amazing team and family are my biggest fans!
                                        </p>
                                        <p>
                                            Now, about my latest "crazy idea" (I have a few). It bloomed when Mom's heart troubles hit us hard. We tried everything, but nothing worked. Then, yoga entered our lives. Unconventional, yes, but with each sunrise and "Adho Mukha Svanasana" (downward-facing dog!), Mom grew stronger. It was a miracle!
                                        </p>
                                        <p>
                                            So, why not share the magic? My vision: a haven with top yoga instructors guiding your well-being, followed by delicious food and conversation at a cozy cafe. A one-stop shop for soul nourishment, fueled by coffee, of course.
                                        </p>
                                        <p>
                                            Yoga and lattes? Maybe odd to some, but for me, it's perfect. This isn't just business; it's personal. It's about sharing Mom's recovery and creating a space for us all to find balance together. Ready to join me? Let's explore life, fueled by health, connection, and good vibes (and maybe a latte or two).
                                        </p>
                                        <a href="#"><i class="icon-facebook"></i></a><a href="#"> <i class="icon-twitter"></i></a><a href="#"> <i class="icon-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                     </div>
                </div>

                <div class="section mcb-section  no-margin-h no-margin-v full-width" style="padding-top:0px;padding-bottom:0px;background-color:">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_image">
                                    <div class="image_frame image_item no_link scale-with-grid aligncenter stretch no_border">
                                        <div class="image_wrapper"><img class="scale-with-grid" src="{{ asset('assets/images/about-top-decor.jpg') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section mcb-section  no-margin-v" style="padding-top:75px;padding-bottom:150px;background-image:url('{{ asset('assets/images/bottom-section-bg.jpg') }}');background-repeat:no-repeat;background-position:center bottom;">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix align_center">
                                        <h3>Client testimonials</h3>
                                        <hr class="no_line" style="margin: 0 auto 60px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-second  valign-top clearfix" style="padding:30px 3%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column five-sixth column_image">
                                    <div class="image_frame image_item no_link scale-with-grid no_border">
                                        <div class="image_wrapper"><img class="scale-with-grid" src="{{ asset('assets/images/sriram_murlidharna.png') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="column mcb-column one column_divider">
                                    <hr class="no_line" style="margin: 0 auto 25px;">
                                </div>
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix" style="background-image:url('{{ asset('assets/images/quites.png') }}');background-repeat:no-repeat;background-position:left top;padding:20px 20px;">
                                        <p class="big">
                                            Tapas Yoga Studio has transformed my life! The instructors are incredibly knowledgeable and supportive, guiding me on a journey of self-discovery and inner peace. Highly recommend!
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p class="themecolor">
                                            <i class="icon-user"></i> Sriram Muralitharan
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-second  valign-top clearfix" style="padding:30px 3%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column five-sixth column_image">
                                    <div class="image_frame image_item no_link scale-with-grid no_border">
                                        <div class="image_wrapper"><img class="scale-with-grid" src="{{ asset('assets/images/raghav_singh.png') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="column mcb-column one column_divider">
                                    <hr class="no_line" style="margin: 0 auto 25px;">
                                </div>
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix" style="background-image:url('{{ asset('assets/images/quites.png') }}');background-repeat:no-repeat;background-position:left top;padding:20px 20px;">
                                        <p class="big">
                                            As a beginner, I was nervous about starting yoga. Tapas Yoga Studio made me feel welcome and comfortable from day one. Now I can't imagine my life without yoga.
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p class="themecolor">
                                            <i class="icon-user"></i> Raghav Singh
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-second  valign-top clearfix" style="padding:30px 3%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column five-sixth column_image">
                                    <div class="image_frame image_item no_link scale-with-grid no_border">
                                        <div class="image_wrapper"><img class="scale-with-grid" src="{{ asset('assets/images/aanchal_deokar.png') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="column mcb-column one column_divider">
                                    <hr class="no_line" style="margin: 0 auto 25px;">
                                </div>
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix" style="background-image:url('{{ asset('assets/images/quites.png') }}');background-repeat:no-repeat;background-position:left top;padding:20px 20px;">
                                        <p class="big">
                                            Tapas Yoga Studio is a sanctuary for mind, body, and soul. The instructors are passionate, the community is supportive, and the benefits are life-changing. Grateful to be a part of this journey.
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p class="themecolor">
                                            <i class="icon-user"></i> Aanchal Deokar
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-second  valign-top clearfix" style="padding:30px 3%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column five-sixth column_image">
                                    <div class="image_frame image_item no_link scale-with-grid no_border">
                                        <div class="image_wrapper"><img class="scale-with-grid" src="{{ asset('assets/images/mrunali_thakare.png') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="column mcb-column one column_divider">
                                    <hr class="no_line" style="margin: 0 auto 25px;">
                                </div>
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix" style="background-image:url('{{ asset('assets/images/quites.png') }}');background-repeat:no-repeat;background-position:left top;padding:20px 20px;">
                                        <p class="big">
                                            After a stressful day, Tapas Yoga Studio is my escape. The relaxation techniques and mindfulness practices have helped me manage stress and improve my overall well-being. Highly recommend it to everyone.
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p class="themecolor">
                                            <i class="icon-user"></i> Mrunali Thakare
                                        </p>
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

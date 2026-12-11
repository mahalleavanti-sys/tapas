@extends('layouts.app')

@section('title', 'Tapas Yoga Studio')

@section('body_class', 'home page template-slider  style-simple button-flat layout-full-width if-zoom if-border-hide no-content-padding table-responsive no-shadows header-split header-semi minimalist-header-no sticky-header sticky-tb-color ab-hide subheader-both-center menu-link-color menuo-no-borders mobile-tb-center mobile-mini-mr-ll tablet-sticky mobile-header-mini mobile-sticky tr-header tr-menu')

@push('styles')
    <!-- Revolution Slider -->
    <link rel="stylesheet" href="{{ asset('plugins/rs-plugin-5.3.1/css/settings.css') }}">
@endpush

@section('hero_slider')
    <div class="mfn-main-slider" id="mfn-rev-slider">
        <div id="rev_slider_1_1_wrapper" class="rev_slider_wrapper fullwidthbanner-container"
            data-source="gallery"
            style="margin:0px auto;background:#f2f2f2;padding:0px;margin-top:0px;margin-bottom:0px;">
            <div id="rev_slider_1_1" class="rev_slider fullwidthabanner" style="display:none;"
                data-version="5.4.8.3">
                <ul>
                    <li data-index="rs-1" data-transition="fade" data-slotamount="default"
                        data-hideafterloop="0" data-hideslideonmobile="off" data-easein="default"
                        data-easeout="default" data-masterspeed="300" data-rotate="0"
                        data-saveperformance="off" data-title="Slide" data-param1 data-param2 data-param3
                        data-param4 data-param5 data-param6 data-param7 data-param8 data-param9 data-param10
                        data-description>
                        <img src="{{ asset('assets/images/slider-lotus-big-bg.png') }}" title="slider-lotus-big-bg"
                            width="1920" height="1174" data-bgposition="center bottom" data-bgfit="cover"
                            data-bgrepeat="no-repeat" class="rev-slidebg">
                        <div class="tp-caption   tp-resizeme" id="slide-1-layer-1" data-x="center"
                            data-hoffset data-y="bottom" data-voffset
                            data-width="['none','none','none','none']"
                            data-height="['none','none','none','none']" data-type="image"
                            data-responsive_offset="on"
                            data-frames='[{"delay":0,"speed":300,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":300,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'
                            data-textAlign="['inherit','inherit','inherit','inherit']"
                            data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]"
                            data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 5;">
                            <img src="{{ asset('assets/images/slider-lotus-small-1.png') }}" titledata-ww="1034px"
                                data-hh="644px" width="1034" height="644">
                        </div>
                        <div class="tp-caption   tp-resizeme" id="slide-1-layer-3" data-x="center"
                            data-hoffset="34" data-y="bottom" data-voffset="-60"
                            data-width="['none','none','none','none']"
                            data-height="['none','none','none','none']" data-type="image"
                            data-responsive_offset="on"
                            data-frames='[{"delay":0,"speed":300,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":300,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'
                            data-textAlign="['inherit','inherit','inherit','inherit']"
                            data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]"
                            data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 6;">
                            <img src="{{ asset('assets/images/yoga-girl-1.png') }}" titledata-ww="1095px" data-hh="561px"
                                width="1095" height="561">
                        </div>
                    </li>
                    <li data-index="rs-2" data-transition="fade" data-slotamount="default"
                        data-hideafterloop="0" data-hideslideonmobile="off" data-easein="default"
                        data-easeout="default" data-masterspeed="300" data-rotate="0"
                        data-saveperformance="off" data-title="Slide" data-param1 data-param2 data-param3
                        data-param4 data-param5 data-param6 data-param7 data-param8 data-param9 data-param10
                        data-description>
                        <img src="{{ asset('assets/images/slider-lotus-big-bg.png') }}" title="slider-lotus-big-bg"
                            width="1920" height="1174" data-bgposition="center bottom" data-bgfit="cover"
                            data-bgrepeat="no-repeat" class="rev-slidebg">
                        <div class="tp-caption   tp-resizeme" id="slide-2-layer-1" data-x="center"
                            data-hoffset data-y="bottom" data-voffset
                            data-width="['none','none','none','none']"
                            data-height="['none','none','none','none']" data-type="image"
                            data-responsive_offset="on"
                            data-frames='[{"delay":10,"speed":300,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":300,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'
                            data-textAlign="['inherit','inherit','inherit','inherit']"
                            data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]"
                            data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 5;">
                            <img src="{{ asset('assets/images/slider-lotus-small-1.png') }}" titledata-ww="1034px"
                                data-hh="644px" width="1034" height="644">
                        </div>
                        <div class="tp-caption   tp-resizeme" id="slide-2-layer-5" data-x="center"
                            data-hoffset="90" data-y="bottom" data-voffset="-30"
                            data-width="['none','none','none','none']"
                            data-height="['none','none','none','none']" data-type="image"
                            data-responsive_offset="on"
                            data-frames='[{"delay":0,"speed":300,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":300,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'
                            data-textAlign="['inherit','inherit','inherit','inherit']"
                            data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]"
                            data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 7;">
                            <img src="{{ asset('assets/images/yoga-girl-2.png') }}" titledata-ww="562px" data-hh="706px"
                                width="562" height="706">
                        </div>
                    </li>
                    <li data-index="rs-3" data-transition="fade" data-slotamount="default"
                        data-hideafterloop="0" data-hideslideonmobile="off" data-easein="default"
                        data-easeout="default" data-masterspeed="300" data-rotate="0"
                        data-saveperformance="off" data-title="Slide" data-param1 data-param2 data-param3
                        data-param4 data-param5 data-param6 data-param7 data-param8 data-param9 data-param10
                        data-description>
                        <img src="{{ asset('assets/images/slider-lotus-big-bg.png') }}" title="slider-lotus-big-bg"
                            width="1920" height="1174" data-bgposition="center bottom" data-bgfit="cover"
                            data-bgrepeat="no-repeat" class="rev-slidebg">
                        <div class="tp-caption   tp-resizeme" id="slide-3-layer-1" data-x="center"
                            data-hoffset data-y="bottom" data-voffset
                            data-width="['none','none','none','none']"
                            data-height="['none','none','none','none']" data-type="image"
                            data-responsive_offset="on"
                            data-frames='[{"delay":0,"speed":300,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":300,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'
                            data-textAlign="['inherit','inherit','inherit','inherit']"
                            data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]"
                            data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 5;">
                            <img src="{{ asset('assets/images/slider-lotus-small-1.png') }}" titledata-ww="1034px"
                                data-hh="644px" width="1034" height="644">
                        </div>
                        <div class="tp-caption   tp-resizeme" id="slide-3-layer-5" data-x="center"
                            data-hoffset data-y="bottom" data-voffset="-30"
                            data-width="['none','none','none','none']"
                            data-height="['none','none','none','none']" data-type="image"
                            data-responsive_offset="on"
                            data-frames='[{"delay":0,"speed":300,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":300,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'
                            data-textAlign="['inherit','inherit','inherit','inherit']"
                            data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]"
                            data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 7;">
                            <img src="{{ asset('assets/images/yoga-boy-3.png') }}" titledata-ww="967px" data-hh="750px"
                                width="967" height="750">
                        </div>
                    </li>
                </ul>
                <div class="tp-static-layers">
                    <a class="tp-caption  tp-resizeme tp-static-layer"
                        href="https://www.youtube.com/watch?v=z0jjTU-H43M" target="_new"
                        id="slider-1-layer-3" rel="lightbox" data-x="right" data-hoffset="250"
                        data-y="center" data-voffset="40" data-width="['none','none','none','none']"
                        data-height="['none','none','none','none']" data-type="image" data-actions
                        data-responsive_offset="on" data-startslide="0" data-endslide="2"
                        data-frames='[{"delay":0,"speed":300,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":300,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'
                        data-textAlign="['inherit','inherit','inherit','inherit']"
                        data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]"
                        data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]"
                        style="z-index: 11;text-decoration: none;"><img src="{{ asset('assets/images/slider-play.png') }}"
                            titledata-ww="124px" data-hh="155px" width="124" height="155"> </a>
                    <div class="tp-caption   tp-resizeme tp-static-layer" id="slider-1-layer-4" data-x="167"
                        data-y="center" data-voffset="40" data-width="['auto']" data-height="['auto']"
                        data-type="text" data-responsive_offset="on" data-startslide="0" data-endslide="2"
                        data-frames='[{"delay":0,"speed":300,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":300,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'
                        data-textAlign="['inherit','inherit','inherit','inherit']"
                        data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]"
                        data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]"
                        style="z-index: 12; white-space: nowrap; font-size: 40px; line-height: 50px; font-weight: 700; color: #17543e; letter-spacing: 0px;font-family:Caudex;">
                        Mind. Body. <br>Balance.
                       <p style="margin-top : 40px;"> Meditation, Dance & Zumba, and Yoga:</p>
                         <p>guided by experienced instructors,</p>
                        <p>designed for every age and fitness level.</p>
                    </div>
                </div>
                <div class="tp-bannertimer tp-bottom" style="visibility: hidden !important;"></div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="content_wrapper clearfix">
        <div class="sections_group">
            <div class="entry-content">
                <div class="section mcb-section"
                    style="padding-top:125px;padding-bottom:100px;background-color:#f2f2f2">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix align_center">
                                        <h2>Why it's important
                                            <br> to exercise
                                        </h2>
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_feature_list">
                                    <div class="feature_list" data-col="3">
                                        <ul>
                                            <li>
                                                <span class="icon"><i class="icon-star-line"></i></span>
                                                <p>
                                                    It reduces anxiety and depression, and promotes better sleep
                                                    quality
                                                </p>
                                            </li>
                                            <li>
                                                <span class="icon"><i class="icon-cloud-line"></i></span>
                                                <p>
                                                    It helps to maintain mobility, cognitive function, and
                                                    independence as we age
                                                </p>
                                            </li>
                                            <li>
                                                <span class="icon"><i class="icon-feather"></i></span>
                                                <p>
                                                    Exercise is a natural stress reliever, calming both body and
                                                    mind
                                                </p>
                                            </li>
                                            <li>
                                                <span class="icon"><i class="icon-heart-line"></i></span>
                                                <p>
                                                    Physical activity is linked to improved mood and mental
                                                    well-being
                                                </p>
                                            </li>
                                            <li>
                                                <span class="icon"><i class="icon-leaf"></i></span>
                                                <p>
                                                    Exercise helps to improve cardiovascular health, strengthen
                                                    muscles and bones, and enhance flexibility and coordination.
                                                </p>
                                            </li>
                                            <li>
                                                <span class="icon"><i class="icon-fire-line"></i></span>
                                                <p>
                                                    It triggers the release of endorphins, which are chemicals
                                                    in the brain that promote feelings of happiness and
                                                    relaxation
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section  no-margin-v bg-cover"
                    style="padding-top:75px;padding-bottom:75px;" data-parallax="3d"><img class="mfn-parallax"
                        src="{{ asset('assets/images/yoga3-section-bg-leaf.jpg') }}" style="opacity:0">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix">
                                        <h3 style="color:#fff;">Our staff is always here to help</h3>
                                        <hr class="no_line" style="margin: 0 auto 30px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-third  valign-top clearfix" style="padding:0 1%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_image">
                                    <div class="image_frame image_item scale-with-grid no_border">
                                        <div class="image_wrapper">
                                            <a href="{{ route('about') }}">
                                                <div class="mask"></div><img class="scale-with-grid"
                                                    src="{{ asset('assets/images/vishakha_shende.jpg') }}">
                                            </a>
                                            <div class="image_links">
                                                <a href="{{ route('about') }}" class="link"><i class="icon-link"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix"
                                        style="background-color:#f8f8f8;padding:30px 20px;">
                                        <h4>Priti Shinde</h4>
                                        <h5 style="color:#d19c1d;margin-top:-5px;margin-bottom:12px;">Founder</h5>
                                        <p>
                                            Visionary founder of Tapas Yoga Studio, passionate about creating a welcoming space for holistic well-being, mindfulness, and healthy living. Guiding the community on a transformative journey to vitality and peace.
                                        </p>
                                        <a href="#"><i class="icon-facebook"></i></a><a href="#"> <i
                                                class="icon-twitter"></i></a><a href="#"> <i
                                                class="icon-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-third  valign-top clearfix" style="padding:0 1%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_image">
                                    <div class="image_frame image_item scale-with-grid no_border">
                                        <div class="image_wrapper">
                                            <a href="{{ route('about') }}">
                                                <div class="mask"></div><img class="scale-with-grid"
                                                    src="{{ asset('assets/images/aadya_kolhe.jpg') }}">
                                            </a>
                                            <div class="image_links">
                                                <a href="{{ route('about') }}" class="link"><i class="icon-link"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix"
                                        style="background-color:#f8f8f8;padding:30px 20px;">
                                        <h4>Suruchi Tiwaskar</h4>
                                        <h5 style="color:#d19c1d;margin-top:-5px;margin-bottom:12px;">Trainer (Dance, Zumba & Yoga)</h5>
                                        <p>
                                            Certified Zumba Trainer and Certified Yoga Trainer holding official Zumba License (2019) and Yoga License (2020). Passionate about empowering fitness through high-energy movement and mindful yoga practices.
                                        </p>
                                        <a href="#"><i class="icon-facebook"></i></a><a href="#"> <i
                                                class="icon-twitter"></i></a><a href="#"> <i
                                                class="icon-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-third  valign-top clearfix" style="padding:0 1%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_image">
                                    <div class="image_frame image_item scale-with-grid no_border">
                                        <div class="image_wrapper">
                                            <a href="{{ route('about') }}">
                                                <div class="mask"></div><img class="scale-with-grid" alt="Jayant Gudadhe"
                                                    src="{{ asset('assets/images/Jayant_Gudadhe.png') }}">
                                            </a>
                                            <div class="image_links">
                                                <a href="{{ route('about') }}" class="link"><i class="icon-link"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix"
                                        style="background-color:#f8f8f8;padding:30px 20px;">
                                        <h4>Jayant Gudadhe</h4>
                                        <h5 style="color:#d19c1d;margin-top:-5px;margin-bottom:12px;">Meditation</h5>
                                        <p>
                                            Meditation guide at Tapas Yoga Studio, helping students cultivate deep mental stillness, inner clarity, and emotional resilience through mindful meditation and conscious breathwork techniques.
                                        </p>
                                        <a href="#"><i class="icon-facebook"></i></a><a href="#"> <i
                                                class="icon-twitter"></i></a><a href="#"> <i
                                                class="icon-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix">
                                        <hr class="no_line" style="margin: 0 auto 40px;">
                                        <h5><a style="color:#fff;" href="{{ route('contact') }}">Learn more about us</a>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section  no-margin-v" style="padding-top:125px;padding-bottom:100px;">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column two-third column_column">
                                    <div class="column_attr clearfix">
                                        <h3>Opinions about us</h3>
                                        <hr class="no_line" style="margin: 0 auto 50px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-third  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column five-sixth column_image">
                                    <div class="image_frame image_item no_link scale-with-grid no_border">
                                        <div class="image_wrapper"><img class="scale-with-grid"
                                                src="{{ asset('assets/images/richa_sharma.png') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="column mcb-column one column_divider">
                                    <hr class="no_line" style="margin: 0 auto 25px;">
                                </div>
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix"
                                        style="background-image:url('{{ asset('assets/images/quites.png') }}');background-repeat:no-repeat;background-position:left top;padding:20px 20px;">
                                        <p class="big">
                                            Joining Tapas Yoga Studio has been a transformative experience for
                                            me. The instructors are incredibly knowledgeable and supportive,
                                            creating a welcoming environment for all levels. I've noticed a
                                            significant improvement in my flexibility, strength, and overall
                                            well-being since starting classes here...
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p class="themecolor">
                                            <i class="icon-user"></i> Richa Sharma
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-third  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column five-sixth column_image">
                                    <div class="image_frame image_item no_link scale-with-grid no_border">
                                        <div class="image_wrapper"><img class="scale-with-grid"
                                                src="{{ asset('assets/images/ankita_raut.png') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="column mcb-column one column_divider">
                                    <hr class="no_line" style="margin: 0 auto 25px;">
                                </div>
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix"
                                        style="background-image:url('{{ asset('assets/images/quites.png') }}');background-repeat:no-repeat;background-position:left top;padding:20px 20px;">
                                        <p class="big">
                                            I've tried various yoga studios in the past, but none compare to
                                            Tapas Yoga Studio. The variety of classes offered, from gentle flow
                                            to power yoga, ensures there's something for everyone. The studio's
                                            serene ambiance and skilled instructors make each session a
                                            rejuvenating experience...
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p class="themecolor">
                                            <i class="icon-user"></i> Ankita Raut
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-third  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column five-sixth column_image">
                                    <div class="image_frame image_item no_link scale-with-grid no_border">
                                        <div class="image_wrapper"><img class="scale-with-grid"
                                                src="{{ asset('assets/images/saurabh_wakde.png') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="column mcb-column one column_divider">
                                    <hr class="no_line" style="margin: 0 auto 25px;">
                                </div>
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix"
                                        style="background-image:url('{{ asset('assets/images/quites.png') }}');background-repeat:no-repeat;background-position:left top;padding:20px 20px;">
                                        <p class="big">
                                            As a beginner, I was hesitant to try yoga, but Tapas Yoga Studio
                                            made me feel comfortable from day one. The instructors are patient
                                            and attentive, providing personalized guidance to help me progress
                                            at my own pace. I've grown to love yoga and appreciate the positive
                                            impact it has had on my life...
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p class="themecolor">
                                            <i class="icon-user"></i> Saurabh Wakde
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section  equal-height-wrap highlight-left bg-cover"
                    style="padding-top:100px;padding-bottom:150px;background-image:url('{{ asset('assets/images/yoga3-green-bg.jpg') }}');background-repeat:no-repeat;background-position:center;background-attachment:fixed;background-size:cover;-webkit-background-size:cover">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap  two-fifth  valign-middle clearfix" style="padding:40px 2%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column four-fifth column_column">
                                    <div class="column_attr clearfix">
                                        <h3>Free happy
                                            <br> hours for
                                            <br> new people
                                        </h3>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p>
                                            Embarking on a new fitness journey can be daunting. That's why we
                                            offer complimentary happy hours to our newcomers, creating a joyful
                                            and supportive start. Join us as we guide you through empowering
                                            workouts and a welcoming community.
                                        </p>
                                    </div>
                                </div>
                                <div class="column mcb-column one column_button">
                                    <a class="button  button_size_2 button_dark button_js"
                                        href="{{ route('pricing') }}"><span class="button_label"><strong>View more
                                                details</strong></span></a>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-second  valign-middle clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_image yoga3-shadow">
                                    <div class="image_frame image_item no_link scale-with-grid no_border">
                                        <div class="image_wrapper"><img class="scale-with-grid"
                                                src="{{ asset('assets/images/vanishka_ Kulkarni.jpg') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section bg-cover"
                    style="padding-top:0px;padding-bottom:125px;background-image:url('{{ asset('assets/images/bottom-section-bg.jpg') }}');background-repeat:no-repeat;background-position:center bottom;">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top move-up clearfix" style="margin-top:-75px"
                            data-mobile="no-up">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_image">
                                    <div class="image_frame image_item no_link scale-with-grid aligncenter no_border"
                                        style="margin-bottom:30px;">
                                        <div class="image_wrapper"><img class="scale-with-grid"
                                                src="{{ asset('assets/images/decor.png') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one-sixth column_placeholder">
                                    <div class="placeholder">
                                        &nbsp;
                                    </div>
                                </div>
                                <div class="column mcb-column two-third column_column">
                                    <div class="column_attr clearfix align_center">
                                        <h2>Join us today and get your
                                            <br> free hour training
                                        </h2>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                        <p>
                                            Experience a complimentary hour of training with Tapas Yoga today.
                                            Trust us to understand your unique fitness journey like no one else
                                            can. Join us for personalized guidance and support!
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 20px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one  valign-top clearfix cta-buttons-row">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one-second column_column">
                                    <div class="column_attr clearfix align_right mobile_align_center">
                                        <a class="button  button_size_2 button_js" href="{{ route('contact') }}"
                                            style="background-color:#d5e8e0!important;color:#17543e;"><span
                                                class="button_label">View more details</span></a>
                                    </div>
                                </div>
                                <div class="column mcb-column one-second column_column">
                                    <div class="column_attr clearfix align_left mobile_align_center">
                                        <a class="button  button_size_2 button_dark button_js"
                                            href="{{ route('contact') }}"><span class="button_label">View more
                                                details</span></a>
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

@push('scripts')
    <script src="{{ asset('plugins/rs-plugin-5.3.1/js/jquery.themepunch.tools.min.js') }}"></script>
    <script src="{{ asset('plugins/rs-plugin-5.3.1/js/jquery.themepunch.revolution.min.js') }}"></script>

    <script src="{{ asset('plugins/rs-plugin-5.3.1/js/extensions/revolution.extension.video.min.js') }}"></script>
    <script src="{{ asset('plugins/rs-plugin-5.3.1/js/extensions/revolution.extension.slideanims.min.js') }}"></script>
    <script src="{{ asset('plugins/rs-plugin-5.3.1/js/extensions/revolution.extension.actions.min.js') }}"></script>
    <script src="{{ asset('plugins/rs-plugin-5.3.1/js/extensions/revolution.extension.layeranimation.min.js') }}"></script>
    <script src="{{ asset('plugins/rs-plugin-5.3.1/js/extensions/revolution.extension.kenburn.min.js') }}"></script>
    <script src="{{ asset('plugins/rs-plugin-5.3.1/js/extensions/revolution.extension.navigation.min.js') }}"></script>
    <script src="{{ asset('plugins/rs-plugin-5.3.1/js/extensions/revolution.extension.migration.min.js') }}"></script>
    <script src="{{ asset('plugins/rs-plugin-5.3.1/js/extensions/revolution.extension.parallax.min.js') }}"></script>

    <script>
        var revapi1, tpj;
        (function () {
            if (!/loaded|interactive|complete/.test(document.readyState))
                document.addEventListener("DOMContentLoaded", onLoad);
            else
                onLoad();
            function onLoad() {
                if (tpj === undefined) {
                    tpj = jQuery;
                    if ("off" == "on")
                        tpj.noConflict();
                }
                if (tpj("#rev_slider_1_1").revolution == undefined) {
                    revslider_showDoubleJqueryError("#rev_slider_1_1");
                } else {
                    revapi1 = tpj("#rev_slider_1_1").show().revolution({
                        sliderType: "standard",
                        sliderLayout: "auto",
                        dottedOverlay: "none",
                        delay: 3000,
                        navigation: {
                            onHoverStop: "off",
                        },
                        visibilityLevels: [1240, 1024, 778, 480],
                        gridwidth: 1240,
                        gridheight: 768,
                        lazyType: "none",
                        shadow: 0,
                        spinner: "spinner2",
                        stopLoop: "off",
                        stopAfterLoops: -1,
                        stopAtSlide: -1,
                        shuffle: "off",
                        autoHeight: "off",
                        disableProgressBar: "on",
                        hideThumbsOnMobile: "off",
                        hideSliderAtLimit: 0,
                        hideCaptionAtLimit: 0,
                        hideAllCaptionAtLilmit: 0,
                        debugMode: false,
                        fallbacks: {
                            simplifyAll: "off",
                            nextSlideOnWindowFocus: "off",
                            disableFocusListener: false,
                        }
                    });
                };
            };
        }());
    </script>
@endpush

@extends('layouts.app')

@section('title', 'Tapas Yoga :: FAQ')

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
                                        <h2>Frequently Ask Question</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section mcb-section  no-margin-h no-margin-v equal-height" style="padding-top:40px;padding-bottom:80px;background-repeat:no-repeat;background-position:center top;">
                    <div class="section_wrapper mcb-section-inner">

                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="col-12 column_faq">
                                <div class="faq">
                                    <h4 class="title"><span id="faq1">FAQ</span></h4>
                                    <div class="mfn-acc faq_wrapper open1st">
                                        <div class="question">
                                            <div class="title"> <span class="num">1.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>What is yoga? </div>
                                            <div class="answer"> Yoga is a holistic practice originating from ancient India that combines physical postures (asanas), breath control (pranayama), meditation, and ethical principles to promote overall well-being.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">2.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i> What are the benefits of practicing yoga?</div>
                                            <div class="answer"> Yoga offers numerous benefits, including increased flexibility, strength, and balance, reduced stress and anxiety, improved posture and body awareness, enhanced focus and concentration, and a sense of inner peace and harmony.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">3.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Do I need to be flexible to do yoga? </div>
                                            <div class="answer"> No, you don't need to be flexible to start practicing yoga. Yoga is accessible to people of all ages and fitness levels. Regular practice gradually improves flexibility along with other physical and mental aspects. </div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">4.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>What equipment do I need for yoga?</div>
                                            <div class="answer">You can practice yoga with minimal equipment. A yoga mat is helpful for cushioning and grip during poses. Comfortable clothing that allows freedom of movement is also recommended. Depending on your practice, props like blocks, straps, and blankets may be used to support certain poses.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">5.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>How often should I practice yoga?</div>
                                            <div class="answer">The frequency of practice depends on your goals and schedule. For general well-being, 2-3 sessions per week can be beneficial. However, consistency is key, so find a schedule that works for you and stick to it.</div>
                                        </div>

                                        <div class="question">
                                            <div class="title"> <span class="num">6.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>What types of yoga are there?</div>
                                            <div class="answer">There are various styles of yoga, ranging from gentle and meditative to dynamic and physically challenging. Some popular styles include Hatha, Vinyasa, Ashtanga, Kundalini, Yin, and Restorative yoga. Explore different styles to find what suits your preferences and goals.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">7.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Can I do yoga if I have injuries or health conditions?</div>
                                            <div class="answer">It's important to consult your healthcare provider before starting yoga, especially if you have any medical conditions or injuries. Many yoga classes offer modifications and variations to accommodate different needs, and a skilled instructor can guide you safely.</div>
                                        </div>

                                        <div class="question">
                                            <div class="title"> <span class="num">8.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Is yoga only about physical postures?</div>
                                            <div class="answer">While physical postures (asanas) are a significant aspect of yoga, the practice also includes breathwork (pranayama), meditation, relaxation techniques, and ethical principles (such as kindness, truthfulness, and non-harming) that promote a balanced and mindful lifestyle.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">9.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Can yoga help with stress and anxiety?</div>
                                            <div class="answer">Yes, yoga is known for its stress-relieving benefits. Mindful movement, deep breathing, and relaxation techniques practiced in yoga can reduce stress hormones, calm the mind, and improve overall mental well-being.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">10.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>How do I get started with yoga?</div>
                                            <div class="answer">To begin, find a beginner-friendly class or online tutorial. Start with simple poses, focus on breathing, and gradually build your practice. Listen to your body, be patient with yourself, and enjoy the journey of self-discovery and wellness through yoga.</div>
                                        </div>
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

            </div>
        </div>
    </div>
@endsection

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
                                            <div class="title"> <span class="num">1.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Do I need prior experience to join? </div>
                                            <div class="answer"> No. All our classes welcome beginners, and instructors guide you step by step.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">2.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i> What should I wear and bring?</div>
                                            <div class="answer"> Comfortable, flexible clothing, a water bottle, and a small towel. Please bring your own yoga mat if you have one.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">3.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Can I try a class before enrolling? </div>
                                            <div class="answer"> Yes. We offer a trial class so you can experience it first.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">4.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Are classes suitable for all ages?</div>
                                            <div class="answer"> Yes, though some sessions suit specific age groups or levels. Please tell us about your age and needs, and we'll recommend the right batch.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">5.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>I have a medical condition or injury. Can I still join?</div>
                                            <div class="answer">Often yes, but please consult your doctor first and inform your instructor before the class so that they can guide you safely.</div>
                                        </div>

                                        <div class="question">
                                            <div class="title"> <span class="num">6.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>How do I book a class or make payments?</div>
                                            <div class="answer">Contact us by phone, WhatsApp or the website form.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">7.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Which type of yoga is best for beginners?</div>
                                            <div class="answer">Beginner or gentle Hatha yoga is a good start, building a strong foundation in posture and breathing.</div>
                                        </div>

                                        <div class="question">
                                            <div class="title"> <span class="num">8.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Will yoga help with weight loss or flexibility?</div>
                                            <div class="answer">Regular practice improves flexibility, strength and body awareness and can support weight management alongside a healthy lifestyle. Results vary from person to person.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">9.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Is yoga safe for seniors or those with back problems?</div>
                                            <div class="answer">Gentle and therapeutic classes are suitable, with appropriate modifications. Please consult your doctor and inform the instructor.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">10.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>I have two left feet. Will I be able to follow?</div>
                                            <div class="answer"> Absolutely! The routines are simple, and nobody is judged. Everyone dances at their own level.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">11.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Is Zumba good for weight loss?</div>
                                            <div class="answer"> It's an effective cardio workout that burns calories, and combined with a balanced diet it supports weight management.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">12.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Is Zumba too intense for beginners?</div>
                                            <div class="answer"> No. You can adjust the intensity to your own pace.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">13.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>I can't sit still or quiet my mind. Is meditation for me?</div>
                                            <div class="answer"> Yes. That's exactly why people begin meditating. Our guided sessions help you build focus gradually.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">14.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>How long before I see benefits?</div>
                                            <div class="answer">Many people feel calmer after a few sessions, though the deeper benefits come with regular practice.</div>
                                        </div>
                                        <div class="question">
                                            <div class="title"> <span class="num">15.</span><i class="icon-plus acc-icon-plus"></i><i class="icon-minus acc-icon-minus"></i>Is meditation religious?</div>
                                            <div class="answer">Our sessions are secular and focus on mindfulness, breathing and relaxation. Anyone of any belief or background is welcome.</div>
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

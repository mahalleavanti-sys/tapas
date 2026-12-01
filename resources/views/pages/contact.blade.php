@extends('layouts.app')

@section('title', 'Tapas Yoga :: Contact Us')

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
                                        <h2>Contact with us
                                            <br> Call and ask for more
                                            <br> +91 8830974594
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section" style="padding-top:0px;padding-bottom:0px;">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one-third  valign-top clearfix" style="padding:0 1%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column five-sixth column_column">
                                    <div class="column_attr clearfix">
                                        <h4>Opening hours</h4>
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <p>
                                            Find your Zen with us! Open daily from 7 AM to 9 PM. Join for a
                                            rejuvenating yoga experience.
                                        </p>
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <div class="opening_hours"
                                            style="background-image:url(http://image_url/);">
                                            <div class="opening_hours_wrapper">
                                                <ul style="margin-left:0;">
                                                    <li>
                                                        <label>Monday - Friday</label><span>8<sup>00</sup> -
                                                            16<sup>00</sup></span>
                                                    </li>
                                                    <li>
                                                        <label>Saturday</label><span>8<sup>00</sup> -
                                                            15<sup>00</sup></span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-third  valign-top clearfix" style="padding:0 1%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column five-sixth column_column">
                                    <div class="column_attr clearfix">
                                        <h4>Contact with us</h4>
                                        <p>
                                            Have questions or want to book a session?
                                            <br />Reach out to us at.
                                            <br> +91 8830974594 OR <a
                                                href="mailto:tapascenterindia@gmail.com">tapascenterindia@gmail.com </a><br> We're here
                                            for you.
                                        </p>

                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <a href="#" class="icon_bar  icon_bar_twitter icon_bar_small"><span
                                                class="t"><i class="icon-twitter"></i></span><span class="b"><i
                                                    class="icon-twitter"></i></span></a><a href="#"
                                            class="icon_bar  icon_bar_vimeo icon_bar_small"><span class="t"><i
                                                    class="icon-vimeo"></i></span><span class="b"><i
                                                    class="icon-vimeo"></i></span></a>
                                        <a href="#" class="icon_bar  icon_bar_youtube icon_bar_small"><span
                                                class="t"><i class="icon-play"></i></span><span class="b"><i
                                                    class="icon-play"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one-third  valign-top clearfix" style="padding:0 1%">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column five-sixth column_column">
                                    <div class="column_attr clearfix">
                                        <h4>Have Questions</h4>
                                        <hr class="no_line" style="margin: 0 auto 10px;">
                                        <p>
                                            Got questions? We're here to help! Contact us at +91 8830974594 or
                                            <a href="mailto:tapascenterindia@gmail.com">tapascenterindia@gmail.com </a> for all your
                                            inquiries.
                                        </p>
                                        <p>
                                            <a href="tel:+918830974594"><b>+91 8830974594</b></a>
                                            <br>
                                            <a
                                                href="mailto:tapascenterindia@gmail.com"><b><span>tapascenterindia@gmail.com</span></b></a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section" style="padding-top:50px;padding-bottom:50px;">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_column">
                                    <div class="column_attr clearfix align_center">
                                        <h3>Send us a message</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one-fifth column_placeholder">
                                    <div class="placeholder">
                                        &nbsp;
                                    </div>
                                </div>
                                <div class="column mcb-column three-fifth column_column">
                                    <div class="column_attr clearfix">
                                        <div id="contactWrapper">
                                            <form id="contactform">
                                                <!-- One Second (1/2) Column -->
                                                <div class="column one-second">
                                                    <input placeholder="Your name" type="text" name="name"
                                                        id="name" size="40" aria-required="true"
                                                        aria-invalid="false" />
                                                </div>
                                                <!-- One Second (1/2) Column -->
                                                <div class="column one-second">
                                                    <input placeholder="Your e-mail" type="email" name="email"
                                                        id="email" size="40" aria-required="true"
                                                        aria-invalid="false" />
                                                </div>
                                                <div class="column one">
                                                    <input placeholder="Subject" type="text" name="subject"
                                                        id="subject" size="40" aria-invalid="false" />
                                                </div>
                                                <div class="column one">
                                                    <textarea placeholder="Message" name="body" id="body"
                                                        style="width:100%;" rows="10"
                                                        aria-invalid="false"></textarea>
                                                </div>
                                                <div class="column one">
                                                    <input type="button" value="Send A Message" id="submit"
                                                        onClick="return check_values();">
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section mcb-section  no-margin-h no-margin-v full-width"
                    style="padding-top:0px;padding-bottom:0px;">
                    <div class="section_wrapper mcb-section-inner">
                        <div class="wrap mcb-wrap one  valign-top clearfix">
                            <div class="mcb-wrap-inner">
                                <div class="column mcb-column one column_map">
                                    <div class="google-map-wrapper no_border">
                                        <div class="google-map" id="google-map-area-5d0b413930425"
                                            style="width:100%; height:500px;">
                                           <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4581.002213498666!2d79.06350867597057!3d21.073731486231427!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd4bf7f336e0a13%3A0x44f6d37cf2cffa29!2sNONSTOP!5e1!3m2!1sen!2sin!4v1796105999896!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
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

@push('scripts')
    <script src="{{ asset('assets/js/email.js') }}"></script>
@endpush

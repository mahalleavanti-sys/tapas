<footer id="Footer" class="clearfix">
    <div class="widgets_wrapper">
        <div class="container">
            <div class="column one">
                <aside class="widget_text widget widget_custom_html">
                    <div class="textwidget custom-html-widget">
                        <div style="text-align:center;">
                            <img src="{{ asset('assets/images/tapas_yoga_logo.png') }}" style="max-height: 90px; width: auto;"
                                alt="Tapas Yoga">
                            <hr class="no_line" style="margin: 0 auto 20px;">
                            @if (request()->routeIs('home'))
                                <h6> Join us today and get your free hour training.
                                    <br>Call now <a href="tel:+918830974594">+91 8830974594</a> | <a
                                        href="mailto:tapascenterindia@gmail.com">tapascenterindia@gmail.com</a>
                                </h6>
                            @else
                                <h6> Have questions or want to book a session? Reach out to us at.
                                    <br> +91 8830974594 OR <a href="mailto:tapascenterindia@gmail.com">tapascenterindia@gmail.com </a>
                                    We're here for you.
                                </h6>
                            @endif
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
    <div class="footer_copy">
        <div class="container">
            <div class="column one">
                <a id="back_to_top" class="button button_js" href><i class="icon-up-open-big"></i></a>
                <div class="copyright">
                    &copy; 2026 Tapas Yoga Studio.
                </div>
            </div>
        </div>
    </div>
</footer>

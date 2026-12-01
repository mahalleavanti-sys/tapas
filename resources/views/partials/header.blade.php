<div id="Header_wrapper">
    <header id="Header">
        <div id="Top_bar">
            <div class="container">
                <div class="column one">
                    <div class="top_bar_left clearfix">
                        <div class="logo">
                            <a id="logo" href="{{ route('home') }}" title="Tapas Yoga" data-height="60"
                                data-padding="15"><img class="logo-main scale-with-grid"
                                    src="{{ asset('assets/images/tapas_yoga_logo.png') }}"
                                    data-retina="{{ asset('assets/images/tapas_yoga_logo.png') }}" data-height="78"><img
                                    class="logo-sticky scale-with-grid"
                                    src="{{ asset('assets/images/tapas_yoga_logo.png') }}"
                                    data-retina="{{ asset('assets/images/tapas_yoga_logo.png') }}" data-height="78"><img
                                    class="logo-mobile scale-with-grid"
                                    src="{{ asset('assets/images/tapas_yoga_logo.png') }}"
                                    data-retina="{{ asset('assets/images/tapas_yoga_logo.png') }}" data-height="78"><img
                                    class="logo-mobile-sticky scale-with-grid"
                                    src="{{ asset('assets/images/tapas_yoga_logo.png') }}"
                                    data-retina="{{ asset('assets/images/tapas_yoga_logo.png') }}" data-height="78"></a>
                        </div>
                        <div class="menu_wrapper">
                            <nav id="menu">
                                <ul id="menu-menu-left" class="menu menu-main menu_left">
                                    <li class="{{ request()->routeIs('home') ? 'current-menu-item page_item current_page_item' : '' }}">
                                        <a href="{{ route('home') }}"><span>HOME</span></a>
                                    </li>
                                    <li class="{{ request()->routeIs('schedule') ? 'current-menu-item' : '' }}">
                                        <a href="{{ route('schedule') }}"><span>SCHEDULE</span></a>
                                    </li>
                                    <li class="{{ request()->routeIs('pricing') ? 'current-menu-item' : '' }}">
                                        <a href="{{ route('pricing') }}"><span>PRICING</span></a>
                                    </li>
                                </ul>
                                <ul id="menu-menu-right" class="menu menu-main menu_right">
                                    <li class="{{ request()->routeIs('about') ? 'current-menu-item' : '' }}">
                                        <a href="{{ route('about') }}"><span>ABOUT</span></a>
                                    </li>
                                    <li class="{{ request()->routeIs('blog', 'blog.show') ? 'current-menu-item' : '' }}">
                                        <a href="{{ route('blog') }}"><span>BLOG</span></a>
                                    </li>
                                    <li class="{{ request()->routeIs('faq') ? 'current-menu-item' : '' }}">
                                        <a href="{{ route('faq') }}"><span>FAQ</span></a>
                                    </li>
                                    <li class="{{ request()->routeIs('contact') ? 'current-menu-item' : '' }}">
                                        <a href="{{ route('contact') }}"><span>CONTACT</span></a>
                                    </li>
                                </ul>
                            </nav><a class="responsive-menu-toggle" href="#"><i class="icon-menu-fine"></i></a>
                        </div>
                        <div class="secondary_menu_wrapper">
                            <nav id="secondary-menu" class="menu-menu-right-container">
                                <ul id="menu-menu-right-1" class="secondary-menu">
                                    <li class="{{ request()->routeIs('about') ? 'current-menu-item' : '' }}">
                                        <a href="{{ route('about') }}">ABOUT</a>
                                    </li>
                                    <li class="{{ request()->routeIs('contact') ? 'current-menu-item' : '' }}">
                                        <a href="{{ route('contact') }}">CONTACT</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        @yield('hero_slider')
    </header>
</div>

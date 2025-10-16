<footer class="footer footer-custom">
    {{-- @php
        $contactInfoArr = $contactInfoArr->toArray();
    @endphp --}}
    <div class="footer-first">
        <div class="container">
            <div class="row">
                <div class="col-md-3 footer-contact-div">
                    <h4>@lang('english.CONTACT_US')</h4>
                    <ul>
                        {{-- @foreach (explode(',', $item->phone) as $phone)
                                <i class="fa fa-phone" aria-hidden="true"></i>
                                <a href="tel:{{ $phone }}">{{ $phone }}</a>
                                <br>
                            @endforeach --}}
                        <div class="row footer-contact">
                            <div class="col-md-3">@lang('english.CONTACT')
                                <span class="collon-mob"> :</span>
                            </div>
                            <div class="col-md-1 collon">:</div>
                            <div class="col-md-7 footer-contact-spacing">{{ $contactInfo->phone ?? '' }}</div>
                        </div>
                        <div class="row footer-contact">
                            <div class="col-md-3">@lang('english.EMAIL')
                                <span class="collon-mob"> :</span>
                            </div>
                            <div class="col-md-1 collon">:</div>
                            <div class="col-md-7">{{ $contactInfo->email ?? '' }}</div>
                        </div>
                        <div class="row footer-contact">
                            <div class="col-md-3">@lang('english.LOCATION')
                                <span class="collon-mob"> :</span>
                            </div>
                            <div class="col-md-1 collon">:</div>
                            <div class="col-md-7">
                                {{ $contactInfo->address ?? '' }}
                            </div>
                        </div>
                        {{-- <span>@lang('english.HOTLINE'): {{ $item->hotline ?? '' }}</span>
                            <br>
                            <span>@lang('english.EMAIL'): {{ $item->email ?? '' }}</span>
                            <br>
                            <span>@lang('english.LOCATION'): {{ $item->address ?? '' }}</span> --}}
                    </ul>
                </div>
                <div class="col-md-3 footer-menu-privacy">
                    <h4>@lang('english.RESOURCES')</h4>
                    <ul class="footer-list-items">
                        @if (!$resourcesArr->isEmpty())

                            {{-- <?php
                            dd($resourcesArr);

                            ?> --}}

                            @foreach ($resourcesArr as $target)
                                @if (!empty($target->attach_file))
                                    {{ Form::open(['url' => 'homeResources/download', 'class' => 'download-file-form']) }}
                                    {{ Form::hidden('_method', 'POST') }}

                                    <?php
                                    $original = '';
                                    if (!empty($target->attach_file)) {
                                        $original = $target->attach_original ?? '';
                                    }
                                    ?>
                                    <li class="menu-item">
                                        <a class="download-attachment tooltips link-term policy-footer"
                                            title="{{ $original }}" data-id="{{ $target->id }}"
                                            data-original="{{ $target->attach_original }}">
                                            {!! $target->title ?? '' !!}</a>
                                    </li>

                                    {{ Form::close() }}
                                @endif
                            @endforeach
                        @endif

                        {{-- @if (!$importantLinksArr->isEmpty())
                            @foreach ($importantLinksArr as $data)
                                <li class="menu-item">
                                    <a href="{{ $data->url ?? '#' }}" target="_blank" class="link-term policy-footer">
                                        {!! $data->title ?? '' !!}</a>
                                </li>
                            @endforeach
                        @endif --}}
                    </ul>
                </div>
                <div class="col-md-3 important-links">
                    <h4>@lang('bangla.IMPORTANT_LINKS')ssccsc</h4>
                    <ul class="footer-list-items">
                        <?php
                        echo '<pre>';print_r($importantLinksArr);exit;
                        ?>
                        @if (!$importantLinksArr->isEmpty())
                            @foreach ($importantLinksArr as $data)
                                {{-- <li class="menu-item"> --}}
                                @if (!empty($data->icon))
                                    <img width="14" height="14" class="important-links-img"
                                        src="{{ URL::to('/') }}/public/uploads/importantLinks/icon/{{ $data->icon }}"
                                        alt="{{ $data->icon }}">
                                @endif
                                <a href="{{ $data->url ?? '#' }}" class="important-links-title" target="_blank" class="link-term policy-footer">
                                   Hello {!! $data->title ?? '' !!}</a>
                                    <br/>
                                {{-- </li> --}}
                            @endforeach
                        @endif
                    </ul>
                </div>

                <div class="col-md-3 social-network">
                    <h4>@lang('english.FOLLOW_US')</h4>
                    <ul>
                        <li>
                            @if (!empty($socialLinksArr))
                                @foreach ($socialLinksArr as $socialLinks)
                                    <a href="{{ $socialLinks->url ?? '#' }}" class="link-to-item"
                                        title="{{ $socialLinks->title }}" target="_blank">
                                        <i class="{{ $socialLinks->icon ?? '' }}"></i>
                                    </a>
                                @endforeach
                            @endif
                        </li>
                        <div class="privacy-div">
                            <a href="{{ url('footer-menu/' . $footerMenuArr->slug) }}" class="link-to-item faq"
                                title="{!! $footerMenuArr->title ?? '' !!}">
                                <i class="fa fa-shield"></i> {!! $footerMenuArr->title ?? '' !!}</a>
                        </div>
                        <div class="faq-div">
                            <a href="{{ url('faq-us') }}" class="link-to-item faq" title="FAQ">
                                <i class="fa fa-question-circle"></i> @lang('english.FAQ')</a>
                        </div>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-last">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    Copyright © {!! date('Y') !!}
                    <span class="bold"><a class="bold" target="_blank" href="    {{ !empty($contactInfo->website) ? $contactInfo->website : '#'  }}">@lang('english.PROJECT_SHORT_TITLE')</a></span>
                </div>
                <div class="col-md-6 powered-by-div">
                    @lang('english.POWERED_BY')
                    <a class="bold" target="_blank" href="http://www.swapnoloke.com">@lang('english.SWAPNOLOKE')</a>
                </div>
            </div>
        </div>
    </div>

</footer><!-- End .footer -->


</div><!-- End .page-wrapper -->


<nav id="menu">
    {{-- <a class="navbar-brand" href="#"></a>
    <button class="navbar-toggle" type="button" data-toggle="collapse"
        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
    </button> --}}

    <ul>
        <?php
        $parentItem = 'parent-item ';
        foreach ($globalparameterArr['menuArr'] as $menu):
            if ($menu['menu_bar'] == '1') {
                $liClass = 'level1';
            }
            $aClass = '';
            $caret = '';
            $menuIcon = '';
            if (array_key_exists('child', $menu)) {
                if (sizeof($menu['child']) > 0) {
                    //print_r($menu['child']);
                    //$liClass = 'dropdown';
                    //$aClass = 'dropdown-toggle';
                    //$caret = '<b class="caret"></b>';
                }
            }
            $activeClass = Request::url() == $menu['target_url'] ? 'active' : '';

            if (!empty($menu['icon'])) {
                //$menuIcon = '<span class="menu-icon"><i class="' . $menu['icon'] . '"></i></span>';
            }
            if ($menu['menu_bar'] == '1') {
                $selected = '';
                if (Str::contains(request()->fullUrl(), $menu['target_url'])) {
                    $selected = 'Selected';
                }
                echo "<li class=$selected><a href=" . $menu['target_url'] . '>' . $menuIcon . $menu['title'] . ' ' . $caret . '</a>';
            }
            if (array_key_exists('child', $menu)):
                if (!empty($menu['child'])) {
                    echo '<ul>';
                    foreach ($menu['child'] as $child_menu):
                        $activeClass = Request::url() == $child_menu['target_url'] ? 'class="active-child" data-parent-id="' . $child_menu['parent_id'] . '"' : '';
                        if ($child_menu['open_new_tab'] == 1) {
                            $selected = '';
                            if (Str::contains(request()->fullUrl(), $child_menu['target_url'])) {
                                $selected = 'Selected';
                            }
                            echo "<li class=$selected><a href='{$child_menu['target_url']}' {$activeClass} target='_blank'>{$child_menu['title']}</a>";
                        } else {
                            $selected = '';
                            if (Str::contains(request()->fullUrl(), $child_menu['target_url'])) {
                                $selected = 'Selected';
                            }
                            echo "<li class=$selected><a href='{$child_menu['target_url']}' {$activeClass}>{$child_menu['title']}</a>";
                        }
                        if (array_key_exists('child', $child_menu)):
                            if (!empty($child_menu['child'])) {
                                echo '<ul>';
                                foreach ($child_menu['child'] as $child2_menu):
                                    $selected = '';
                                    if (Str::contains(request()->fullUrl(), $child2_menu['target_url'])) {
                                        $selected = 'Selected';
                                    }
                                    echo "<li class=$selected><a href='{$child2_menu['target_url']}'>{$child2_menu['title']}</a>";
                                endforeach;
                                echo '</ul>';
                            }
                        endif;
                    endforeach;
                    echo '</ul>';
                }
            endif;
            echo '</li>';
        endforeach;
        ?>
        <?php
            if (Auth::check()) {
                //If not LoggedIn, No Item will be shown
            ?>
        <!--<li class="level1">
                    <a href="{{ route('logout') }}" onclick="event.preventDefault();
                            document.getElementById('logout-form2').submit();"><span class="menu-icon"></span>
                        {{ trans('english.LOGOUT') }}
                    </a>
                    <form id="logout-form2" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>-->
        <?php
            } else {
            ?>
        <!--<li class="level1">
                    <a class="" id="menu-36" href="{{ URL::to('/') . '/login' }}">{{ trans('english.LOGIN') }}</a>
                </li>-->
        <?php
            }
            ?>

    </ul>
</nav>


<button id="scroll-top" title="Back to Top"><i class="fa fa-arrow-up"></i></button>



<!-- Plugins JS File -->

<script src="{{ asset('public/frontend/assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/jquery.hoverIntent.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/superfish.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/bootstrap-input-spinner.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/jquery.plugin.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/jquery.countdown.min.js') }}"></script>

<!-- Main JS File -->
<!--------Album----------->
<script src="{{ asset('public/css/gallery/js/album.js.download.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/js/owl.carousel.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/picturefill.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lightgallery.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-thumbnail.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-video.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-autoplay.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-zoom.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-hash.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-pager.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/jquery.mousewheel.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/nivo-lightbox.js') }}" type="text/javascript"></script>
<!--gallery-->
<script src="{{ asset('public/frontend/assets/js/main.js') }}"></script>
<script src="{{ asset('public/assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}"
    type="text/javascript"></script>

{{-- lightgallery --}}
<script src="{{ asset('public/frontend/assets/lightGallery-master/dist/lightgallery.umd.js') }}"></script>
<script src="{{ asset('public/frontend/assets/lightGallery-master/dist/plugins/zoom/lg-zoom.umd.js') }}"></script>
<script src="{{ asset('public/frontend/assets/lightGallery-master/dist/plugins/thumbnail/lg-thumbnail.umd.js') }}">
</script>
<script
    src="{{ asset('public/frontend/assets/lightGallery-master/site/assets/js/vendor/jquery.justifiedGallery.js') }}">
</script>

{{-- datatables --}}
<script src="{{ asset('public/frontend/assets/DataTables/DataTables-1.13.3/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/DataTables/DataTables-1.13.3/js/dataTables.bootstrap4.min.js') }}">
</script>

<script src="{{ asset('public/assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript">
</script>



<script type="text/javascript">
    $(document).on('click', '#submitBtn', function(e) {
        var email = $('#email').val();
        $.ajax({
            url: "{{ URL::to('userSubcription') }}",
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                email: email
            },
            beforeSend: function() {
                $('#display').html('');
            },
            success: function(res) {
                $('#success').text('@lang('english.SUCCESSFULLY_SUBSCRIBED')');
                $('#error').text('');
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {} else if (jqXhr.status == 401) {
                    $('#error').text(jqXhr.responseJSON.message);
                    $('#success').text(' ');
                } else {
                    $('#error').text('Error');
                    $('#success').text(' ');
                }

            }
        });
    });

    $(document).on("click", '.download-attachment', function(e) {
        var id = $(this).attr("data-id");
        var attachmentOriginal = $(this).attr("data-original");


        var form = $(this).parents('form');
        $('<input>').attr('type', 'hidden')
            .attr('name', 'id')
            .attr('value', id)
            .appendTo(form);
        $('<input>').attr('type', 'hidden')
            .attr('name', 'attachment_original')
            .attr('value', attachmentOriginal)
            .appendTo(form);
        form.submit();

    });

    $(document).ready(function() {

        $(".active-child").closest("li.parent-item").addClass('active');
        // $('.lightgallery').lightGallery();
        var lightgalleries = document.getElementsByClassName('lightgallery');
        for (let gallery of lightgalleries) {

            lightGallery(gallery, {
                plugins: [lgZoom, lgThumbnail],
                speed: 500,
            });
        }


        for (li of $('nav#menu li[data-mm-child]')) {
            $(li).children().eq(0).attr('href', $(li).children().eq(1).attr('href'))
        }


        /* manually placing closing button */

        // $( ".mm-navbar" ).append( '<a id="mm-menu-close" title="close menu" class="align-center fa fa-close"></a>' );
        // $('#mm-menu-close').click(function() {
        //     $('body').removeClass('mm-wrapper--opened mm-wrapper--position-left');
        //     $('.mm-page.mm-slideout').removeAttr('inert');
        //     $('nav#menu').removeClass('mm-menu--opened');
        //     $('nav#menu').attr('inert', 'true');
        //     $('.mm-wrapper__blocker.mm-blocker.mm-slideout').attr('inert', 'true');
        // });


    });

</script>
@yield('page-script')
</body>

</html>

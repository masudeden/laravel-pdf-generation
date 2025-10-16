<div class="page-footer">
    @php
        $othersInfo = App\Http\Controllers\BackendAutoLoaderController::getOthersInfo();
        $contactInfo = $othersInfo['contactInfo'];
    @endphp
    <div class="row page-footer-inner copyright-block">
        <div class="col-md-6">
            Copyright © {!! date('Y') !!} <span class="bold"><a class="bold" target="_blank"
                    href="    {{ !empty($contactInfo->website) ? $contactInfo->website : '#' }}">@lang('english.PROJECT_SHORT_TITLE')</a></span>
        </div>
        <div class="col-md-6 text-right">
            @lang('english.POWERED_BY')
            <a class="bold" target="_blank" href="http://www.swapnoloke.com">@lang('english.SWAPNOLOKE')</a>
        </div>
    </div>
    <div class="scroll-to-top">
        <i class="icon-arrow-up"></i>
    </div>
</div>

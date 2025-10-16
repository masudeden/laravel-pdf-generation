<div class="page-footer">
    <?php
        $othersInfo = App\Http\Controllers\BackendAutoLoaderController::getOthersInfo();
        $contactInfo = $othersInfo['contactInfo'];
    ?>
    <div class="row page-footer-inner copyright-block">
        <div class="col-md-6">
            Copyright © <?php echo date('Y'); ?> <span class="bold"><a class="bold" target="_blank"
                    href="    <?php echo e(!empty($contactInfo->website) ? $contactInfo->website : '#'); ?>"><?php echo app('translator')->get('english.PROJECT_SHORT_TITLE'); ?></a></span>
        </div>
        <div class="col-md-6 text-right">
            <?php echo app('translator')->get('english.POWERED_BY'); ?>
            <a class="bold" target="_blank" href="http://www.swapnoloke.com"><?php echo app('translator')->get('english.SWAPNOLOKE'); ?></a>
        </div>
    </div>
    <div class="scroll-to-top">
        <i class="icon-arrow-up"></i>
    </div>
</div>
<?php /**PATH /var/www/html/trgms/resources/views/includes/footer.blade.php ENDPATH**/ ?>

     
     <?php $__env->startSection('error'); ?>
            <div class="container">
                <div class="error-404-div text-center">
                    <img class="error-img-404" src="<?php echo e(URL::to('/')); ?>/public/img/404_error_img.png" alt="oops" height="auto" width="auto" />
                    <h1 class="error-title"><?php echo app('translator')->get('english.404_page_not_found'); ?></h1>
                    <p class="error-desc"><?php echo app('translator')->get('english.404_DETAILS'); ?></p>

                    <p>
                        <button type="button" class="btn btn-md purple-studio go-back-btn" onclick="history.back()">
                            <i class="fa fa-arrow-left"></i> <?php echo app('translator')->get('english.CLICK_HERE_TO_GO_BACK'); ?>
                        </button>
                    </p>
                </div>
            </div>
         
       



<?php /**PATH /var/www/html/trgms/resources/views/errors/404.blade.php ENDPATH**/ ?>
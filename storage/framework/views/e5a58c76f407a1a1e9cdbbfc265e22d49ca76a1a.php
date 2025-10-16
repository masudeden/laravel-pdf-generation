<div >
    <table class="table table-bordered table-hover" id="TrainingResultList">
        <thead>
            <tr>
                <th class="vcenter"><?php echo app('translator')->get('english.ID'); ?></th>
                <th class="vcenter"><?php echo app('translator')->get('english.NAME'); ?></th>
                <th class="text-center vcenter"><?php echo app('translator')->get('english.MOBILE_NO'); ?></th>
                <th class="text-center vcenter"><?php echo app('translator')->get('english.NID_NO'); ?></th>
                <th class="text-center vcenter"><?php echo app('translator')->get('english.DATE_OF_BIRTH'); ?></th>
                <th class="text-center vcenter"><?php echo app('translator')->get('english.DISTRICT'); ?></th>
                <th class="text-center vcenter"><?php echo app('translator')->get('english.UPAZILA'); ?></th>
                <th class="text-center vcenter"><?php echo app('translator')->get('english.UNION'); ?></th>
                <th class="text-center vcenter"><?php echo app('translator')->get('english.COMPLETED_TRAINING'); ?></th>
                <th class="text-center vcenter"><?php echo app('translator')->get('english.ACTION'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if(!$targetArr->isEmpty()): ?>
                <?php $__currentLoopData = $targetArr; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $target): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                
                    <tr>
                    
                        <td class="vcenter"><?php echo e($target->member->id); ?></td>
                        <td class="vcenter"><?php echo e($target->member->memberNidInfo->name ?? ''); ?></td>
                        <td class="vcenter"><?php echo e($target->member->mobile_no); ?></td>
                        <td class="vcenter"><?php echo e($target->member->memberNidInfo->nid_no ?? ''); ?></td>
                        <td class="vcenter"><?php echo e($target->member->memberNidInfo->date_of_birth ?? ''); ?></td>
                        <td class="vcenter text-center"><?php echo e($target->member->permanentAddress->district->name ?? 'N/A'); ?></td>
                        <td class="vcenter text-center"><?php echo e($target->member->permanentAddress->upazila->name ?? 'N/A'); ?></td>
                        <td class="vcenter text-center"><?php echo e($target->member->permanentAddress->union->name ?? 'N/A'); ?></td>
                        <td class="vcenter text-center"><?php echo e($target->fullTrainingName); ?></td>
                        <td class="vcenter text-center">
                   
                        <a class='btn btn-success  btn-xs green tooltips ' href="<?php echo e(route('courseCertification.generate',[$target->member->id,'training_year_id'=>request()->training_year_id,'training_id'=>request()->training_id,'phase_id'=>request()->phase_id])); ?>" data-placement="top" data-rel="tooltip" data-original-title="View Certificate" >
                          <i class="fas fa-eye"></i>
                       </a>
                
                     
                
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <tr>
                    <td colspan="15" class="text-center"><?php echo app('translator')->get('english.NO_DATA_FOUND'); ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
        <?php echo Form::close(); ?>

</div>

    <script src="<?php echo e(asset('public/js/custom.js')); ?>" type="text/javascript"></script>

    <script type="text/javascript">
      $(function() {
        $(".tooltips").tooltip();

    });  
    </script>
<?php /**PATH /var/www/html/trgms/resources/views/traineeManagement/course-certification/certified-trainee-list.blade.php ENDPATH**/ ?>
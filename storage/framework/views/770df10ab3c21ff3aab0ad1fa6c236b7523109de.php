


   <?php $__env->startFragment('phase-dropdown'); ?>

      <?php echo e(Form::select('phase_id', $list, false, ['class' => 'form-control dopdownselect', 'id' =>"phaseId"])); ?> 

   <?php echo $__env->stopFragment(); ?>

   <?php $__env->startFragment('session-dropdown'); ?>

     <?php echo e(Form::select('session_id', $list, false, ['class' => 'form-control dopdownselect', 'id' =>"sessionId"])); ?> 

   <?php echo $__env->stopFragment(); ?>

   <?php $__env->startFragment('range-dropdown'); ?>
         <?php echo e(Form::select('range_id', $list, false, ['class' => 'form-control js-source-states', 'id' =>"rangeId"])); ?> 
   
   <?php echo $__env->stopFragment(); ?>

   <?php $__env->startFragment('district-dropdown'); ?>
         <?php echo e(Form::select('district_id', $list, false, ['class' => 'form-control js-source-states', 'id' =>"districtId"])); ?> 
   
   <?php echo $__env->stopFragment(); ?>

   <?php $__env->startFragment('upazila-dropdown'); ?>
         <?php echo e(Form::select('upazila_id', $list, false, ['class' => 'form-control js-source-states', 'id' =>"upazilaId"])); ?> 
   
   <?php echo $__env->stopFragment(); ?>

   <?php $__env->startFragment('union-dropdown'); ?>
         <?php echo e(Form::select('union_id', $list, false, ['class' => 'form-control js-source-states', 'id' =>"unionId"])); ?> 
   
   <?php echo $__env->stopFragment(); ?>

<?php /**PATH /var/www/html/trgms/resources/views/partials/dropdown-view.blade.php ENDPATH**/ ?>
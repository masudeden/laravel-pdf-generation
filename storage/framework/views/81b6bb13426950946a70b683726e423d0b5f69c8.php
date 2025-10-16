
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?php echo app('translator')->get('english.PROJECT_NAME'); ?></title>


  
<style>
  /* --- Fonts --- */
  @page { size: A4 landscape; margin: 0; }
  @font-face{
    font-family: 'SolaimanLipi';
    src: url('file://<?php echo e(public_path('fonts/solaimanlipi.ttf')); ?>') format('truetype');
    font-weight: normal;
    font-style: normal;
    font-display: swap;
  }
   @font-face {
    font-family: 'MonotypeCorsivaBold';
    src: url('file://<?php echo e(public_path('fonts/monotype-corsiva-bold.otf')); ?>') format('opentype');
    font-weight: bold;
    font-style: italic;
    font-display: swap;
  }
html,body{
    font-family: 'SolaimanLipi', sans-serif, 'MonotypeCorsivaBold', cursive;
    margin: 0; padding: 0;
    width: 100%; 
    height: 100%; 
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
    min-height: 100vh;
  }

    
.certificate-bg {
    position: fixed;
    top: 0; left: 0;                          
    width: 100%;                             
    height: 100%;                            
    background: url('file://<?php echo e(public_path('img/svg/TRGMS_Certificate_design_layer.svg')); ?>')
                center center / cover no-repeat;
    z-index: 0;
}

  /* === Full-bleed page === */


 :root {
  --brand-green: #086D38;
}

/* ====== Layout / Text Utilities ====== */
.text-right { text-align: right; }
.text-center { text-align: center; }
.display-flex { display: flex; }
.justify-content-center { justify-content: center; }
.justify-content-space-between { justify-content: space-between; }
.align-items-center { align-items: center; }
.inline-block { display: inline-block !important; }
.v-center { vertical-align: middle; }

/* ====== Spacing ====== */
.padding-5 { padding: 10px; }
.padding-10 { padding: 10px !important; }
.margin-50 { margin: 50px; }
.margin-20 { margin: 20px !important; }
.margin-top-10 { margin-top: 10px; }
.margin-top-20 { margin-top: 20px !important; }
.margin-top-40 { margin-top: 40px; }
.margin-bottom-10 { margin-bottom: 10px !important; }

/* ====== Borders & Radius ====== */
.border { border: 1px solid red; }
.border-red { border: 1px solid red; }
.border-black { border: 1px solid #353535; }
.border-top { border-top: 1px solid #353535; }
.border-radius-1 { border-radius: 1px !important; }
.border-radius-3 { border-radius: 3px !important; }
.border-radius-20 { padding: 10px 20px; border-radius: 30px !important; }
.dot-border5 { border: 2px solid rgb(135,117,167); }

/* ====== Typography ====== */
.text-white { color: #fff !important; }
.bold { font-weight: 700; }
.font-hg { font-size: 23px; }
.certificate-title { color: rgb(4,109,56); font-size: 35px; }
.certificate-content { font-size: 17px; line-height: 17px; }
.certificate-font { font-family: "MonotypeCorsivaBold", sans-serif !important; }
.font-text { font-family: 'SolaimanLipi', sans-serif, 'MonotypeCorsivaBold', cursive; }

/* ====== Elements ====== */
.ribbon {
  background-color: var(--brand-green);
  border-radius: 20px;
  padding: .2rem .8rem;
  color: #fff;
  font-weight: 700;
  display: inline-block;
}

.img-100 { width: 100px; height: 100px; object-fit: cover; }
.div-height { min-height: 36px; height: 35px; }

.certificate-dotted-line {
  border-bottom: 3px dotted rgb(53,53,53);
  min-width: 200px !important;
  display: inline-block;
}

/* ====== Fieldsets ====== */
fieldset {
  padding: 0 10px !important;
  border: 1px solid #9b9ea1 !important;
  border-radius: 5px;
  margin-bottom: 10px;
}
legend {
  padding: 0 !important;
  border: none !important;
  font-size: 16px;
  width: auto !important;
  border-bottom: none !important;
}

/* ====== Layout wrappers ====== */
.content-wrap { position: relative; z-index: 1; }

/* ====== Print optimization ====== */
@media print {
  .margin-50 {
    margin: 0 !important;
    padding: 15mm;
    box-sizing: border-box;
    width: 100%;
    height: 100%;
  }
}
</style>




  
  <?php $isPdf = $isPdf ?? false; ?>
  <?php if (! ($isPdf)): ?>
    
  <?php endif; ?>
</head>
<body> 
<div class="certificate-bg"></div>
<?php
  // —— Compute values (close this block before HTML) ——
  $member   = $traineeInfo->member;
  $nid      = $member->memberNidInfo ?? null;
  $addr     = $member->permanentAddress ?? null;
  $training = $traineeInfo->training ?? null;

  $unionOrWard = $addr->union->name ?? ($addr->ward->name ?? '');
  $corpOrPoura = $addr->cityCorporation->name ?? ($addr->pourashava->name ?? 'N/A');
  $district    = $addr->district->name ?? '';
  $upazila     = $addr->upazila->name ?? '';
  $courseTitle = $training->title ?? '';

  // Use data-URIs when generating PDF
  $photoUrl   = $isPdf ? ($photoData   ?? '') : ($photoUrl   ?? '');
  $govLogoUrl = $isPdf ? ($govLogoData ?? '') : ($govLogoUrl ?? '');
?>

<div class="margin-50 content-wrap">
  
  <div class="display-flex justify-content-space-between" role="region" aria-label="Header">
    <div class="text-left">
      <img src="<?php echo e($photoUrl); ?>" class="img-100" alt="<?php echo app('translator')->get('english.PHOTO'); ?>" decoding="sync" />
    </div>

    <div class="display-flex justify-content-center" aria-hidden="true">
      <img src="<?php echo e($govLogoUrl); ?>" class="img-100" alt="<?php echo app('translator')->get('english.GOVT_LOGO'); ?>" decoding="sync" />
    </div>

    <div>
      <fieldset>
        <legend class="certificate-font"><?php echo app('translator')->get('english.CERTIFICATE_NO'); ?></legend>
        <label><?php echo e(e($certificateNo)); ?></label>
      </fieldset>
    </div>
  </div>

  
  <div class="certificate-font">
    
    <div>
      <div class="text-center certificate-title">
        <span><?php echo app('translator')->get('english.GOVT_NAME_BD'); ?></span>
      </div>
      <div class="text-center certificate-title">
        <span><?php echo app('translator')->get('english.BD_ANSAR_AND_VDP_TITLE'); ?></span>
      </div>
      <div class="text-center margin-top-20 margin-bottom-10">
        <span class="ribbon border border-radius-20 font-hg text-white">
          VDP-TDP <?php echo app('translator')->get('english.TRAINING_CERTIFICATE'); ?>
        </span>
      </div>
    </div>

    <div class="margin-20 certificate-content">
      
      <div class="dot-border5 border-radius-3 padding-10">
        <span class="text-bold"><?php echo app('translator')->get('english.COURSE_NAME'); ?>:</span>
        <span><?php echo e(e($courseTitle)); ?></span>
      </div>

      <div class="margin-top-20">
        <span><?php echo app('translator')->get('english.DESIGNATION'); ?></span>
        <p class="certificate-dotted-line inline-block text-center">VDP Member</p>

        <span><?php echo app('translator')->get('english.NAME'); ?></span>
        <p class="certificate-dotted-line inline-block text-center"><?php echo e(e($nid->name ?? '')); ?></p>
      </div>

      <div class="display-flex align-items-center div-height">
        <span><?php echo app('translator')->get('english.FATHERS'); ?>/<?php echo app('translator')->get('english.HUSBANDS'); ?> <?php echo app('translator')->get('english.NAME'); ?></span>
        <p class="certificate-dotted-line text-center font-text"><?php echo e(e($nid->fathers_name ?? '')); ?></p>

        <span><?php echo app('translator')->get('english.MOTHERS_NAME'); ?></span>
        <p class="certificate-dotted-line text-center font-text"><?php echo e(e($nid->mothers_name ?? '')); ?></p>
      </div>

      <div class="display-flex align-items-center div-height">
        <span><?php echo app('translator')->get('english.UNION'); ?>/<?php echo app('translator')->get('english.WARD'); ?></span>
        <p class="certificate-dotted-line inline-block text-center"><?php echo e(e($unionOrWard)); ?></p>

        <span><?php echo app('translator')->get('english.POST_OFFICE'); ?></span>
        <p class="certificate-dotted-line inline-block text-center font-text"><?php echo e(e($addr->post_office ?? '')); ?></p>

        <span><?php echo app('translator')->get('english.UPAZILA'); ?></span>
        <p class="certificate-dotted-line inline-block text-center"><?php echo e(e($upazila)); ?></p>
      </div>

      <div class="display-flex align-items-center div-height">
        <span><?php echo app('translator')->get('english.CITY_CORPORATION'); ?>/<?php echo app('translator')->get('english.MUNICIPALITY'); ?></span>
        <p class="certificate-dotted-line inline-block text-center"><?php echo e(e($corpOrPoura)); ?></p>

        <span><?php echo app('translator')->get('english.DISTRICT'); ?></span>
        <p class="certificate-dotted-line inline-block text-center"><?php echo e(e($district)); ?></p>
      </div>

      <div class="display-flex align-items-center div-height">
        <span>has successfully completed the course held from</span>
        <p class="certificate-dotted-line inline-block text-center"><?php echo e(e($trainingConfigurationInfo->start_date)); ?></p>
        <span>to</span>
        <p class="certificate-dotted-line inline-block text-center"><?php echo e(e($trainingConfigurationInfo->end_date)); ?></p>
        <span>of</span>
        <p class="certificate-dotted-line inline-block text-center"><?php echo e(e($trainingConfigurationInfo->duration ?? '')); ?></p>
        <span>days</span>
      </div>

      <div class="display-flex align-items-center div-height">
        <span>at</span>
        <p class="certificate-dotted-line inline-block text-center padding-5">-</p>
      </div>
    </div>

    
    <div class="display-flex justify-content-space-between margin-top-40" role="region" aria-label="Signatures">
      <div class="col-md-4">
        <div class="border-top padding-10"><span>Course Adjutant</span></div>
      </div>

      <div class="col-md-4 display-flex justify-content-center">
        <span aria-label="Certificate QR Code">
          <?php echo QrCode::size(90)->eye('circle')->generate(
            "Certificate Number:{$certificateNo}\n".
            "Name:".($nid->name ?? '')."\n".
            "NID:".($nid->nid_no ?? '')."\n".
            "Phone:".($member->mobile_no ?? '')."\n".
            "Course Name: ".$courseTitle
          ); ?>

        </span>
      </div>

      <div class="col-md-4 text-right">
        <div class="padding-10 border-top"><span>Course OIC</span></div>
      </div>
    </div>
  </div>
</div>

</body>
</html>

<?php /**PATH /var/www/html/trgms/resources/views/traineeManagement/course-certification/pdf-certificate.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?php echo app('translator')->get('english.PROJECT_NAME'); ?></title>

  <?php
    // Cache deep property lookups to reduce Blade overhead
    $member = $traineeInfo->member;
    $nid = $member->memberNidInfo ?? null;
    $addr = $member->permanentAddress ?? null;
    $training = $traineeInfo->training ?? null;

    $unionOrWard = $addr->union->name ?? ($addr->ward->name ?? '');
    $corpOrPoura = $addr->cityCorporation->name ?? ($addr->pourashava->name ?? 'N/A');
    $district    = $addr->district->name ?? '';
    $upazila     = $addr->upazila->name ?? '';
    $courseTitle = $training->title ?? '';

    $photoUrl    = 'http://' . env('AVMIS_HOST') . "/avmis/public/storage/{$member->photo}";
    $govLogoUrl  = asset('public/img/svg/bd_govt_logo.svg');

    $certificateNo = sprintf('%s-%06d', $trainingInfo->code, $traineeRank + 1);
  ?>

  <link rel="shortcut icon" href="<?php echo e(asset('public/img/favicon.ico')); ?>" />
  <link href="<?php echo e(asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css')); ?>" rel="stylesheet" type="text/css" media="all" />

  <!-- Resource hints for faster image paint in print view -->
  <link rel="preconnect" href="<?php echo e('http://'.env('AVMIS_HOST')); ?>" crossorigin>
  <link rel="preload" as="image" href="<?php echo e($photoUrl); ?>">
  <link rel="preload" as="image" href="<?php echo e($govLogoUrl); ?>">

  <style>
    /* Keep layout identical; move inline styles to CSS for better parse/paint */
    :root { --brand-green: #086D38; }

    @page { size: A4 landscape; margin: 0; }

    @media print { html, body { height: 100%; } }

    .ribbon {
      background-color: var(--brand-green);
      border-radius: 20px;
      padding: .2rem .8rem;
      color: #fff; font-weight: 700;
      display: inline-block;
    }

    .img-100 { width: 100px; height: 100px; object-fit: cover; }

    /* Remove unused hidden iframe rule to avoid extra style calc */
  </style>
</head>
<body class="certificate-background-div">
  <div class="margin-50">

    
    <div class="display-flex justify-content-space-between">
      <div class="text-left">
        <img src="<?php echo e($photoUrl); ?>" class="img-100" alt="no_image" decoding="sync" />
      </div>

      <div class="display-flex justify-content-center">
        <img src="<?php echo e($govLogoUrl); ?>" class="img-100" alt="no_image" decoding="sync" />
      </div>

      <div>
        <fieldset>
          <legend class="certificate-font"><?php echo app('translator')->get('english.CERTIFICATE_NO'); ?></legend>
          <label><?php echo e($certificateNo); ?></label>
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
        <div class="text-center margin-top-10 margin-bottom-10">
          <span class="ribbon font-hg">VDP-TDP <?php echo app('translator')->get('english.TRAINING_CERTIFICATE'); ?></span>
        </div>
      </div>

 <div class="margin-20 certificate-content">
        
        <div class="dot-border5 border-radius-3 padding-10">
          <span class="text-bold"><?php echo app('translator')->get('english.COURSE_NAME'); ?>:</span>
          <span><?php echo e($courseTitle); ?></span>
        </div>

        <div class="margin-top-20">
          <span><?php echo app('translator')->get('english.DESIGNATION'); ?></span>
          <p class="certificate-dotted-line inline-block text-center">
            <span>VDP Member</span>
        </p>

          <span><?php echo app('translator')->get('english.NAME'); ?></span>
          <p class="certificate-dotted-line inline-block text-center">
            <span><?php echo e($nid->name ?? ''); ?></span>
          </p>
        </div>

        <div class="display-flex align-items-center div-height">
          <span><?php echo app('translator')->get('english.FATHERS'); ?>/<?php echo app('translator')->get('english.HUSBANDS'); ?> <?php echo app('translator')->get('english.NAME'); ?></span>
          <p class="certificate-dotted-line text-center font-text"><span><?php echo e($nid->fathers_name ?? ''); ?></span></p>

          <span><?php echo app('translator')->get('english.MOTHERS_NAME'); ?></span>
          <p class="certificate-dotted-line text-center font-text"><span><?php echo e($nid->mothers_name ?? ''); ?></span></p>
        </div>

        <div class="display-flex align-items-center div-height">
          <span><?php echo app('translator')->get('english.UNION'); ?>/<?php echo app('translator')->get('english.WARD'); ?></span>
          <p class="certificate-dotted-line inline-block text-center"><span><?php echo e($unionOrWard); ?></span></p>

          <span><?php echo app('translator')->get('english.POST_OFFICE'); ?></span>
          <p class="certificate-dotted-line inline-block text-center font-text"><span><?php echo e($addr->post_office ?? ''); ?></span></p>

          <span><?php echo app('translator')->get('english.UPAZILA'); ?></span>
          <p class="certificate-dotted-line inline-block text-center"><span><?php echo e($upazila); ?></span></p>
        </div>

        <div class="display-flex align-items-center div-height">
          <span><?php echo app('translator')->get('english.CITY_CORPORATION'); ?>/<?php echo app('translator')->get('english.MUNICIPALITY'); ?></span>
          <p class="certificate-dotted-line inline-block text-center"><span><?php echo e($corpOrPoura); ?></span></p>

          <span><?php echo app('translator')->get('english.DISTRICT'); ?></span>
          <p class="certificate-dotted-line inline-block text-center"><span><?php echo e($district); ?></span></p>
        </div>

        <div class="display-flex align-items-center div-height">
          <span>has successfully completed the course held from</span>
          <p class="certificate-dotted-line inline-block text-center"><span><?php echo e($trainingConfigurationInfo->start_date); ?></span></p>
          <span>to</span>
          <p class="certificate-dotted-line inline-block text-center"><span><?php echo e($trainingConfigurationInfo->end_date); ?></span></p>
          <span>of</span>
          <p class="certificate-dotted-line inline-block text-center"><span><?php echo e($trainingConfigurationInfo->duration ?? ''); ?></span></p>
          <span>days</span>
        </div>

        <div class="display-flex align-items-center div-height">
          <span>at</span>
          <p class="certificate-dotted-line inline-block text-center padding-5"><span>-</span></p>
        </div>
      </div>

      
      <div class="display-flex justify-content-space-between margin-top-40">
        <div class="col-md-4">
          <div class="border-top padding-10"><span>Course Adjutant</span></div>
        </div>

        <div class="col-md-4 display-flex justify-content-center">
          <span>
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

  
  <?php if($request->view == 'print'): ?>
    <script defer>
      (function () {
        const MAX_WAIT_MS = 600; // small wait for fonts

        function fastReady() {
          const fontPromise = (document.fonts && document.fonts.ready) ? document.fonts.ready : Promise.resolve();
          return Promise.race([
            fontPromise,
            new Promise(res => setTimeout(res, MAX_WAIT_MS))
          ]);
        }

        function closeWindowSafely() {
          try { window.close(); } catch (_) {}
          setTimeout(() => {
            if (window.history.length > 1) {
              history.back();
            } else {
              window.location.replace('about:blank');
            }
          }, 150);
        }

        const mm = (window.matchMedia && window.matchMedia('print')) ? window.matchMedia('print') : null;
        if (mm && mm.addEventListener) {
          mm.addEventListener('change', (e) => {
            if (!e.matches) closeWindowSafely();
          });
        }

        window.addEventListener('afterprint', closeWindowSafely, { once: true });

        let watchdog;
        function startWatchdog() { watchdog = setTimeout(closeWindowSafely, 7000); }

        window.addEventListener('load', async () => {
          try { await fastReady(); } catch (_) {}
          requestAnimationFrame(() => { startWatchdog(); window.print(); });
        });
      })();
    </script>
  <?php endif; ?>
</body>
</html>
<?php /**PATH /var/www/html/trgms/resources/views/traineeManagement/course-certification/print-certificate.blade.php ENDPATH**/ ?>
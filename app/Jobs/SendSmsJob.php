<?php

namespace App\Jobs;

use App\Models\SmsLog;
use Helper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 10;  // Number of retry attempts before the job is marked as failed, 0 for infinity
    public $timeout = 120;  // Timeout for the job in seconds
    public $backoff = 30;  // Delay between each retry in seconds

    public $member;
    protected $message;
    protected $module;
    protected $createdBy;

    public function __construct($member = null, $message, $module = null, $createdBy = null)
    {
        $this->onQueue('send_sms');
        $this->member = $member;
        $this->message = $message;
        $this->module = $module;
        $this->createdBy = $createdBy;
    }


    public function handle()
    {
        $status = "Failed";
        $response = null;

        // Ensure member exists and has a valid mobile number
        if ($this->member && !empty($this->member->mobile_no)) {
            $smsData = [
                'mobile_no' => $this->member->mobile_no,
                'message' => $this->message,
            ];

            $responseArr = Helper::sendSms($smsData);

            if (!empty($responseArr) && isset($responseArr['response'])) {
                $response = json_decode($responseArr['response'], true);
            }
            if (isset($response['status']) && $response['status'] === 'SUCCESS' && isset($response['smsinfo'][0]['sms_status']) && $response['smsinfo'][0]['sms_status'] === 'SUCCESS') {
                $status = "Success";
            }

            $responseSms = $response ? json_encode($response) : null;

            // Collect log data
            $smsLog = [
                'member_id'  => $this->member->id,
                'mobile_no'  => $this->member->mobile_no,
                'message'    => $this->message,
                'status'     => $status,
                'response'   => $responseSms,
                'module'     => $this->module,
                'created_by' => $this->createdBy
            ];

            // Insert log data
            SmsLog::create($smsLog);
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Blast;
use App\Models\Campaign;
use App\Services\WhatsappService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class StartBlast extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'start:blast';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    protected $wa;
    public function __construct(WhatsappService $wa)
    {
        parent::__construct();
        $this->wa = $wa;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */

    public function handle()
    {
        Campaign::where('schedule', '<=', now())
            ->whereIn('status', ['waiting', 'processing'])
            ->with('phonebook', 'device')
            ->orderBy('id', 'asc')
            ->chunk(10, function ($waitingCampaigns) {
                // $this->info("Processing " . $waitingCampaigns->count() . " campaigns");
                foreach ($waitingCampaigns as $campaign) {

                    try {
                        if ($campaign->device->status != 'Connected') {
                            $campaign->update(['status' => 'paused']);
                            continue;
                        }

                        $campaign->update(['status' => 'processing']);
                        
                        // --- SMART BATCH LOGIC ---
                        // 1. Calculate safe delay (Minimum 6s usually)
                        $userDelay = $campaign->delay > 0 ? $campaign->delay : 0;
                        // Force minimum delay of 5s + jitter (3-8s) if user delay is small
                        // If user delay is large (>15s), jitter is smaller (0-3s)
                        if($userDelay < 15) {
                            $minDelay = 5; 
                            $jitter = rand(3, 8);
                        } else {
                            $minDelay = 0;
                            $jitter = rand(0, 3);
                        }
                        
                        $avgDelayPerMsg = max($userDelay, $minDelay) + ($jitter / 2); // approximate average
                        
                        // 2. Calculate Limit to fit in ~60 seconds (Fairness Time Slot)
                        // If delay is 100s, limit = 0.6 -> 1.
                        // If delay is 5s, limit = 12.
                        $limit = floor(60 / ($avgDelayPerMsg > 0 ? $avgDelayPerMsg : 5));
                        $limit = max(1, $limit); // Minimum 1 message
                        $limit = min(15, $limit); // Maximum 15 messages (cap)

                        $pendingBlasts = $this->getPendingBlasts($campaign, $limit);

                        if ($pendingBlasts->isEmpty()) {
                            $campaign->update(['status' => 'completed']);
                            Log::info("Campaign {$campaign->name} completed");
                            continue;
                        }

                        foreach ($pendingBlasts as $blast) {
                            // Refresh campaign status to allow pausing mid-loop
                            $campaign->refresh();
                            if ($campaign->status == 'paused' || $campaign->status == 'failed') {
                                break;
                            }

                            $msgData = json_decode($blast->message);
                            // If decoding fails or results in null/non-object, handle gracefully
                            if (!is_object($msgData)) { 
                                // Attempt to treat as simple string if appropriate or wrap basic text
                                $temp = $msgData;
                                $msgData = new \stdClass();
                                $msgData->text = $temp;
                            }

                            // Inject sender
                            $msgData->sender = $campaign->device->body;

                            // Actual Delay Execution
                            $finalJitter = ($userDelay < 15) ? rand(3, 8) : rand(0, 3);
                            $totalDelay = max($userDelay, $minDelay) + $finalJitter;
                            
                            $this->info("Sending to {$blast->receiver} with delay {$totalDelay}s (Batch Limit: $limit)");
                            sleep($totalDelay);

                            try {
                                $res = false;
                                switch ($campaign->type) {
                                    case 'text':
                                        $msgData->message = $msgData->text ?? '';
                                        $res = $this->wa->sendText($msgData, $blast->receiver);
                                        break;
                                    case 'media':
                                    case 'image':
                                        $msgData->media_type = $msgData->type ?? 'image';
                                        $res = $this->wa->sendMedia($msgData, $blast->receiver);
                                        break;
                                    case 'button':
                                        $msgData->message = $msgData->text ?? ($msgData->caption ?? '');
                                        // Ensure button is array
                                        $msgData->button = $msgData->buttons ?? [];
                                        $res = $this->wa->sendButton($msgData, $blast->receiver);
                                        break;
                                    case 'template':
                                        // Mapping for template might be needed specific to sendTemplate if it exists
                                        // For now falling back to button or skipping if not supported directly
                                        break;
                                    case 'list':
                                       $msgData->message = $msgData->text ?? ''; 
                                       $res = $this->wa->sendList($msgData, $blast->receiver);
                                       break;
                                    default:
                                        // Default fallback to text if possible
                                        $msgData->message = $msgData->text ?? json_encode($msgData);
                                        $res = $this->wa->sendText($msgData, $blast->receiver);
                                        break;
                                }

                                if ($res && isset($res->status) && $res->status) {
                                    $blast->update(['status' => 'success']);
                                } else {
                                    $blast->update(['status' => 'failed']);
                                    Log::error("Blast failed for ID {$blast->id}: " . json_encode($res));
                                }

                            } catch (\Exception $e) {
                                Log::error("Failed send blast {$blast->id}: " . $e->getMessage());
                                $blast->update(['status' => 'failed']);
                            }
                        }

                    } catch (\Exception $e) {
                        Log::error("Failed to update campaign status or fetch pending blasts: " . $e->getMessage());
                        continue;
                    }
                }
            });
    }

    public function getPendingBlasts($campaign, $limit = 5)
    {
        return $campaign
            ->blasts()
            ->where('status', 'pending')
            ->limit($limit)
            ->get();
    }
}

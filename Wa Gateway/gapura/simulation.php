<?php

// Mock classes to simulate Laravel/App structure
class Campaign {
    public $id;
    public $name;
    public $delay;
    public $device;
    public $status = 'waiting';

    public function __construct($id, $name, $delay, $device) {
        $this->id = $id;
        $this->name = $name;
        $this->delay = $delay;
        $this->device = $device;
    }
}

class Blast {
    public $receiver;
    public function __construct($receiver) {
        $this->receiver = $receiver;
    }
}

// Configuration
$campaigns = [
    new Campaign(1, "User A", 90, (object)['status' => 'Connected', 'body' => 'DeviceA']), // 90s delay
    new Campaign(2, "User B", 90, (object)['status' => 'Connected', 'body' => 'DeviceB']), // 90s delay
];

echo "--- START SIMULATION ---\n";
echo "Assumption: Cron runs sequentially. 'withoutOverlapping' is ACTIVE.\n\n";

$startTime = time();

foreach ($campaigns as $campaign) {
    echo "Processing Campaign: {$campaign->name} (Delay Setting: {$campaign->delay}s)\n";

    // LOGIC COPY FROM StartBlast.php
    $userDelay = $campaign->delay > 0 ? $campaign->delay : 0;
    
    if($userDelay < 15) {
        $minDelay = 5; 
        $jitter = rand(3, 8);
    } else {
        $minDelay = 0;
        $jitter = rand(0, 3);
    }
    
    $avgDelayPerMsg = max($userDelay, $minDelay) + ($jitter / 2);
    
    // Calculate Limit
    $limit = floor(60 / ($avgDelayPerMsg > 0 ? $avgDelayPerMsg : 5));
    $limit = max(1, $limit); 
    $limit = min(15, $limit);

    echo "  > Calculated Limit per Batch: $limit messages\n";

    // Simulate getting blasts
    // We assume there are pending blasts
    $pendingBlasts = [];
    for($i=0; $i<$limit; $i++) {
        $pendingBlasts[] = new Blast("08123456789");
    }

    foreach ($pendingBlasts as $blast) {
        $finalJitter = ($userDelay < 15) ? rand(3, 8) : rand(0, 3);
        $totalDelay = max($userDelay, $minDelay) + $finalJitter;
        
        echo "  > [Message] Preparing to send...\n";
        echo "  > [Sleep] Sleeping for {$totalDelay} seconds...\n";
        
        // Fast forward time instead of actual sleep for simulation speed
        // sleep($totalDelay); 
        $startTime += $totalDelay;
        
        echo "  > [Sent] Message sent at (Simulated Time): " . date('H:i:s', $startTime) . "\n";
    }
    echo "\n";
}

echo "--- END SIMULATION ---\n";
echo "Total Execution Time: " . ($startTime - time()) . " seconds.\n";

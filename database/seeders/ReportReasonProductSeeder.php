<?php

// database/seeders/ReportReasonSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReportReason;

class ReportReasonProductSeeder extends Seeder
{
    public function run()
    {
        $reasons = [
            ['reason' => 'Its not handmade, vintage, or craft supplies','reason_type'=>'product'],
            ['reason' => 'Its pornographic','reason_type'=>'product'],
            ['reason' => 'Its hate speech or harassment','reason_type'=>'product'],
            ['reason' => 'Its a threat to minor safety','reason_type'=>'product'],
            ['reason' => 'It promotes violence or self-harm','reason_type'=>'product'],
            ['reason' => 'Its dangerous or hazardous','reason_type'=>'product'],
            ['reason' => 'Its violating a specific law or regulation','reason_type'=>'product'],
            ['reason' => 'It violates a policy thats not listed here','reason_type'=>'product'],
            
        ];

        // Insert the reasons into the database
        ReportReason::insert($reasons);
    }
}


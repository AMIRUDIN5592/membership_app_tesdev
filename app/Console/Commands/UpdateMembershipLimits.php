<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MembershipType;

class UpdateMembershipLimits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'membership:update-limits';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update membership access limits according to requirements';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating membership limits...');

        // Update Type A (Free - $0) - 3 articles, 3 videos
        $typeA = MembershipType::where('price', 0)->first();
        if ($typeA) {
            $typeA->max_articles = 3;
            $typeA->max_videos = 3;
            $typeA->save();
            $this->info("Updated Type A (Free): {$typeA->name} - Articles: 3, Videos: 3");
        } else {
            $this->error('Type A (Free) membership not found');
        }

        // Update Type B ($50) - 10 articles, 10 videos
        $typeB = MembershipType::where('price', 50)->first();
        if ($typeB) {
            $typeB->max_articles = 10;
            $typeB->max_videos = 10;
            $typeB->save();
            $this->info("Updated Type B ($50): {$typeB->name} - Articles: 10, Videos: 10");
        } else {
            $this->error('Type B ($50) membership not found');
        }

        // Type C ($100) should remain unlimited (-1)
        $typeC = MembershipType::where('price', 100)->first();
        if ($typeC) {
            $this->info("Type C ($100): {$typeC->name} - Articles: {$typeC->max_articles}, Videos: {$typeC->max_videos} (unchanged - unlimited)");
        } else {
            $this->error('Type C ($100) membership not found');
        }

        $this->info('Membership limits updated successfully!');

        // Display current status
        $this->newLine();
        $this->info('Current Membership Types:');
        $types = MembershipType::all(['name', 'price', 'max_articles', 'max_videos']);

        foreach ($types as $type) {
            $articles = $type->max_articles === -1 ? 'Unlimited' : $type->max_articles;
            $videos = $type->max_videos === -1 ? 'Unlimited' : $type->max_videos;
            $this->line("{$type->name} (\${$type->price}): Articles: {$articles}, Videos: {$videos}");
        }

        return 0;
    }
}

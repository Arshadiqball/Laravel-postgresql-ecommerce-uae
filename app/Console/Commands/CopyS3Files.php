<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CopyS3Files extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'copy:s3_files';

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
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $sourceDisk = Storage::disk('s3_source');
        $destDisk   = Storage::disk('s3');

        $files = $sourceDisk->allFiles();

        foreach ($files as $file) {
            $this->info("Copying: $file");
            $content = $sourceDisk->get($file);
            $destDisk->put($file, $content);
        }

        echo "done";
    }
}

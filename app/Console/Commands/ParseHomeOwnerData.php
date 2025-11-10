<?php

namespace App\Console\Commands;

use App\Street\Parsers\OwnerParser;
use Illuminate\Console\Command;

class ParseHomeOwnerData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'street:parse-home-owner-data {filename}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Parse a CSV of homeowner information and transform to usable json';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filename = $this->argument('filename');
        $filePath = storage_path("app/private/$filename");
        // load the csv file
        $fh = fopen($filePath, 'r');
        if ($fh === False) {
            $this->error('Issue with file provided');
            exit();
        }
        $data = [];
        while (($rows = fgetcsv($fh)) !== false) {
            if ($rows[0] == 'homeowner') {
                continue;
            }
            $data[] = $rows[0];
        }

        // process each line
        $owners = collect();
        foreach ($data as $ownerInformation) {
            $owners->push((new OwnerParser())->parseString($ownerInformation));
        }
        // output as json
        $this->info($owners->flatten());
    }
}

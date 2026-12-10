<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// One-off: move PDFs generated before the private-disk change off the public disk.
Artisan::command('certificates:secure-pdfs', function () {
    $moved = 0;
    \App\Models\Certificate::whereNotNull('pdf_path')->chunkById(200, function ($certs) use (&$moved) {
        foreach ($certs as $cert) {
            $public = \Illuminate\Support\Facades\Storage::disk('public');
            if (!$public->exists($cert->pdf_path)) {
                continue;
            }
            \Illuminate\Support\Facades\Storage::disk('local')->put($cert->pdf_path, $public->get($cert->pdf_path));
            $public->delete($cert->pdf_path);
            $moved++;
        }
    });
    $this->info("Moved {$moved} certificate PDF(s) to private storage.");
})->purpose('Move certificate PDFs from the public disk to private storage');

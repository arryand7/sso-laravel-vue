<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sso:export-mapping {--columns=sub,username,email,nis,nip,type,status} {--path=}', function () {
    $columns = explode(',', (string) $this->option('columns'));
    $path = $this->option('path') ?? 'storage/sso_mapping.csv';

    $rows = [];
    $rows[] = $columns;

    User::chunk(500, function ($users) use (&$rows, $columns) {
        foreach ($users as $user) {
            $map = [
                'sub' => $user->uuid ?? (string) $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'nis' => $user->nis,
                'nip' => $user->nip,
                'type' => $user->type,
                'status' => $user->status,
            ];

            $rows[] = array_map(fn ($col) => $map[$col] ?? '', $columns);
        }
    });

    $csv = implode("\n", array_map(fn ($row) => collect($row)->map(fn ($v) => '"'.str_replace('"', '""', (string) $v).'"')->implode(','), $rows));

    if (str_starts_with($path, 'storage/')) {
        Storage::put(str_replace('storage/', '', $path), $csv);
        $fullPath = storage_path(str_replace('storage/', '', $path));
    } else {
        file_put_contents($path, $csv);
        $fullPath = $path;
    }

    $this->info('Exported mapping to '.$fullPath);
})->purpose('Export user mapping (sub/username/email/nis/nip) for syncing clients');

<?php

namespace App\Support;

use Illuminate\Filesystem\Filesystem;

/**
 * PHP 8.5.0 ei suuda Windowsis luua pika nimega ajutist faili (tempnam).
 * Laravel kasutab seda vaadete salvestamisel, nii et lehed annaksid vea 500.
 * Siin on sama loogika, aga ajutise faili nimi on lühike.
 */
class ShortTempFilesystem extends Filesystem
{
    public function replace($path, $content, $mode = null)
    {
        clearstatcache(true, $path);
        $path = realpath($path) ?: $path;

        $tempPath = tempnam(dirname($path), 'dc');
        chmod($tempPath, $mode ?? 0777 - umask());
        file_put_contents($tempPath, $content);
        rename($tempPath, $path);
    }
}

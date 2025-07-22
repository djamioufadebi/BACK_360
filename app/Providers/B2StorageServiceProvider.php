<?php

namespace App\Providers;

use Aws\S3\S3Client;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;
use League\Flysystem\AwsS3V3\PortableVisibilityConverter;
use League\Flysystem\Filesystem;
use League\Flysystem\Visibility;

class B2StorageServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        Storage::extend('b2', function ($app, $config) {
            $options = [
                'version' => 'latest',
                'region' => $config['region'],
                'endpoint' => $config['endpoint'],
                'credentials' => [
                    'key' => $config['key'],
                    'secret' => $config['secret'],
                ],
                'use_path_style_endpoint' => $config['use_path_style_endpoint'] ?? false,
            ];

            $client = new S3Client($options);

            $adapter = new AwsS3V3Adapter(
                $client,
                $config['bucket'],
                '',
                new PortableVisibilityConverter(Visibility::PUBLIC)
            );

            return new Filesystem($adapter);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

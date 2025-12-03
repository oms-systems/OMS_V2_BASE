<?php

use Aws\S3\S3Client;
use League\Flysystem\Filesystem;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;

function s3Client(): Filesystem
{
    $client = new S3Client([
        'credentials' => [
            'key'    => getenv('AWS_ACCESS_KEY_ID'),
            'secret' => getenv('AWS_SECRET_ACCESS_KEY'),
        ],
        'region' => getenv('AWS_DEFAULT_REGION'),
        'version' => 'latest',
    ]);

    $adapter = new AwsS3V3Adapter($client, getenv('AWS_BUCKET'));
    return new Filesystem($adapter);
}

function s3Upload(string $filePath, string $uploadPath): bool
{
    $filesystem = s3Client();
    $stream = fopen($filePath, 'r');
    if (!$stream) return false;

    $filesystem->writeStream($uploadPath, $stream);
    fclose($stream);
    return true;
}

function s3GenerateUrl(string $key): string
{
    return getenv('AWS_URL') . '/' . $key;
}

function s3PresignedUrl(string $key, int $expirySeconds = 300): string
{
    $s3 = new S3Client([
        'credentials' => [
            'key' => getenv('AWS_ACCESS_KEY_ID'),
            'secret' => getenv('AWS_SECRET_ACCESS_KEY'),
        ],
        'region' => getenv('AWS_DEFAULT_REGION'),
        'version' => 'latest',
    ]);

    $cmd = $s3->getCommand('GetObject', [
        'Bucket' => getenv('AWS_BUCKET'),
        'Key'    => $key,
    ]);

    $request = $s3->createPresignedRequest($cmd, '+' . $expirySeconds . ' seconds');

    return (string) $request->getUri();
}

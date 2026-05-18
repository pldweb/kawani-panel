<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Mohon periksa kembali isian Anda. Ada beberapa data yang belum sesuai.',
                'errors' => $e->errors(),
            ], 422);
        });

        $exceptions->render(function (Throwable $e) {
            if (! request()->is('api/*')) {
                return null;
            }

            $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
            
            $message = 'Terjadi kendala pada sistem. Silakan coba beberapa saat lagi.';
            
            if ($status === 404) {
                $message = 'Data yang Anda cari tidak ditemukan.';
            } elseif ($status === 403) {
                $message = 'Anda tidak memiliki hak akses untuk melakukan ini.';
            } elseif ($status === 401) {
                $message = 'Sesi Anda telah berakhir. Silakan masuk kembali.';
            } elseif ($status === 429) {
                $message = 'Anda terlalu sering melakukan permintaan. Silakan tunggu sebentar.';
            } elseif ($status !== 500) {
                // Untuk error HTTP lain yang mungkin memiliki pesan bawaan,
                // kita bisa menampilkannya jika tidak teknis, atau tetap menggunakan pesan default.
                // Dalam hal ini kita berikan fallback yang aman.
                $message = 'Permintaan tidak dapat diproses saat ini.';
            }

            return response()->json([
                'success' => false,
                'message' => $message,
                'errors' => (object) [],
            ], $status);
        });
    })->create();

<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Test suite utama untuk aplikasi MyQuran REST Client.
 * Mencakup 6 skenario: File Exist, Valid PHP Syntax, HTTP Status 200,
 * Valid JSON Response, Kelengkapan 114 Surah Al-Qur'an, dan 99 Asmaul Husna.
 */
final class AppTest extends TestCase
{
    private const PROJECT_ROOT = __DIR__ . '/..';

    /**
     * Endpoint Public REST API yang digunakan oleh aplikasi.
     */
    private const API_ENDPOINTS = [
        'jadwal_sholat_kota' => 'https://api.myquran.com/v2/sholat/kota/semua',
        'quran_surat'        => 'https://api.myquran.com/v2/quran/surat/semua',
        'doa_harian'         => 'https://equran.id/api/doa',
        'asmaul_husna'       => 'https://api.myquran.com/v2/husna/semua',
    ];

    /**
     * Test Case 1: File Exist
     * Memastikan file inti aplikasi dan konfigurasi tersedia.
     */
    public function testRequiredFilesExist(): void
    {
        $requiredFiles = [
            'doa.php',
            'index.php',
            'quran.php',
            'asmaul-husna.php',
            'includes/header.php',
            'includes/footer.php',
            'AGENTS.md',
            'README.md',
            'composer.json',
        ];

        foreach ($requiredFiles as $relativePath) {
            $fullPath = self::PROJECT_ROOT . '/' . $relativePath;
            $this->assertFileExists($fullPath, "File wajib tidak ditemukan: {$relativePath}");
        }
    }

    /**
     * Test Case 2: Valid PHP Syntax
     * Menjalankan `php -l` pada semua file .php di root dan folder includes/.
     */
    public function testPhpSyntaxIsValid(): void
    {
        $phpFiles = array_merge(
            glob(self::PROJECT_ROOT . '/*.php') ?: [],
            glob(self::PROJECT_ROOT . '/includes/*.php') ?: []
        );

        $this->assertNotEmpty($phpFiles, 'Tidak ada file PHP yang ditemukan untuk diperiksa.');

        foreach ($phpFiles as $file) {
            $output = [];
            $exitCode = 0;
            exec('php -l ' . escapeshellarg($file) . ' 2>&1', $output, $exitCode);

            $this->assertSame(
                0,
                $exitCode,
                'Syntax error pada file ' . basename($file) . ': ' . implode("\n", $output)
            );
        }
    }

    /**
     * Test Case 3: HTTP Response Code Harus 200
     * Memastikan seluruh endpoint Public API mengembalikan status HTTP 200 OK.
     */
    public function testApiEndpointsReturnHttp200(): void
    {
        foreach (self::API_ENDPOINTS as $name => $url) {
            $response = $this->httpGet($url);

            $this->assertSame(
                200,
                $response['status'],
                "Endpoint {$name} ({$url}) mengembalikan status {$response['status']}, diharapkan 200."
            );
        }
    }

    /**
     * Test Case 4: Valid JSON Response
     * Memastikan respon API berupa JSON valid dan memiliki data yang tidak kosong.
     */
    public function testApiEndpointsReturnValidJson(): void
    {
        foreach (self::API_ENDPOINTS as $name => $url) {
            $response = $this->httpGet($url);
            $decoded = json_decode($response['body'], true);

            $this->assertSame(
                JSON_ERROR_NONE,
                json_last_error(),
                "Respon JSON tidak valid dari endpoint {$name}: " . json_last_error_msg()
            );
            $this->assertIsArray($decoded, "Hasil decode JSON {$name} harus berupa array.");

            // Kedua API (api.myquran.com & equran.id/api/doa) mengembalikan key 'data'
            $this->assertArrayHasKey('data', $decoded, "Key 'data' tidak ditemukan pada respon {$name}.");
            $this->assertNotEmpty($decoded['data'], "Data dari endpoint {$name} tidak boleh kosong.");
        }
    }

    /**
     * Test Case 5: Kelengkapan Data 114 Surah Al-Qur'an
     * Memastikan endpoint Al-Qur'an mengembalikan tepat 114 surah.
     */
    public function testQuranSurahCountIs114(): void
    {
        $response = $this->httpGet(self::API_ENDPOINTS['quran_surat']);
        $decoded = json_decode($response['body'], true);

        $this->assertIsArray($decoded['data'] ?? null);
        $this->assertCount(114, $decoded['data'], 'Jumlah surah Al-Qur\'an harus tepat 114.');
    }

    /**
     * Test Case 6: Kelengkapan Data 99 Asmaul Husna
     * Memastikan endpoint Asmaul Husna mengembalikan tepat 99 nama.
     */
    public function testAsmaulHusnaCountIs99(): void
    {
        $response = $this->httpGet(self::API_ENDPOINTS['asmaul_husna']);
        $decoded = json_decode($response['body'], true);

        $this->assertIsArray($decoded['data'] ?? null);
        $this->assertCount(99, $decoded['data'], 'Jumlah Asmaul Husna harus tepat 99.');
    }

    /**
     * Helper HTTP GET sederhana menggunakan PHP stream context (tanpa dependency tambahan).
     *
     * @return array{status: int, body: string}
     */
    private function httpGet(string $url): array
    {
        $context = stream_context_create([
            'http' => [
                'method'        => 'GET',
                'timeout'       => 15,
                'ignore_errors' => true,
                'header'        => "Accept: application/json\r\nUser-Agent: MyQuran-REST-Client-PHPUnit/1.0\r\n",
            ],
        ]);

        $body = @file_get_contents($url, false, $context);
        $this->assertNotFalse($body, "Gagal menghubungi endpoint: {$url}");

        $statusCode = 0;
        if (isset($http_response_header[0]) && preg_match('/HTTP\/\S+\s+(\d{3})/', $http_response_header[0], $matches)) {
            $statusCode = (int) $matches[1];
        }

        return [
            'status' => $statusCode,
            'body'   => $body,
        ];
    }
}

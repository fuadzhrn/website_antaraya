<?php

namespace Tests\Unit;

use App\Support\PublicPath;
use App\Support\ReleaseBuilder;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use ZipArchive;

/** Tahap 9: public path Hostinger Single dan isi zip antaraya:build-release. */
class ReleasePackagingTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        parent::setUp();
        $this->root = str_replace('\\', '/', sys_get_temp_dir()).'/antaraya-rilis-uji-'.uniqid();
        mkdir($this->root, 0777, true);
    }

    protected function tearDown(): void
    {
        $this->deleteTree($this->root);
        parent::tearDown();
    }

    public function test_public_path_uses_sibling_public_html_only_without_public_folder(): void
    {
        mkdir("{$this->root}/antaraya-app", 0777, true);
        $this->assertNull(PublicPath::detect("{$this->root}/antaraya-app"), 'Tanpa public_html: tetap bawaan.');

        mkdir("{$this->root}/public_html");
        $this->assertSame("{$this->root}/public_html", str_replace('\\', '/', PublicPath::detect("{$this->root}/antaraya-app")));

        mkdir("{$this->root}/antaraya-app/public");
        $this->assertNull(PublicPath::detect("{$this->root}/antaraya-app"), 'Folder public/ ada (lokal/staging): tidak berubah.');
    }

    public function test_release_zip_splits_app_and_public_html_and_leaves_out_private_files(): void
    {
        $source = "{$this->root}/src";
        $files = [
            'public/index.php' => $this->laravelIndex(),
            'public/.htaccess' => 'RewriteEngine On',
            'public/assets/css/app.css' => 'body{}',
            'public/storage/media/upload.webp' => 'upload',
            'app/Models/User.php' => '<?php',
            'vendor/autoload.php' => '<?php',
            'vendor/paket/tests/ContohTest.php' => '<?php',
            'database/migrations/2026_01_01_buat_tabel.php' => '<?php',
            'database/database.sqlite' => 'data',
            'storage/app/public/media/foto.webp' => 'foto',
            'storage/app/public/.gitignore' => '*',
            'storage/logs/laravel.log' => 'log',
            'storage/framework/views/abc.php' => '<?php',
            'bootstrap/cache/packages.php' => '<?php',
            'bootstrap/cache/.gitignore' => '*',
            'bootstrap/app.php' => '<?php',
            '.env' => 'APP_KEY=rahasia',
            '.env.example' => 'APP_KEY=',
            '.env.production.example' => 'APP_KEY=',
            '.git/config' => '[core]',
            'node_modules/paket/index.js' => '',
            'tests/Feature/ContohTest.php' => '<?php',
            'dist/lama.zip' => 'zip',
            'docs/ai-images/raw/mentah.png' => 'png',
        ];
        foreach ($files as $path => $contents) {
            @mkdir(dirname("{$source}/{$path}"), 0777, true);
            file_put_contents("{$source}/{$path}", $contents);
        }

        $counts = (new ReleaseBuilder())->build($source, "{$this->root}/rilis.zip");

        $zip = new ZipArchive();
        $zip->open("{$this->root}/rilis.zip");
        $entries = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entries[] = $zip->getNameIndex($i);
        }

        foreach ([
            'public_html/.htaccess', 'public_html/assets/css/app.css', 'public_html/index.php',
            'antaraya-app/.htaccess', 'antaraya-app/app/Models/User.php', 'antaraya-app/vendor/autoload.php',
            'antaraya-app/vendor/paket/tests/ContohTest.php', 'antaraya-app/bootstrap/app.php',
            'antaraya-app/database/migrations/2026_01_01_buat_tabel.php',
            'antaraya-app/storage/app/public/.gitignore', 'antaraya-app/storage/logs/',
            'antaraya-app/storage/framework/views/', 'antaraya-app/bootstrap/cache/.gitignore',
        ] as $expected) {
            $this->assertContains($expected, $entries);
        }

        foreach ($entries as $entry) {
            $this->assertDoesNotMatchRegularExpression(
                '#(/\.env|/\.git/|node_modules|^antaraya-app/tests/|/dist/|ai-images/raw|\.sqlite|^public_html/storage|^antaraya-app/public/|laravel\.log|foto\.webp|views/abc\.php|cache/packages\.php)#',
                $entry,
            );
        }

        $index = $zip->getFromName('public_html/index.php');
        $this->assertSame(3, substr_count($index, "__DIR__.'/../antaraya-app/"));
        $this->assertSame("Require all denied\n", $zip->getFromName('antaraya-app/.htaccess'));
        $zip->close();

        $this->assertSame(3, $counts['public']);
    }

    public function test_unexpected_index_php_stops_the_build(): void
    {
        $this->expectException(RuntimeException::class);

        (new ReleaseBuilder())->publicIndex("<?php require __DIR__.'/../vendor/autoload.php';");
    }

    private function laravelIndex(): string
    {
        return "<?php\nif (file_exists(\$m = __DIR__.'/../storage/framework/maintenance.php')) { require \$m; }\n"
            ."require __DIR__.'/../vendor/autoload.php';\n\$app = require_once __DIR__.'/../bootstrap/app.php';\n";
    }

    private function deleteTree(string $path): void
    {
        if (! is_dir($path)) {
            @unlink($path);

            return;
        }
        foreach (scandir($path) ?: [] as $item) {
            if ($item !== '.' && $item !== '..') {
                $this->deleteTree("{$path}/{$item}");
            }
        }
        rmdir($path);
    }
}

<?php

declare(strict_types=1);

namespace kim\present\hpr\tests;

use kim\present\hpr\utils\FileHash;
use kim\present\hpr\utils\FileState;
use kim\present\hpr\utils\FileUpdate;
use PHPUnit\Framework\TestCase;

final class FileHashTest extends TestCase{

    private string $dir;

    protected function setUp() : void{
        $this->dir = sys_get_temp_dir() . '/hpr-test-' . bin2hex(random_bytes(4));
        mkdir($this->dir . '/sub', 0777, true);
    }

    protected function tearDown() : void{
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->dir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach($files as $file){
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($this->dir);
    }

    public function testFileHash() : void{
        file_put_contents($this->dir . '/a.phar', 'abc');
        self::assertSame(hash('sha256', 'abc'), FileHash::file($this->dir . '/a.phar'));
    }

    public function testMissingFileAndDirectoryHashToNothing() : void{
        self::assertSame('', FileHash::file($this->dir . '/missing'));
        self::assertSame('', FileHash::file($this->dir . '/sub'));
        self::assertSame([], FileHash::dir($this->dir . '/missing'));
    }

    public function testDirIsRecursiveAndSkipsHiddenAndBackupFiles() : void{
        file_put_contents($this->dir . '/a.phar', 'a');
        file_put_contents($this->dir . '/sub/b.phar', 'b');
        file_put_contents($this->dir . '/.hidden', 'h');
        file_put_contents($this->dir . '/a.phar~', 'backup');
        file_put_contents($this->dir . '/sub/.hidden', 'h');

        $hashes = array_map(static fn(FileState $state) : string => $state->hash, FileHash::dir($this->dir));
        ksort($hashes);
        self::assertSame([
            $this->dir . '/a.phar' => hash('sha256', 'a'),
            $this->dir . '/sub/b.phar' => hash('sha256', 'b'),
        ], $hashes);
    }

    public function testDirDetectsChanges() : void{
        file_put_contents($this->dir . '/a.phar', 'a');
        $before = FileHash::dir($this->dir);
        file_put_contents($this->dir . '/b.phar', 'b');
        file_put_contents($this->dir . '/a.phar', 'changed');
        touch($this->dir . '/a.phar', time() + 10);
        self::assertSame([
            $this->dir . '/a.phar' => FileUpdate::MODIFIED,
            $this->dir . '/b.phar' => FileUpdate::CREATED,
        ], FileHash::diff($before, FileHash::dir($this->dir, $before)));
    }

    public function testDirReusesTheHashOfUnchangedFiles() : void{
        file_put_contents($this->dir . '/a.phar', 'a');
        $before = FileHash::dir($this->dir);
        self::assertSame($before[$this->dir . '/a.phar'], FileHash::dir($this->dir, $before)[$this->dir . '/a.phar']);
    }

    public function testFileUpdateDescription() : void{
        self::assertSame('+ created: x', FileUpdate::CREATED->describe('x'));
        self::assertSame('= modified: x', FileUpdate::MODIFIED->describe('x'));
        self::assertSame('- deleted: x', FileUpdate::DELETED->describe('x'));
    }
}

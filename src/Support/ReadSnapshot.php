<?php
declare(strict_types=1);

namespace BizStock\Support;

final class ReadSnapshot
{
    /** Only snapshots opened here may be shared by nested read services. */
    private static ?\WeakMap $snapshots = null;

    public static function run(\PDO $pdo, callable $read): array
    {
        self::$snapshots ??= new \WeakMap();
        if (isset(self::$snapshots[$pdo])) {
            return $read();
        }
        if ($pdo->inTransaction()) {
            throw new \LogicException('Read snapshot owns its transaction.');
        }

        if(DatabasePlatform::postgres($pdo)) {
            $pdo->exec('BEGIN ISOLATION LEVEL REPEATABLE READ READ ONLY');
        } else {
            $pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
            $pdo->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT, READ ONLY');
        }
        self::$snapshots[$pdo] = '';
        try {
            $result = $read();
            $pdo->commit();
            return $result;
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        } finally {
            unset(self::$snapshots[$pdo]);
        }
    }

    public static function timestamp(\PDO $pdo): string
    {
        if (!empty(self::$snapshots[$pdo])) return self::$snapshots[$pdo];

        $utc = $pdo->query('SELECT CURRENT_TIMESTAMP(6)')->fetchColumn();
        $timestamp = (new \DateTimeImmutable($utc, new \DateTimeZone('UTC')))->format('Y-m-d\TH:i:s.u\Z');
        if (isset(self::$snapshots[$pdo])) self::$snapshots[$pdo] = $timestamp;
        return $timestamp;
    }
}

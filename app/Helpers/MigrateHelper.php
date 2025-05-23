<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class MigrateHelper
{

    /**
     * Summary of foreignKeyExists
     * @param string $table
     * @param string $foreignKey
     * @return bool
     */
    static function foreignKeyExists(string $table, string $foreignKey): bool
    {
        $db = DB::getDatabaseName();
        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $foreignKey)
            ->where('CONSTRAINT_SCHEMA', $db)
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();
    }

    /**
     * Summary of indexExists
     * @param string $table
     * @param string $index
     * @return bool
     */
    static function indexExists(string $table, string $index): bool
    {
        $db = DB::getDatabaseName();
        return DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', $db)
            ->where('TABLE_NAME', $table)
            ->where('INDEX_NAME', $index)
            ->exists();
    }
}

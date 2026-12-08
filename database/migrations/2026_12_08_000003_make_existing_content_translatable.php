<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** table => [column => nullable] */
    private array $columns = [
        'albums' => ['title' => false, 'description' => true],
        'slider_slides' => ['alt_text' => true],
        'videos' => ['title' => true],
        'business_profile' => ['name' => false, 'address' => true],
    ];

    public function up(): void
    {
        $code = DB::table('languages')->where('is_default', true)->value('code') ?? 'en';

        foreach ($this->columns as $table => $columns) {
            // Existing text becomes the default-language translation. Data first: MySQL rejects non-JSON in a json column.
            $this->rewrite($table, array_keys($columns), fn ($value) => json_encode([$code => $value], JSON_UNESCAPED_UNICODE));

            Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                foreach ($columns as $column => $nullable) {
                    $blueprint->json($column)->nullable($nullable)->change();
                }
            });
        }
    }

    public function down(): void
    {
        $code = DB::table('languages')->where('is_default', true)->value('code') ?? 'en';

        foreach ($this->columns as $table => $columns) {
            Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                foreach ($columns as $column => $nullable) {
                    $blueprint->text($column)->nullable($nullable)->change();
                }
            });

            // Keeps only the default-language text.
            $this->rewrite($table, array_keys($columns), fn ($value) => json_decode($value, true)[$code] ?? null);
        }
    }

    /** @param  list<string>  $columns */
    private function rewrite(string $table, array $columns, Closure $map): void
    {
        DB::table($table)->select(['id', ...$columns])->orderBy('id')->each(function ($row) use ($table, $columns, $map) {
            $values = [];
            foreach ($columns as $column) {
                $values[$column] = $row->$column === null ? null : $map($row->$column);
            }
            DB::table($table)->where('id', $row->id)->update($values);
        });
    }
};

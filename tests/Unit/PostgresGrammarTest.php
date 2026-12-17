<?php

namespace Tests\Unit;

use Illuminate\Database\PostgresConnection;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\Grammars\PostgresGrammar;
use PHPUnit\Framework\TestCase;

class PostgresGrammarTest extends TestCase
{
    private function postgresQuery(): Builder
    {
        $connection = new PostgresConnection(static fn () => null, 'postgres');

        return new Builder(
            $connection,
            new PostgresGrammar($connection),
            $connection->getPostProcessor(),
        );
    }

    public function test_where_like_compiles_to_case_insensitive_ilike_on_postgres(): void
    {
        $sql = $this->postgresQuery()
            ->from('posts')
            ->where(function (Builder $builder): void {
                $builder->whereLike('title', '%robot%')
                    ->orWhereLike('category', '%robot%');
            })
            ->toSql();

        $this->assertMatchesRegularExpression('/\bilike\b/i', $sql);
        $this->assertDoesNotMatchRegularExpression('/(?<!i)\blike\b/i', $sql);
    }

    public function test_boolean_filters_use_boolean_bindings_not_numbers(): void
    {
        $query = $this->postgresQuery()
            ->from('facilities')
            ->where('is_active', true);

        $this->assertSame([true], $query->getBindings());
    }
}

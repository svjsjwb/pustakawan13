<?php

namespace Tests\Feature;

use App\Http\Controllers\BookController;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use ReflectionMethod;
use Tests\TestCase;

class BookCopyPositionAllocationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        // Fail closed: allocation tests must never run against production.
        self::assertSame('pgsql', DB::connection()->getDriverName());
        self::assertSame('dbtest', DB::connection()->getDatabaseName());
    }

    public function test_empty_shelf_returns_first_position(): void
    {
        $shelf = $this->makeShelf();

        self::assertSame([
            'section' => 1,
            'side' => 'front',
            'row' => 1,
            'column' => 1,
        ], $this->findPosition($shelf->id));
    }

    public function test_occupied_first_position_returns_next_column(): void
    {
        $shelf = $this->makeShelf();
        $book = $this->makeBook();

        $this->makeCopy($book, $shelf, 1, 'front', 1, 1, 'c.1');

        self::assertSame([
            'section' => 1,
            'side' => 'front',
            'row' => 1,
            'column' => 2,
        ], $this->findPosition($shelf->id));
    }

    public function test_allocator_preserves_section_side_row_and_column_order(): void
    {
        $shelf = $this->makeShelf();
        $book = $this->makeBook();

        // Fill the first 30 columns on section 1 / front / row 1.
        for ($column = 1; $column <= 30; $column++) {
            $this->makeCopy(
                $book,
                $shelf,
                1,
                'front',
                1,
                $column,
                'c.' . $column
            );
        }

        self::assertSame([
            'section' => 1,
            'side' => 'front',
            'row' => 2,
            'column' => 1,
        ], $this->findPosition($shelf->id));
    }

    public function test_allocator_moves_to_back_after_front_positions_are_occupied(): void
    {
        $shelf = $this->makeShelf();
        $book = $this->makeBook();

        $copyNumber = 1;

        foreach (range(1, 3) as $row) {
            foreach (range(1, 30) as $column) {
                $this->makeCopy(
                    $book,
                    $shelf,
                    1,
                    'front',
                    $row,
                    $column,
                    'c.' . $copyNumber
                );

                $copyNumber++;
            }
        }

        self::assertSame([
            'section' => 1,
            'side' => 'back',
            'row' => 1,
            'column' => 1,
        ], $this->findPosition($shelf->id));
    }

    public function test_allocator_moves_to_section_two_after_section_one_is_full(): void
    {
        $shelf = $this->makeShelf();
        $book = $this->makeBook();

        $copyNumber = 1;

        foreach (['front', 'back'] as $side) {
            foreach (range(1, 3) as $row) {
                foreach (range(1, 30) as $column) {
                    $this->makeCopy(
                        $book,
                        $shelf,
                        1,
                        $side,
                        $row,
                        $column,
                        'c.' . $copyNumber
                    );

                    $copyNumber++;
                }
            }
        }

        self::assertSame([
            'section' => 2,
            'side' => 'front',
            'row' => 1,
            'column' => 1,
        ], $this->findPosition($shelf->id));
    }

    public function test_full_shelf_returns_null_after_all_360_positions_are_occupied(): void
    {
        $shelf = $this->makeShelf();
        $book = $this->makeBook();

        $copyNumber = 1;

        foreach ([1, 2] as $section) {
            foreach (['front', 'back'] as $side) {
                foreach (range(1, 3) as $row) {
                    foreach (range(1, 30) as $column) {
                        $this->makeCopy(
                            $book,
                            $shelf,
                            $section,
                            $side,
                            $row,
                            $column,
                            'c.' . $copyNumber
                        );

                        $copyNumber++;
                    }
                }
            }
        }

        self::assertNull($this->findPosition($shelf->id));
    }

    private function findPosition(int $shelfId): ?array
    {
        $method = new ReflectionMethod(
            BookController::class,
            'findBookCopyPosition'
        );

        return $method->invoke(new BookController(), $shelfId);
    }

    private function makeShelf(): Shelf
    {
        $floorId = DB::table('library_floors')->insertGetId([
            'name' => 'Allocation Test Floor ' . Str::random(8),
            'floor_number' => random_int(10000, 20000),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $zoneId = DB::table('library_zones')->insertGetId([
            'library_floor_id' => $floorId,
            'code' => 'ZT-' . Str::upper(Str::random(8)),
            'name' => 'Allocation Test Zone',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return Shelf::create([
            'library_zone_id' => $zoneId,
            'code' => 'ST-' . Str::upper(Str::random(8)),
            'name' => 'Allocation Test Shelf',
            'row_count' => 3,
            'column_count' => 30,
        ]);
    }

    private function makeBook(): Book
    {
        $category = Category::create([
            'name' => 'Allocation Test ' . Str::random(8),
            'level' => 1,
        ]);

        return Book::create([
            'judul_buku' => 'Allocation Test Book',
            'penulis' => 'Automated Test Author',
            'sku' => 'ALLOC-' . Str::upper(Str::random(16)),
            'category_id' => $category->id,
            'stok' => 0,
            'status' => 'Dipinjam',
        ]);
    }

    private function makeCopy(
        Book $book,
        Shelf $shelf,
        int $section,
        string $side,
        int $row,
        int $column,
        string $copyCode
    ): BookCopy {
        return BookCopy::create([
            'book_id' => $book->id,
            'copy' => $copyCode,
            'status' => 'available',
            'condition' => 'baik',
            'shelf_id' => $shelf->id,
            'section' => $section,
            'side' => $side,
            'row' => $row,
            'column' => $column,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Member;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class BookStockCopyLifecycleTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        // Fail closed: this suite must never run against the production database.
        self::assertSame('pgsql', DB::connection()->getDriverName());
        self::assertSame('dbtest', DB::connection()->getDatabaseName());
    }

    public function test_member_borrowing_consumes_one_available_copy_and_one_stock_unit(): void
    {
        $account = $this->makeMemberAccount('borrow');
        $book = $this->makeBook(1);
        $copy = $this->makeCopy($book, 'c.1');

        $this->actingAs($account['user'])
            ->postJson(route('user.loans.store'), ['book_id' => $book->id])
            ->assertOk();

        $this->assertDatabaseHas('book_copies', [
            'id' => $copy->id,
            'status' => 'borrowed',
        ]);
        self::assertSame(0, (int) $book->fresh()->stok);
        self::assertSame(0, $book->copies()->where('status', 'available')->count());
        self::assertSame(1, Borrowing::where('member_id', $account['member']->id)->count());
    }

    public function test_member_reservation_allocates_one_copy_and_decrements_stock_once(): void
    {
        $account = $this->makeMemberAccount('reserve');
        $book = $this->makeBook(1);
        $copy = $this->makeCopy($book, 'c.1');

        $this->actingAs($account['user'])
            ->postJson(route('user.reservations.store'), ['book_id' => $book->id])
            ->assertOk();

        $reservation = Reservation::where('member_id', $account['member']->id)->sole();

        self::assertSame($copy->id, $reservation->book_copy_id);
        self::assertSame('menunggu', $reservation->status);
        self::assertSame('reserved', $copy->fresh()->status);
        self::assertSame(0, (int) $book->fresh()->stok);
        self::assertSame(0, $book->copies()->where('status', 'available')->count());
    }

    public function test_admin_approval_converts_reserved_copy_to_borrowed_without_decrementing_stock_twice(): void
    {
        $account = $this->makeMemberAccount('approve');
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => Str::uuid() . '@stock-test.example',
        ]);
        $book = $this->makeBook(0);
        $copy = $this->makeCopy($book, 'c.1', 'reserved');
        $reservation = $this->makeReservation($account, $book, $copy);

        $this->actingAs($admin)
            ->patch(route('reservations.updateStatus', $reservation->id), [
                'status' => 'disetujui',
            ])
            ->assertRedirect(route('reservations.index'));

        $reservation->refresh();
        self::assertSame('disetujui', $reservation->status);
        self::assertNotNull($reservation->borrowing_id);
        self::assertSame('borrowed', $copy->fresh()->status);
        self::assertSame(0, (int) $book->fresh()->stok);
        $this->assertDatabaseHas('borrowing_details', [
            'borrowing_id' => $reservation->borrowing_id,
            'book_copy_id' => $copy->id,
            'book_id' => $book->id,
            'quantity' => 1,
        ]);
    }

    public function test_admin_rejection_releases_reserved_copy_and_restores_stock_once(): void
    {
        $account = $this->makeMemberAccount('reject');
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => Str::uuid() . '@stock-test.example',
        ]);
        $book = $this->makeBook(0);
        $copy = $this->makeCopy($book, 'c.1', 'reserved');
        $reservation = $this->makeReservation($account, $book, $copy);

        $this->actingAs($admin)
            ->patch(route('reservations.updateStatus', $reservation->id), [
                'status' => 'ditolak',
                'rejection_reason' => 'Test rejection',
            ])
            ->assertRedirect(route('reservations.index'));

        self::assertSame('ditolak', $reservation->fresh()->status);
        self::assertSame('available', $copy->fresh()->status);
        self::assertSame(1, (int) $book->fresh()->stok);
        self::assertSame(1, $book->copies()->where('status', 'available')->count());
        self::assertSame(0, Borrowing::where('member_id', $account['member']->id)->count());
    }

    public function test_returning_book_from_approved_reservation_keeps_reservation_approved_and_restores_stock_once(): void
    {
        $account = $this->makeMemberAccount('return-approved');
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => Str::uuid() . '@stock-test.example',
        ]);
        $book = $this->makeBook(0);
        $copy = $this->makeCopy($book, 'c.1', 'reserved');
        $reservation = $this->makeReservation($account, $book, $copy);

        $this->actingAs($admin)
            ->patch(route('reservations.updateStatus', $reservation->id), [
                'status' => 'disetujui',
            ])
            ->assertRedirect(route('reservations.index'));

        $reservation->refresh();
        $borrowing = Borrowing::findOrFail($reservation->borrowing_id);

        $this->actingAs($admin)
            ->patch(route('borrowings.return', $borrowing->id))
            ->assertRedirect(route('borrowings.index'));

        self::assertSame('disetujui', $reservation->fresh()->status);
        self::assertSame('dikembalikan', $borrowing->fresh()->status);
        self::assertNotNull($borrowing->fresh()->returned_at);
        self::assertSame('available', $copy->fresh()->status);
        self::assertSame(1, (int) $book->fresh()->stok);

        $this->actingAs($admin)
            ->patch(route('borrowings.return', $borrowing->id))
            ->assertStatus(422);

        self::assertSame(1, (int) $book->fresh()->stok);
    }

    /** @return array{user: User, member: Member} */
    private function makeMemberAccount(string $prefix): array
    {
        $user = User::factory()->create([
            'role' => 'member',
            'email' => Str::uuid() . '@stock-test.example',
        ]);

        $member = Member::create([
            'user_id' => $user->id,
            'member_number' => 'STK-' . Str::upper(Str::random(12)),
            'name' => 'Stock Test ' . $prefix,
            'email' => $user->email,
            'status' => 'aktif',
            'registered_at' => now()->toDateString(),
        ]);

        return ['user' => $user, 'member' => $member];
    }

    private function makeBook(int $stock): Book
    {
        $category = Category::create([
            'name' => 'Stock Test ' . Str::random(8),
            'level' => 1,
        ]);

        return Book::create([
            'judul_buku' => 'Stock Lifecycle Test Book',
            'penulis' => 'Automated Test Author',
            'sku' => 'STK-' . Str::upper(Str::random(16)),
            'category_id' => $category->id,
            'stok' => $stock,
            'status' => $stock > 0 ? 'Tersedia' : 'Dipinjam',
        ]);
    }

    private function makeCopy(Book $book, string $copyCode, string $status = 'available'): BookCopy
    {
        return BookCopy::create([
            'book_id' => $book->id,
            'copy' => $copyCode,
            'status' => $status,
            'condition' => 'baik',
        ]);
    }

    /**
     * @param array{user: User, member: Member} $account
     */
    private function makeReservation(array $account, Book $book, BookCopy $copy): Reservation
    {
        return Reservation::create([
            'user_id' => $account['user']->id,
            'member_id' => $account['member']->id,
            'book_id' => $book->id,
            'book_copy_id' => $copy->id,
            'reserved_at' => now()->toDateString(),
            'expires_at' => now()->addDays(3)->toDateString(),
            'status' => 'menunggu',
        ]);
    }
}

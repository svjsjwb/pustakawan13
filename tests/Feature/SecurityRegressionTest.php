<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class SecurityRegressionTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        // Fail closed: never run this suite against a live/non-test database.
        self::assertSame('pgsql', DB::connection()->getDriverName());
        self::assertSame(
            'dbtest',
            DB::connection()->getDatabaseName(),
            'Safety stop: PHPUnit must connect to the dedicated dbtest database.'
        );
    }

    public function test_guest_cannot_access_admin_routes(): void
    {
        $this->get('/books')->assertRedirect('/login');
    }

    public function test_email_preview_routes_are_not_public_outside_local_environment(): void
    {
        // These routes are currently declared without auth or environment guards.
        // This assertion is expected to FAIL until they are restricted to local only.
        $this->get('/email-preview/admin-alert')->assertNotFound();
    }

    public function test_member_is_rejected_from_admin_routes(): void
    {
        $member = $this->makeUser('member');

        $this->actingAs($member)->get('/books')->assertRedirect('/user/dashboard');
    }

    public function test_unapproved_guest_role_is_rejected_from_member_routes(): void
    {
        $guest = $this->makeUser('guest');

        $this->actingAs($guest)->get('/user/catalog')->assertRedirect('/catalog');
    }

    public function test_member_cannot_view_another_members_reservation(): void
    {
        $owner = $this->makeMemberAccount('owner');
        $attacker = $this->makeMemberAccount('attacker');
        $reservation = $this->makeReservation($owner['user'], $owner['member']);

        $this->actingAs($attacker['user'])
            ->get("/user/reservations/{$reservation->id}")
            ->assertNotFound();
    }

    public function test_member_cannot_cancel_another_members_reservation_or_change_stock(): void
    {
        $owner = $this->makeMemberAccount('owner');
        $attacker = $this->makeMemberAccount('attacker');
        $book = $this->makeBook();
        $reservation = $this->makeReservation($owner['user'], $owner['member'], $book);
        $stockBefore = (int) $book->fresh()->stok;

        $this->actingAs($attacker['user'])
            ->post("/user/reservations/{$reservation->id}/cancel")
            ->assertNotFound();

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'member_id' => $owner['member']->id,
            'status' => 'menunggu',
        ]);

        self::assertSame($stockBefore, (int) $book->fresh()->stok);
    }

    public function test_member_can_cancel_own_pending_reservation_and_stock_is_restored_once(): void
    {
        $account = $this->makeMemberAccount('owner');
        $book = $this->makeBook(['stok' => 4]);
        $reservation = $this->makeReservation($account['user'], $account['member'], $book);

        $this->actingAs($account['user'])
            ->post("/user/reservations/{$reservation->id}/cancel")
            ->assertRedirect(route('user.reservations.show', $reservation->id));

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'dibatalkan',
        ]);
        self::assertSame(5, (int) $book->fresh()->stok);

        // Repeating the request must not restore stock twice.
        $this->actingAs($account['user'])
            ->post("/user/reservations/{$reservation->id}/cancel");
        self::assertSame(5, (int) $book->fresh()->stok);
    }

    public function test_member_cannot_extend_another_members_borrowing(): void
    {
        $owner = $this->makeMemberAccount('owner');
        $attacker = $this->makeMemberAccount('attacker');
        $book = $this->makeBook();

        $borrowing = \App\Models\Borrowing::create([
            'user_id' => $owner['user']->id,
            'member_id' => $owner['member']->id,
            'book_id' => $book->id,
            'borrowed_at' => now()->toDateString(),
            'due_at' => now()->addDays(7)->toDateString(),
            'status' => 'dipinjam',
        ]);
        $originalDueDate = $borrowing->due_at->toDateString();

        $this->actingAs($attacker['user'])
            ->patch("/user/loans/{$borrowing->id}/extend", [
                'new_due_date' => now()->addDays(14)->toDateString(),
                'reason' => 'Cross-account security regression test',
            ])
            ->assertForbidden();

        self::assertSame($originalDueDate, $borrowing->fresh()->due_at->toDateString());
        self::assertSame('tidak_ada', $borrowing->fresh()->extension_status);
    }

    public function test_login_rate_limit_blocks_the_sixth_attempt(): void
    {
        Http::fake([
            'challenges.cloudflare.com/turnstile/v0/siteverify' =>
                Http::response(['success' => true], 200),
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $response = $this->from('/login')->post('/login', [
                'email' => 'not-a-real-account@example.test',
                'password' => 'intentionally-wrong-password',
                'cf-turnstile-response' => 'automated-test-token',
            ]);

            self::assertNotSame(429, $response->getStatusCode());
        }

        $this->from('/login')->post('/login', [
            'email' => 'not-a-real-account@example.test',
            'password' => 'intentionally-wrong-password',
            'cf-turnstile-response' => 'automated-test-token',
        ])->assertTooManyRequests();
    }

    public function test_user_password_is_stored_as_a_hash_not_plain_text(): void
    {
        $plainPassword = 'Pustakawan-Test-Password-!2026';
        $user = User::factory()->create([
            'role' => 'member',
            'password' => $plainPassword,
        ]);
        $storedPassword = (string) $user->fresh()->password;

        self::assertNotSame($plainPassword, $storedPassword);
        self::assertTrue(Hash::check($plainPassword, $storedPassword));
    }

    public function test_catalog_search_treats_sql_injection_payload_as_plain_input(): void
    {
        $account = $this->makeMemberAccount('searcher');
        $this->makeBook(['judul_buku' => 'Judul Buku Normal']);

        $this->actingAs($account['user'])
            ->getJson('/user/search?q=' . urlencode("' OR 1=1 --"))
            ->assertOk()
            ->assertExactJson(['books' => []]);
    }

    private function makeUser(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'email' => Str::uuid() . '@security-test.example',
        ]);
    }

    /** @return array{user: User, member: Member} */
    private function makeMemberAccount(string $prefix): array
    {
        $user = $this->makeUser('member');
        $member = Member::create([
            'user_id' => $user->id,
            'member_number' => 'SEC-' . Str::upper(Str::random(12)),
            'name' => 'Security Test ' . $prefix,
            'email' => $user->email,
            'status' => 'aktif',
            'registered_at' => now()->toDateString(),
        ]);

        return ['user' => $user, 'member' => $member];
    }

    /** @param array<string, mixed> $overrides */
    private function makeBook(array $overrides = []): Book
    {
        $category = Category::create([
            'name' => 'Security Test ' . Str::random(8),
            'level' => 1,
        ]);

        return Book::create(array_merge([
            'judul_buku' => 'Security Test Book',
            'penulis' => 'Automated Test Author',
            'sku' => 'SEC-' . Str::upper(Str::random(16)),
            'category_id' => $category->id,
            'stok' => 5,
            'status' => 'Tersedia',
        ], $overrides));
    }

    private function makeReservation(User $user, Member $member, ?Book $book = null): Reservation
    {
        $book ??= $this->makeBook();

        return Reservation::create([
            'user_id' => $user->id,
            'member_id' => $member->id,
            'book_id' => $book->id,
            'reserved_at' => now()->toDateString(),
            'expires_at' => now()->addDays(3)->toDateString(),
            'status' => 'menunggu',
        ]);
    }
}

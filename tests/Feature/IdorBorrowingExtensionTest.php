<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class IdorBorrowingExtensionTest extends TestCase
{
    use DatabaseTransactions;

    private function createMemberUser(string $name, string $email): array
    {
        $user = User::factory()->create([
            'role' => 'member',
            'name' => $name,
            'email' => $email,
        ]);

        $member = Member::create([
            'user_id' => $user->id,
            'name' => $name,
            'email' => $email,
            'division' => 'Anggota',
            'status' => 'aktif',
        ]);

        return [$user, $member];
    }

    private function createActiveBorrowing(Member $member): Borrowing
    {
        return Borrowing::create([
            'user_id' => $member->user_id,
            'member_id' => $member->id,
            'book_id' => null,
            'borrowed_at' => now()->toDateString(),
            'due_at' => now()->addDays(7)->toDateString(),
            'status' => 'dipinjam',
            'extension_status' => 'tidak_ada',
        ]);
    }

    public function test_member_cannot_extend_another_members_borrowing(): void
    {
        [$userA] = $this->createMemberUser(
            'Test Member A',
            'idor-a@example.test'
        );

        [, $memberB] = $this->createMemberUser(
            'Test Member B',
            'idor-b@example.test'
        );

        $borrowing = $this->createActiveBorrowing($memberB);

        $this->actingAs($userA)
            ->patch(route('user.loans.extend', $borrowing->id), [
                'new_due_date' => now()->addDays(14)->toDateString(),
                'reason' => 'IDOR security test',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('borrowings', [
            'id' => $borrowing->id,
            'member_id' => $memberB->id,
            'extension_status' => 'tidak_ada',
            'extension_requested_due_at' => null,
        ]);
    }

    public function test_member_can_request_extension_for_own_borrowing(): void
    {
        [$user, $member] = $this->createMemberUser(
            'Test Member Owner',
            'idor-owner@example.test'
        );

        $borrowing = $this->createActiveBorrowing($member);
        $newDueDate = now()->addDays(14)->toDateString();

        $this->actingAs($user)
            ->patch(route('user.loans.extend', $borrowing->id), [
                'new_due_date' => $newDueDate,
                'reason' => 'Pengujian pemilik pinjaman',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('borrowings', [
            'id' => $borrowing->id,
            'member_id' => $member->id,
            'extension_status' => 'menunggu',
            'extension_requested_due_at' => $newDueDate,
        ]);
    }
}

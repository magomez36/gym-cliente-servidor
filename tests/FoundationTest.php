<?php

use App\ClassModel;
use App\Database;
use App\Instructor;
use App\Member;
use App\Payment;
use App\StaffUser;
use PHPUnit\Framework\TestCase;

final class FoundationTest extends TestCase
{
    public function testDatesAndIdentifiersRejectMalformedInput(): void
    {
        self::assertTrue(validDate('2028-02-29'));
        self::assertFalse(validDate('2027-02-29'));
        self::assertFalse(validDate(['2028-02-29']));
        self::assertTrue(validId('2147483647'));
        self::assertFalse(validId('2147483648'));
        self::assertFalse(validId('2.5'));
    }

    public function testCsrfAndEscaping(): void
    {
        $_SESSION = [];
        $token = csrfToken();
        self::assertSame($token, csrfToken());
        self::assertTrue(validCsrf($token));
        self::assertFalse(validCsrf(str_repeat('0', 64)));
        self::assertFalse(validCsrf([$token]));
        self::assertSame('&lt;script&gt;', e('<script>'));
    }

    public function testInstructorPersistsInPostgres(): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $model = new Instructor();
            $email = 'instructor-' . bin2hex(random_bytes(8)) . '@example.test';
            $id = $model->create([
                'name' => 'Instructor de prueba',
                'email' => $email,
                'hire_date' => '2026-01-05',
            ]);
            self::assertSame($email, $model->getById($id)['email']);
            self::assertTrue($model->emailExists($email));
            self::assertTrue($model->delete($id));
            self::assertFalse($model->getById($id));
        } finally {
            $db->rollBack();
        }
    }

    public function testStaffAccountPersistsAndRequiresItsPassword(): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $staff = new StaffUser();
            $username = 'cuenta-' . bin2hex(random_bytes(6));
            $password = bin2hex(random_bytes(18));
            $staff->create($username, password_hash($password, PASSWORD_DEFAULT));
            self::assertIsInt((new StaffUser())->authenticate($username, $password));
            self::assertNull($staff->authenticate($username, $password . 'incorrecta'));
        } finally {
            $db->rollBack();
        }
    }

    public function testPaymentsProtectMemberHistory(): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $members = new Member();
            $member = $members->create([
                'name' => 'Miembro de prueba',
                'email' => bin2hex(random_bytes(8)) . '@example.test',
                'registration_date' => '2026-01-15',
            ]);
            $payments = new Payment();
            $type = $payments->getMembershipTypes()[0]['id'];
            $payment = $payments->create([
                'member_id' => $member,
                'membership_type_id' => $type,
                'amount' => '20.00',
                'payment_date' => '2026-01-16',
            ]);
            self::assertSame($payment, $payments->getByMemberId($member)[0]['id']);
            try {
                $members->delete($member);
                self::fail('El historial de pagos debe impedir la eliminación del miembro.');
            } catch (PDOException $error) {
                self::assertContains($error->getCode(), ['23503', '23001']);
            }
        } finally {
            $db->rollBack();
        }
    }

    public function testClassReferencesInstructor(): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $instructor = (new Instructor())->create([
                'name' => 'Instructor de clase',
                'email' => bin2hex(random_bytes(8)) . '@example.test',
                'hire_date' => '2026-01-05',
            ]);
            $classes = new ClassModel();
            $id = $classes->create([
                'name' => 'Clase de prueba',
                'instructor_id' => $instructor,
                'instructor' => 'Instructor de clase',
                'schedule_time' => '08:30',
                'schedule_days' => 'Lunes',
                'capacity' => 20,
            ]);
            self::assertSame($instructor, $classes->getById($id)['instructor_id']);
        } finally {
            $db->rollBack();
        }
    }
}

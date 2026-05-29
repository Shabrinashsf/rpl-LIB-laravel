<?php

namespace App\Exceptions;

class DomainError
{
    // Common
    public static function tokenNotFound(): DomainException
    {
        return new DomainException('failed token not found', 'failed token not found', 401);
    }

    public static function tokenNotValid(): DomainException
    {
        return new DomainException('failed token not valid', 'failed token not valid', 401);
    }

    public static function deniedAccess(): DomainException
    {
        return new DomainException('denied access', 'denied access', 401);
    }

    public static function outOfTime(): DomainException
    {
        return new DomainException('request made outside of allowed time frame', 'request made outside of allowed time frame', 400);
    }

    // User
    public static function emailAlreadyExists(): DomainException
    {
        return new DomainException('email sudah terdaftar', 'email sudah terdaftar', 409);
    }

    public static function userNotFound(): DomainException
    {
        return new DomainException('user tidak ditemukan', 'user tidak ditemukan', 404);
    }

    public static function accountAlreadyVerified(): DomainException
    {
        return new DomainException('akun sudah terverifikasi', 'akun sudah terverifikasi', 400);
    }

    public static function invalidCredentials(): DomainException
    {
        return new DomainException('kredensial tidak valid', 'kredensial tidak valid', 401);
    }

    public static function noChanges(): DomainException
    {
        return new DomainException('tidak ada perubahan pada data user', 'tidak ada perubahan pada data user', 400);
    }

    public static function prodiNotFound(): DomainException
    {
        return new DomainException('prodi tidak ditemukan', 'prodi tidak ditemukan', 404);
    }

    public static function sendMailFailed(): DomainException
    {
        return new DomainException('gagal mengirim email', 'gagal mengirim email', 500);
    }

    public static function tokenInvalid(): DomainException
    {
        return new DomainException('token tidak valid atau kadaluarsa', 'token tidak valid atau kadaluarsa', 400);
    }

    public static function tokenExpired(): DomainException
    {
        return new DomainException('token telah kadaluarsa', 'token telah kadaluarsa', 400);
    }

    // Book
    public static function bookNotFound(): DomainException
    {
        return new DomainException('buku tidak ditemukan', 'buku tidak ditemukan', 404);
    }

    public static function bookAlreadyExists(): DomainException
    {
        return new DomainException('isbn buku sudah terdaftar', 'isbn buku sudah terdaftar', 409);
    }

    public static function invalidTagId(): DomainException
    {
        return new DomainException('tag tidak valid', 'tag tidak valid', 400);
    }

    public static function noChangesBook(): DomainException
    {
        return new DomainException('tidak ada perubahan pada data buku', 'tidak ada perubahan pada data buku', 400);
    }

    // Tag
    public static function tagNotFound(): DomainException
    {
        return new DomainException('tag tidak ditemukan', 'tag tidak ditemukan', 404);
    }

    public static function tagAlreadyExists(): DomainException
    {
        return new DomainException('tag sudah terdaftar', 'tag sudah terdaftar', 409);
    }

    public static function noChangesTag(): DomainException
    {
        return new DomainException('tidak ada perubahan pada data tag', 'tidak ada perubahan pada data tag', 400);
    }

    // Borrow
    public static function borrowNotFound(): DomainException
    {
        return new DomainException('data peminjaman tidak ditemukan', 'data peminjaman tidak ditemukan', 404);
    }

    public static function borrowBookIdInvalid(): DomainException
    {
        return new DomainException('book_id tidak valid', 'book_id tidak valid', 400);
    }

    public static function borrowIdInvalid(): DomainException
    {
        return new DomainException('id peminjaman tidak valid', 'id peminjaman tidak valid', 400);
    }

    public static function borrowQuotaUnavailable(): DomainException
    {
        return new DomainException('quota habis silahkan masuk ke waitlist jika ingin meminjam buku', 'quota habis silahkan masuk ke waitlist jika ingin meminjam buku', 400);
    }

    public static function borrowHasWaitlistQueue(): DomainException
    {
        return new DomainException('buku sedang dalam antrean waitlist', 'buku sedang dalam antrean waitlist', 409);
    }

    public static function borrowStatusTransition(): DomainException
    {
        return new DomainException('transisi status peminjaman tidak valid', 'transisi status peminjaman tidak valid', 400);
    }

    public static function borrowDueDateRequired(): DomainException
    {
        return new DomainException('due_date wajib diisi saat mengubah status ke borrowed', 'due_date wajib diisi saat mengubah status ke borrowed', 400);
    }

    public static function borrowDueDateInvalid(): DomainException
    {
        return new DomainException('format due_date tidak valid, gunakan RFC3339 atau YYYY-MM-DD', 'format due_date tidak valid, gunakan RFC3339 atau YYYY-MM-DD', 400);
    }

    public static function borrowAlreadyActive(): DomainException
    {
        return new DomainException('kamu masih memiliki peminjaman aktif untuk buku ini', 'kamu masih memiliki peminjaman aktif untuk buku ini', 409);
    }

    // Waitlist
    public static function waitlistNotFound(): DomainException
    {
        return new DomainException('waitlist tidak ditemukan', 'waitlist tidak ditemukan', 404);
    }

    public static function alreadyInWaitlist(): DomainException
    {
        return new DomainException('kamu sudah ada di antrean waitlist buku ini', 'kamu sudah ada di antrean waitlist buku ini', 409);
    }

    public static function bookSlotStillAvailable(): DomainException
    {
        return new DomainException('slot buku masih tersedia, silahkan pinjam', 'slot buku masih tersedia, silahkan pinjam', 400);
    }

    public static function invalidBookId(): DomainException
    {
        return new DomainException('book_id tidak valid', 'book_id tidak valid', 400);
    }

    public static function waitlistClaimExpired(): DomainException
    {
        return new DomainException('waktu claim buku sudah habis', 'waktu claim buku sudah habis', 400);
    }

    public static function waitlistNotClaimable(): DomainException
    {
        return new DomainException('waitlist ini belum bisa di-claim', 'waitlist ini belum bisa di-claim', 400);
    }

    public static function invalidClaimStatusInput(): DomainException
    {
        return new DomainException('status claim tidak valid', 'status claim tidak valid', 400);
    }

    public static function expiredToClaim(): DomainException
    {
        return new DomainException('waitlist sudah expired, tidak bisa di-claim', 'waitlist sudah expired, tidak bisa di-claim', 400);
    }
}
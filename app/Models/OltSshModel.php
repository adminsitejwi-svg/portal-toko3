<?php

namespace App\Models;

/**
 * Akun SSH OLT (tabel d_olt_ssh) untuk halaman NetMon ZTE (ONU & Redaman).
 * Extends BaseModel: tambah/ubah/hapus akun tercatat di Change Log (password disamarkan '***').
 * Password disimpan terenkripsi (Encrypter CI4 + encryption.key di .env), sama seperti FtpAkunModel,
 * dan tidak pernah dikirim ke browser.
 */
class OltSshModel extends BaseModel
{
    protected $table         = 'd_olt_ssh';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'device_id',
        'ssh_host',
        'ssh_port',
        'ssh_user',
        'ssh_password',
        'host_key',
        'pon_default',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /** Akun SSH satu device OLT (null bila belum diset). */
    public function untukDevice(int $deviceId): ?array
    {
        return $this->where('device_id', $deviceId)->first();
    }

    public static function enkripsi(string $plain): string
    {
        return base64_encode(service('encrypter')->encrypt($plain));
    }

    public static function dekripsi(?string $simpan): string
    {
        if ($simpan === null || $simpan === '') {
            return '';
        }

        try {
            return service('encrypter')->decrypt(base64_decode($simpan, true) ?: '');
        } catch (\Throwable $e) {
            return '';
        }
    }
}

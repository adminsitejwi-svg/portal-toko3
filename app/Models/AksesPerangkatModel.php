<?php

namespace App\Models;

/**
 * Akses Perangkat (tabel d_akses_perangkat): akun Router, Cloud & Switch.
 * Extends BaseModel: perubahan tercatat di Change Log (password disamarkan '***').
 * Password disimpan terenkripsi (encryption.key di .env), sama seperti OltSshModel.
 */
class AksesPerangkatModel extends BaseModel
{
    protected $table         = 'd_akses_perangkat';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['jenis', 'ip', 'username', 'password', 'port', 'port_telnet', 'keterangan', 'tambahan'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /** Kolom tiap sheet (urutan = urutan di layar & saat menempel dari Excel) */
    public const KOLOM = [
        'router' => ['ip', 'username', 'password', 'port', 'keterangan'],
        'cloud'  => ['username', 'password', 'keterangan'],
        'switch' => ['ip', 'username', 'password', 'port', 'port_telnet', 'keterangan'],
    ];

    public static function siap(): bool
    {
        $db = \Config\Database::connect();

        return $db->tableExists('d_akses_perangkat') && $db->tableExists('d_akses_kolom') && $db->fieldExists('tambahan', 'd_akses_perangkat');
    }

    public static function enkripsi(string $plain): string
    {
        return base64_encode(service('encrypter')->encrypt($plain));
    }

    /** Isi kolom buatan satu baris: ['k3' => 'isi'] */
    public static function tambahan(?string $json): array
    {
        $isi = json_decode((string) $json, true);

        return is_array($isi) ? $isi : [];
    }

    /** null = tidak bisa dibuka (encryption.key di .env berbeda dengan saat disimpan) */
    public static function dekripsi(string $simpan): ?string
    {
        try {
            return service('encrypter')->decrypt(base64_decode($simpan, true) ?: '');
        } catch (\Throwable $e) {
            return null;
        }
    }
}

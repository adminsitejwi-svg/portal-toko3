<?php

namespace App\Models;

/**
 * Dasar model Link GDOC. Data halaman ini pribadi per akun, sedangkan Change Log bisa dibuka akun lain,
 * jadi yang dicatat hanya aksi & ID-nya, tanpa judul / link / keterangan.
 */
abstract class LinkGdocBaseModel extends BaseModel
{
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $beforeUpdate = [];
    protected $beforeDelete = [];

    protected function auditAfterInsert(array $eventData)
    {
        return $this->catat('create', $eventData);
    }

    protected function auditAfterUpdate(array $eventData)
    {
        return $this->catat('update', $eventData);
    }

    protected function auditAfterDelete(array $eventData)
    {
        return $this->catat('delete', $eventData);
    }

    private function catat(string $aksi, array $eventData): array
    {
        helper('activity');
        foreach ($this->normalizeIds($eventData['id'] ?? null) as $id) {
            log_activity($aksi, $this->table, $id);
        }

        return $eventData;
    }
}

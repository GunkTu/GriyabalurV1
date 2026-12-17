<?php

namespace App\Cms;

/** Someone else saved the draft after this editor loaded it. */
class StaleDraft extends CmsException
{
    public function __construct()
    {
        parent::__construct('Ada versi yang lebih baru dari draf ini. Muat ulang halaman agar perubahan orang lain tidak tertimpa.', 409);
    }
}

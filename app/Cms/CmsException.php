<?php

namespace App\Cms;

use RuntimeException;

/** An edit that is refused. The message is shown to the editor as is (Indonesian). */
class CmsException extends RuntimeException
{
    public function __construct(string $message, public readonly int $status = 422)
    {
        parent::__construct($message);
    }
}

<?php

namespace App\Exceptions;

use RuntimeException;

class ReviewAlreadyExistsException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Kamu sudah menulis review untuk tempat ini. Silakan ubah review yang sudah ada.');
    }
}

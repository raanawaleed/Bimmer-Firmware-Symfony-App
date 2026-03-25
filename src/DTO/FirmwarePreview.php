<?php

namespace App\DTO;

class FirmwarePreview
{
    public function __construct(
        public string $name,
        public string $systemVersion,
        public string $hardwareType,
        public bool $isValid,
        public string $message
    ) {}
}

<?php

namespace app\services;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class QrCodeGenerator
{
    public function generateDataUri(string $data): string
    {
        $writer = new PngWriter();

        $qrCode = QrCode::create($data)
            ->setSize(280)
            ->setMargin(10);

        return $writer->write($qrCode)->getDataUri();
    }
}

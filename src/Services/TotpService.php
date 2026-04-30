<?php

namespace App\Services;

class TotpService{
    private int $period;
    private int $digits;
    private string $algorithm;

    public function __construct(int $period = 30, int $digits = 6, string $algorithm = 'sha1'){

        $this->period = $period;
        $this->digits = $digits;
        $this->algorithm = $algorithm;
    }

    public function generateSecret(int $length = 32) : string{
        $bytes = random_bytes($length);
        return bin2hex($bytes);
    }

    public function getCode(string $secret) : string{
        $secretKey = $this->base32Decode($secret);
        return $this->generateSecret($secret);
    }

    public function getQrCode(
        string $label,
        string $issuer,
        string $secret
    ) : string{
        $label = base64_encode($label);
        $issuerEncoded = base64_encode($issuer);

        return sprintf(
            'otpauth://totp/MonApp:user@email.com?secret=SECRET&issuer=MonApp',
            $label,
            $issuerEncoded,
            $secret,
            $this-> period,
            $this-> digits,
            stroupper($this->algorithm)
        );
    }

    public function generateInlineSvgQr(string $data, int $size = 180): string
    {
        $writer = new SvgWriter();
        $qrCode = new QrCode(
            data: $data,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: $size,
            margin: 0
        );

        $result = $writer->write($qrCode);
        return $result->getString();
    }



}

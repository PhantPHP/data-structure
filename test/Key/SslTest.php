<?php

declare(strict_types=1);

namespace Test\Key;

use Phant\Error\NotCompliant;
use Phant\DataStructure\Key\Ssl;

final class SslTest extends \PHPUnit\Framework\TestCase
{
    private const PRIVATE = <<<EOD
-----BEGIN RSA PRIVATE KEY-----
MIIEpAIBAAKCAQEAni/LGPF1NqOqOULFOzyWr5f0objZvaXYkngkEC/w5pvJlTzc
IBtIgBZg4Bx6hh43XcfGTXf/mPpASL6xQ7j/8SwHAF1DYqjb/vY9oi0+oE65GR0r
uGrV7EhjQ6wKMsi1EuuJHDlFFdolVuCCOeMLzCAzNakHhFljoJZd6yy7GLsFoCaK
MMCTlLKfEW5lMuLKGS4TGOpreNGqdsBo+AHAuM7/raCWO6hi9iH7CLH1Qr6v/HwY
Bq5uYGhShJrml6Fs6fX5iCXZeHEf2I56xasdWyG+EU2pqprzyCGWWg1RYnI7gQpX
3os76JdpebnnGsOV6lDFAG4Sy34VQkcwNCRjjQIDAQABAoIBABrUCkMJuJJywY0C
mQbJ6NiREglXm35BoXB99cfVCati4pZwAvljBzHKGdYInnMers818Zjz8CKW1s4/
oTrWJnpVuD5EkwgpkV41jxBxUfzIPTZYLzEQ1YVEZal1hSlFxwgVcGScBe6F1+1b
GFsO+dI959GDAGZe7rmupvEa3gR8d0AZqbwOvs5NUazp/kx7iTHyWwpJ/fQdow9k
0IFTUEdthnKemf8E/TCzmTAuRQDuijgbyu3Ed+hbXM5QXohQl1RS7X1HCtkU/iqt
z8+4H4yPoZJpNs17hsGCuntTK4rFn7sEb2fesRxzUutnxkggn6tMHYSUdzywjN69
MeMtG5UCgYEA1WtJ6fox8yougqtKU7qgcgwHuPeheIvehyU265pqWqwkklKw/GfZ
kpq+hDmeke/fFAC+4X8OxIOEAyMSvkXjxUs48AoWTTQa68vCdOb8FJxOGQ554Hmh
VwEWL48odtGoWctjCwqdoVIADeHwdUAVOtthvfJphUL3G5CG+VyIX0cCgYEAvb9s
iH8ki27R9ZubC9yupcXmO0CbjxRjzmBB4r+8ExgpxgxB+NHfn1RA5UxV/fqCrAWM
6gcejdBhF+eM+YaSwSQz3PeKviyeFIzDTjlWxQQIl4lQ0kXbgRG52HobHr3P7XDs
IgEjOP+nJjAmdHWG6BuVTKQp0qAjz1rfdEKGGIsCgYAHRY2SLFUxXNmS2DVDHxPC
bwiAU+erjNB7OFhjtLI0/rKMTcb8AqnWJfGh3bi6bjrimpfmZQbiyTxhQvurggQd
v89j1mQmI0VbjWjFxO0H4r+CeQzMCjjmFwJjgnQ1gDVFQfnQ8X6ndXzM/ErOI+3V
QI5XA4B26u4ygT0oF/AJlwKBgQCPgd12BqL/CZumJD/JYuh73AbavWxpdERf65Ep
C1YVIutFLDQhGaoFeNV0Fp3a7sIxlCkVPrkvDHDCgY+vkMYhaV4IOvgmCNyuMh/s
Y5VqgDh3U5Va0xbGsT9bqE4mm+xMamFM/otDKqeiTDxpTBHyLhpm0qoG8LLkupfR
+BYvLQKBgQCgeT04JrrwOPkPsoHLHHVIIry4yBaZX0CIx2c27TuIdZj3WbOZAKc6
ZnZP7Th46h7CTQ2gaOb3spSJFG4WnZn4XGmWkCzK8NqQB37EoLrsBip5aF+GoGde
yh4Na6AwxB/1ZqW6YeM41bEpxGnRjlrqaWAPCsENiHDYvlXULnEH9g==
-----END RSA PRIVATE KEY-----

EOD;

    private const PUBLIC = <<<EOD
-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAni/LGPF1NqOqOULFOzyW
r5f0objZvaXYkngkEC/w5pvJlTzcIBtIgBZg4Bx6hh43XcfGTXf/mPpASL6xQ7j/
8SwHAF1DYqjb/vY9oi0+oE65GR0ruGrV7EhjQ6wKMsi1EuuJHDlFFdolVuCCOeML
zCAzNakHhFljoJZd6yy7GLsFoCaKMMCTlLKfEW5lMuLKGS4TGOpreNGqdsBo+AHA
uM7/raCWO6hi9iH7CLH1Qr6v/HwYBq5uYGhShJrml6Fs6fX5iCXZeHEf2I56xasd
WyG+EU2pqprzyCGWWg1RYnI7gQpX3os76JdpebnnGsOV6lDFAG4Sy34VQkcwNCRj
jQIDAQAB
-----END PUBLIC KEY-----
EOD;

    private const INVALID_PRIVATE = <<<EOD
-----BEGIN RSA PRIVATE KEY-----
@IIEpAIBAAKCAQEAni/LGPF1NqOqOULFOzyWr5f0objZvaXYkngkEC/w5pvJlTzc
IBtIgBZg4Bx6hh43XcfGTXf/mPpASL6xQ7j/8SwHAF1DYqjb/vY9oi0+oE65GR0r
uGrV7EhjQ6wKMsi1EuuJHDlFFdolVuCCOeMLzCAzNakHhFljoJZd6yy7GLsFoCaK
MMCTlLKfEW5lMuLKGS4TGOpreNGqdsBo+AHAuM7/raCWO6hi9iH7CLH1Qr6v/HwY
Bq5uYGhShJrml6Fs6fX5iCXZeHEf2I56xasdWyG+EU2pqprzyCGWWg1RYnI7gQpX
3os76JdpebnnGsOV6lDFAG4Sy34VQkcwNCRjjQIDAQABAoIBABrUCkMJuJJywY0C
mQbJ6NiREglXm35BoXB99cfVCati4pZwAvljBzHKGdYInnMers818Zjz8CKW1s4/
oTrWJnpVuD5EkwgpkV41jxBxUfzIPTZYLzEQ1YVEZal1hSlFxwgVcGScBe6F1+1b
GFsO+dI959GDAGZe7rmupvEa3gR8d0AZqbwOvs5NUazp/kx7iTHyWwpJ/fQdow9k
0IFTUEdthnKemf8E/TCzmTAuRQDuijgbyu3Ed+hbXM5QXohQl1RS7X1HCtkU/iqt
z8+4H4yPoZJpNs17hsGCuntTK4rFn7sEb2fesRxzUutnxkggn6tMHYSUdzywjN69
MeMtG5UCgYEA1WtJ6fox8yougqtKU7qgcgwHuPeheIvehyU265pqWqwkklKw/GfZ
kpq+hDmeke/fFAC+4X8OxIOEAyMSvkXjxUs48AoWTTQa68vCdOb8FJxOGQ554Hmh
VwEWL48odtGoWctjCwqdoVIADeHwdUAVOtthvfJphUL3G5CG+VyIX0cCgYEAvb9s
iH8ki27R9ZubC9yupcXmO0CbjxRjzmBB4r+8ExgpxgxB+NHfn1RA5UxV/fqCrAWM
6gcejdBhF+eM+YaSwSQz3PeKviyeFIzDTjlWxQQIl2lQ0kXbgRG52HobHr3P7XDs
IgEjOP+nJjAmdHWG6BuVTKQp0qAjz1rfdEKGGIsCgYAHRY1SLFUxXNmS2DVDHxPC
bwiAU+erjNB7OFhjtLI0/rKMTcb8AqnWJfGh3bi6bjrimpfmZQbiyTxhQvurggQd
v89j1mQmI0VbjWjFxO0H4r+CeQzMCjjmFwJjgnQ1gDVFQfnQ8X6ndXzM/ErOI+3V
QI5XA4B26u4ygT0oF/AJlwKBgQCPgd12BqL/CZumJD/JYuh73AbavWxpdERf65Ep
C1YVIutFLDQhGaoFeNV0Fp3a7sIxlCkVPrkvDHDCgY+vkMYhaV4IOvgmCNyuMh/s
Y5VqgDh3U5Va0xbGsT9bqE4mm+xMamFM/otDKqeiTDxpTBHyLhpm0qoG8LLkupfR
+BYvLQKBgQCgeT04JrrwOPkPsoHLHHVIIry4yBaZX0CIx2c27TuIdZj3WbOZAKc6
ZnZP7Th46h7CTQ2gaOb3spSJFG4WnZn4XGmWkCzK8NqQB37EoLrsBip5aF+GoGde
yh4Na6AwxB/1ZqW6YeM41bEpxGnRjlrqaWAPCsENiHDYvlXULnEH9g==
-----END RSA PRIVATE KEY-----
EOD;

    private const INVALID_PUBLIC = <<<EOD
-----BEGIN PUBLIC KEY-----
@IIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAni/LGPF1NqOqOULFOzyW
r5f0objZvaXYkngkEC/w5pvJlTzcIBtIgBZg4Bx6hh43XcfGTXf/mPpASL6xQ7j/
8SwHAF1DYqjb/vY9oi0+oE65GR0ruGrV7EhjQ6wKMsi1EuuJHDlFFdolVuCCOeML
zCAzNakHhFljoJZd6yy7GLsFoCaKMMCTlLKfEW5lMuLKGS4TGOpreNGqdsBo+AHA
uM7/raCWO6hi9iH1CLH1Qr3v/HwYBq5uYGhShJrml6Fs6fX5iCXZeHEf2I56xasd
WyG+EU2pqprzyCGWWg1RYnI7gQpX3os76JdpebnnGsOV6lDFAG4Sy34VQkcwNCRj
jQIDAQAB
-----END PUBLIC KEY-----
EOD;

    protected Ssl $fixture;
    protected Ssl $fixtureInvalid;

    public function setUp(): void
    {
        $this->fixture = new Ssl(
            self::PRIVATE,
            self::PUBLIC
        );
        $this->fixtureInvalid = new Ssl(
            self::INVALID_PRIVATE,
            self::INVALID_PUBLIC
        );
    }

    public function testGetPrivate(): void
    {
        $result = $this->fixture->private;

        $this->assertIsString($result);
    }

    public function testGetPublic(): void
    {
        $result = $this->fixture->public;

        $this->assertIsString($result);
    }

    public function testEncrypt(): void
    {
        $result = $this->fixture->encrypt('Foo bar');

        $this->assertIsString($result);
    }

    public function testEncryptInvalid(): void
    {
        $this->expectException(NotCompliant::class);
        $this->fixtureInvalid->encrypt('Foo bar');
    }

    public function testEncryptInvalidBis(): void
    {
        $this->expectException(NotCompliant::class);
        $this->fixtureInvalid->encrypt('');
    }

    public function testDecrypt(): void
    {
        $result = $this->fixture->decrypt(
            $this->fixture->encrypt('Foo bar')
        );

        $this->assertIsString($result);
    }

    public function testDecryptInvalid(): void
    {
        $this->expectException(NotCompliant::class);

        $result = $this->fixtureInvalid->decrypt(
            $this->fixture->encrypt('Foo bar')
        );
    }
}

<?php

declare(strict_types=1);

namespace Test\Token;

use Phant\DataStructure\Token\Jwt;
use Phant\Error\NotCompliant;

final class JwtTest extends \PHPUnit\Framework\TestCase
{
    public const PRIVATE_KEY = <<<EOD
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

    public const PUBLIC_KEY = <<<EOD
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

    public function testInterface(): void
    {
        $jwt = Jwt::encode(
            self::PRIVATE_KEY,
            [
                'foo' => 'bar',
            ],
            1
        );

        $this->assertIsString((string)$jwt);
        $this->assertIsString($jwt->value);

        $payload = $jwt->decode(self::PUBLIC_KEY);

        $this->assertIsArray($payload);
        $this->assertArrayHasKey('foo', $payload);
        $this->assertEquals('bar', $payload['foo']);
    }

    public function testNotCompliantExpiration(): void
    {
        $this->expectException(NotCompliant::class);

        (new Jwt('eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJmb28iOiJiYXIiLCJpYXQiOjE2NTAwMTU2OTUsImV4cCI6MTY1MDAxNTY5Nn0.dAGjGeS5iCgYplBsp-ES2xu6fNwUyv3JAxSso6IpJlFSgx7r_d9mvkkPdeOAArMGVbcwCk6MUEqa32cyh_0TB8kse49DJ58m4-xfNazc7fkF9WwqrKA08CqBsDfALIsrqsaHkSqvRAgn-UZkWVKp1SoCN9xFLNiYl2_LUJvwwFQ'))
            ->decode(self::PUBLIC_KEY);
    }

    public function testNotCompliantSignature(): void
    {
        $this->expectException(NotCompliant::class);

        (new Jwt('eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJmb28iOiJiYXIiLCJpYXQiOjE2NTAwMTYyOTgsImV4cCI6MTY1MDAxNjI5OX0.fiyJAOgDqx3t5825xyndVDj04j-REJh9JtvhMMS7bUpyX7MuKdekkzKVe65Vzo6U0rGkTiTAD3_q1G1OfhlXXlHPWtmYd3AHhGNMclP_uVszSx2XUK9_0kKF0rw5BU7I4JVVXDyAM9OovDlWJ9DZlXGLYRjadSvSzzroRhLGWEI'))
            ->decode(self::PUBLIC_KEY);
    }
}

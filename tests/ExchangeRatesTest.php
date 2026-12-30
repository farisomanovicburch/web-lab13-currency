<?php
use PHPUnit\Framework\TestCase;
use App\ExchangeRates;

class ExchangeRatesTest extends TestCase
{
    public function testSummarizeExtractsRequestedRates(): void
    {
        $raw = [
            'amount' => 1.0,
            'base'   => 'EUR',
            'date'   => '2026-12-30',
            'rates'  => [
                'USD' => 1.04567,
                'GBP' => 0.83123,
                'CAD' => 1.50,
            ],
        ];

        $result = ExchangeRates::summarize($raw, ['USD', 'GBP']);

        $this->assertSame('EUR', $result['base']);
        $this->assertSame('2026-12-30', $result['date']);
        $this->assertSame(['USD' => 1.0457, 'GBP' => 0.8312], $result['rates']);
    }

    public function testSummarizeThrowsOnInvalidPayload(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ExchangeRates::summarize(['foo' => 'bar']);
    }

    public function testConvertCalculatesRoundedAmount(): void
    {
        $this->assertSame(209.14, ExchangeRates::convert(200, 'USD', ['USD' => 1.0457]));
    }

    public function testConvertThrowsOnUnknownCurrency(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ExchangeRates::convert(100, 'XYZ', ['USD' => 1.0457]);
    }
}
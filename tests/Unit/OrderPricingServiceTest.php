<?php

namespace Tests\Unit;

use App\Services\OrderPricingService;
use PHPUnit\Framework\TestCase;

class OrderPricingServiceTest extends TestCase
{
    public function test_hitung_ongkos_kirim_berbagai_jenis(): void
    {
        $this->assertSame(15000, OrderPricingService::hitungOngkosKirim('instan', 50000));
        $this->assertSame(10000, OrderPricingService::hitungOngkosKirim('same_day', 50000));
        $this->assertSame(7000, OrderPricingService::hitungOngkosKirim('reguler', 149999));
        $this->assertSame(0, OrderPricingService::hitungOngkosKirim('reguler', 150000));
        $this->assertSame(0, OrderPricingService::hitungOngkosKirim('ambil_di_toko', 10000));
        $this->assertSame(0, OrderPricingService::hitungOngkosKirim('tidak_dikenal', 50000));
    }

    public function test_hitung_item_subtotal_dan_format_rupiah(): void
    {
        $this->assertSame(42000, OrderPricingService::hitungItemSubtotal(28000, 1.5));
        $this->assertSame(56000, OrderPricingService::hitungItemSubtotal(28000, 2));
        $this->assertSame('Rp 150.000', OrderPricingService::rupiah(150000));
    }
}

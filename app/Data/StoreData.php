<?php

namespace App\Data;

class StoreData
{
    public static function categories(): array
    {
        return [
            ['id' => 'phones',     'name' => 'Phones & Tablets',  'count' => 142],
            ['id' => 'laptops',    'name' => 'Laptops & Desktops', 'count' => 86],
            ['id' => 'audio',      'name' => 'Audio',              'count' => 73],
            ['id' => 'gaming',     'name' => 'Gaming',             'count' => 64],
            ['id' => 'components', 'name' => 'PC Components',      'count' => 198],
            ['id' => 'wearables',  'name' => 'Wearables',          'count' => 41],
        ];
    }

    public static function products(): array
    {
        $u = fn($id, $w = 800) => "https://images.unsplash.com/photo-{$id}?w={$w}&q=80&auto=format&fit=crop";

        return [
            ['id'=>'p-01','cat'=>'phones','name'=>'Aether 15 Pro — Titanium','price'=>1199,'was'=>1299,'rating'=>4.8,'reviews'=>1284,'tag'=>'NEW','desc'=>'Forged in Grade-5 titanium. 6.7" Liquid Retina XDR display. The Aether 15 Pro is engineered for those who refuse to compromise.','stock'=>24,'colors'=>['#2A281F','#FAF8F2','#A38C5C','#B33A1A'],'images'=>[$u('1592750475338-74b7b21085ab'),$u('1511707171634-5f897ff02aa9'),$u('1601784551446-20c9e07cdbdb'),$u('1605236453806-6ff36851218e')]],
            ['id'=>'p-02','cat'=>'phones','name'=>'Aether 15 — Skyline Blue','price'=>899,'was'=>null,'rating'=>4.7,'reviews'=>942,'tag'=>'BESTSELLER','desc'=>'Lighter, faster, brighter. Ceramic Shield protection and a new dual-camera system.','stock'=>56,'colors'=>['#2C4A6B','#FAF8F2','#2A281F'],'images'=>[$u('1601784551446-20c9e07cdbdb'),$u('1605236453806-6ff36851218e'),$u('1592286927505-1def25115558')]],
            ['id'=>'p-03','cat'=>'phones','name'=>'Slate Tab 13" — M3','price'=>1099,'was'=>null,'rating'=>4.6,'reviews'=>384,'tag'=>null,'desc'=>"A tablet that thinks it's a workstation. 13-inch tandem OLED, M3 silicon.",'stock'=>12,'colors'=>['#2A281F','#9C988A','#FAF8F2'],'images'=>[$u('1561154464-82e9adf32764'),$u('1585790050230-5dd28404ccb9'),$u('1542751110-97427bbecf20')]],
            ['id'=>'p-04','cat'=>'phones','name'=>'Mini Phone — Compact 5G','price'=>549,'was'=>649,'rating'=>4.5,'reviews'=>612,'tag'=>'SAVE 15%','desc'=>'One-hand. All hours.','stock'=>38,'colors'=>['#FAF8F2','#2A281F'],'images'=>[$u('1592286927505-1def25115558'),$u('1574755393849-623942496936')]],
            ['id'=>'l-01','cat'=>'laptops','name'=>'Mesa 14 Pro — M3 Max','price'=>2499,'was'=>null,'rating'=>4.9,'reviews'=>521,'tag'=>'NEW','desc'=>'Studio-grade performance in a 14-inch chassis. Up to 22 hours of battery life.','stock'=>8,'colors'=>['#2A281F','#9C988A'],'images'=>[$u('1517336714731-489689fd1ca8'),$u('1496181133206-80ce9b88a853'),$u('1593642632559-0c6d3fc62b89'),$u('1611078489935-0cb964de46d6')]],
            ['id'=>'l-02','cat'=>'laptops','name'=>'Mesa Air 13 — Stargazer','price'=>1199,'was'=>1299,'rating'=>4.8,'reviews'=>1856,'tag'=>null,'desc'=>'Thin. Light. Fanless. The Mesa Air redefines portable computing.','stock'=>31,'colors'=>['#2A281F','#FAF8F2','#A38C5C'],'images'=>[$u('1496181133206-80ce9b88a853'),$u('1517336714731-489689fd1ca8'),$u('1611078489935-0cb964de46d6')]],
            ['id'=>'l-03','cat'=>'laptops','name'=>'Workshop Mini — Compact PC','price'=>799,'was'=>null,'rating'=>4.6,'reviews'=>218,'tag'=>null,'desc'=>'Pocket-sized workstation. Surprising power.','stock'=>22,'colors'=>['#FAF8F2','#2A281F'],'images'=>[$u('1593642632559-0c6d3fc62b89'),$u('1593305841991-05c297ba4575')]],
            ['id'=>'l-04','cat'=>'laptops','name'=>'Forge 16 — Gaming Notebook','price'=>1899,'was'=>null,'rating'=>4.7,'reviews'=>432,'tag'=>'HOT','desc'=>'RTX 4080. 240Hz QHD+. Vapor chamber cooling.','stock'=>14,'colors'=>['#2A281F'],'images'=>[$u('1603302576837-37561b2e2302'),$u('1611078489935-0cb964de46d6'),$u('1541140532154-b024d705b90a')]],
            ['id'=>'a-01','cat'=>'audio','name'=>'Halo Over-Ear — ANC','price'=>349,'was'=>399,'rating'=>4.8,'reviews'=>2103,'tag'=>'BESTSELLER','desc'=>'30 hours. World-class noise cancellation. Studio-tuned drivers.','stock'=>64,'colors'=>['#2A281F','#FAF8F2','#A38C5C'],'images'=>[$u('1505740420928-5e560c06d30e'),$u('1583394838336-acd977736f90'),$u('1545127398-14699f92334b'),$u('1546435770-a3e426bf472b')]],
            ['id'=>'a-02','cat'=>'audio','name'=>'Halo Buds Pro 2','price'=>199,'was'=>null,'rating'=>4.7,'reviews'=>1432,'tag'=>null,'desc'=>'True wireless. Spatial audio. 8-hour battery.','stock'=>102,'colors'=>['#FAF8F2','#2A281F'],'images'=>[$u('1606220588913-b3aacb4d2f46'),$u('1572569511254-d8f925fe2cbb'),$u('1590658268037-6bf12165a8df')]],
            ['id'=>'a-03','cat'=>'audio','name'=>'Boom Lab Speaker — Cobalt','price'=>279,'was'=>null,'rating'=>4.6,'reviews'=>488,'tag'=>null,'desc'=>'Room-filling sound, room-filling style.','stock'=>27,'colors'=>['#2C4A6B','#2A281F','#FAF8F2'],'images'=>[$u('1608043152269-423dbba4e7e1'),$u('1545454675-3531b543be5d'),$u('1558537348-c0f8e733989d')]],
            ['id'=>'a-04','cat'=>'audio','name'=>'Studio Monitor — XLR Pair','price'=>599,'was'=>null,'rating'=>4.9,'reviews'=>192,'tag'=>'PRO','desc'=>'Reference-grade studio monitors for serious work.','stock'=>9,'colors'=>['#2A281F'],'images'=>[$u('1558379850-46c2ca81a05f'),$u('1487215078519-e21cc028cb29')]],
            ['id'=>'g-01','cat'=>'gaming','name'=>'Aether Console — Bundle','price'=>549,'was'=>null,'rating'=>4.8,'reviews'=>982,'tag'=>'BUNDLE','desc'=>'Next-gen console with two controllers and three blockbuster titles.','stock'=>18,'colors'=>['#FAF8F2','#2A281F'],'images'=>[$u('1606144042614-b2417e99c4e3'),$u('1612287230202-1ff1d85d1bdf'),$u('1592840496694-26d035b52b48')]],
            ['id'=>'g-02','cat'=>'gaming','name'=>'Pulse Controller — Wireless','price'=>79,'was'=>null,'rating'=>4.7,'reviews'=>1322,'tag'=>null,'desc'=>'Haptic triggers. Adaptive feedback. 24-hour battery.','stock'=>87,'colors'=>['#FAF8F2','#2A281F','#B33A1A'],'images'=>[$u('1592840496694-26d035b52b48'),$u('1580327344181-c1163234e5a0'),$u('1593305841991-05c297ba4575')]],
            ['id'=>'g-03','cat'=>'gaming','name'=>'Forge Mechanical Keyboard 75%','price'=>169,'was'=>199,'rating'=>4.8,'reviews'=>743,'tag'=>'SAVE 15%','desc'=>'Hot-swap switches. Aluminum chassis. Customizable RGB.','stock'=>42,'colors'=>['#2A281F','#FAF8F2'],'images'=>[$u('1587829741301-dc798b83add3'),$u('1595044426077-d36d9236d54a'),$u('1541140532154-b024d705b90a')]],
            ['id'=>'g-04','cat'=>'gaming','name'=>'Apex Mouse — 8K Hz','price'=>149,'was'=>null,'rating'=>4.7,'reviews'=>588,'tag'=>null,'desc'=>'8000Hz polling. 30K DPI sensor. 58g.','stock'=>64,'colors'=>['#2A281F','#FAF8F2'],'images'=>[$u('1527814050087-3793815479db'),$u('1615663245857-ac93bb7c39e7')]],
            ['id'=>'c-01','cat'=>'components','name'=>'Titan GPU — 16GB','price'=>899,'was'=>null,'rating'=>4.6,'reviews'=>312,'tag'=>'NEW','desc'=>'Cool, quiet, and capable. Ray tracing without the heat.','stock'=>11,'colors'=>['#2A281F'],'images'=>[$u('1591488320449-011701bb6704'),$u('1587202372634-32705e3bf49c'),$u('1555680202-c86f0e12f086')]],
            ['id'=>'c-02','cat'=>'components','name'=>'Forge Motherboard X870E','price'=>449,'was'=>null,'rating'=>4.7,'reviews'=>187,'tag'=>null,'desc'=>'PCIe 5.0. DDR5-8000. Three M.2 slots.','stock'=>23,'colors'=>['#2A281F'],'images'=>[$u('1518770660439-4636190af475'),$u('1555680202-c86f0e12f086')]],
            ['id'=>'c-03','cat'=>'components','name'=>'Core CPU — 16-Thread','price'=>379,'was'=>429,'rating'=>4.8,'reviews'=>522,'tag'=>null,'desc'=>'16 threads of pure throughput. AM5 socket.','stock'=>38,'colors'=>['#FAF8F2'],'images'=>[$u('1555680202-c86f0e12f086'),$u('1591488320449-011701bb6704')]],
            ['id'=>'c-04','cat'=>'components','name'=>'Vault SSD 4TB Gen5','price'=>499,'was'=>null,'rating'=>4.9,'reviews'=>412,'tag'=>null,'desc'=>'14,000 MB/s reads. 12,500 MB/s writes.','stock'=>47,'colors'=>['#2A281F'],'images'=>[$u('1597872200969-2b65d56bd16b'),$u('1601737487795-dab272f52420')]],
            ['id'=>'w-01','cat'=>'wearables','name'=>'Halo Watch Sport — 45mm','price'=>429,'was'=>null,'rating'=>4.7,'reviews'=>1188,'tag'=>null,'desc'=>'GPS. ECG. Always-on Retina. Built for the run.','stock'=>52,'colors'=>['#2A281F','#FAF8F2','#A38C5C'],'images'=>[$u('1546435770-a3e426bf472b'),$u('1523275335684-37898b6baf30'),$u('1579586337278-3befd40fd17a')]],
            ['id'=>'w-02','cat'=>'wearables','name'=>'Ring Pulse — Titanium','price'=>299,'was'=>null,'rating'=>4.5,'reviews'=>273,'tag'=>'NEW','desc'=>'Sleep, recovery, and HR — invisibly worn.','stock'=>26,'colors'=>['#2A281F','#A38C5C'],'images'=>[$u('1611591437281-460bfbe1220a')]],
        ];
    }

    public static function find(string $id): ?array
    {
        return collect(self::products())->firstWhere('id', $id);
    }

    public static function byCategory(string $catId): array
    {
        return array_values(array_filter(self::products(), fn($p) => $p['cat'] === $catId));
    }

    public static function featured(): array
    {
        return array_slice(self::products(), 0, 5);
    }

    public static function popular(): array
    {
        return array_slice(self::products(), 5, 8);
    }
}

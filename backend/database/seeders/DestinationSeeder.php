<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Destination::create([
            'name' => 'Global',
            'flag_path' => 'flags/IR.svg',
            'price_category' => null,
            'description' => 'Fedezd fel Európát egyetlen bérlettel – utazz szabadon 33 európai ország vasúthálózatán!',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Nagy-Britannia',
            'flag_path' => 'flags/GB.svg',
            'price_category' => 'A',
            'description' => 'Fedezd fel London nyüzsgését, a skót felföldet és a festői brit vidéket kényelmesen vonattal.',
            'image_path' => 'promo/interrail-onecountrypass-great-britain-hero.jpg',
        ]);

        Destination::create([
            'name' => 'Skandinávia',
            'flag_path' => null,
            'price_category' => 'A',
            'description' => 'Utazz végig Észak-Európa leglenyűgözőbb fjordjain, erdein és modern fővárosain egyetlen bérlettel.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Norvégia',
            'flag_path' => 'flags/NO.svg',
            'price_category' => 'B',
            'description' => 'Lélegzetelállító fjordok, havas hegycsúcsok és a világ egyik legszebb panorámavasútja vár rád.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Spanyolország',
            'flag_path' => 'flags/ES.svg',
            'price_category' => 'B',
            'description' => 'Napsütötte tengerpartok, pezsgő kultúra és nagysebességű vasúti kapcsolatok Madridtól Barcelonáig.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Svédország',
            'flag_path' => 'flags/SE.svg',
            'price_category' => 'B',
            'description' => 'Fedezd fel Stockholm szigetvilágát, a végtelen tavakat és a skandináv dizájn otthonát vonattal.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Svájc',
            'flag_path' => 'flags/CH.svg',
            'price_category' => 'B',
            'description' => 'Világhírű pontosságú alpesi vasútvonalak, kristálytiszta tavak és felejthetetlen hegyi panorámák.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Ausztria',
            'flag_path' => 'flags/AT.svg',
            'price_category' => 'C',
            'description' => 'Császári elegancia Bécsben, alpesi falvak Hallstattnál és kényelmes vasúti utazás az Alpok szívében.',
            'image_path' => 'promo/austria_hallstatt.jpg',
        ]);

        Destination::create([
            'name' => 'Franciaország',
            'flag_path' => 'flags/FR.svg',
            'price_category' => 'C',
            'description' => 'Párizs ikonikus utcái, a Loire-völgy kastélyai és a francia Riviéra gyors és kényelmes vonatokkal.',
            'image_path' => 'promo/interrail-onecountrypass-france-hero.jpg',
        ]);

        Destination::create([
            'name' => 'Olaszország',
            'flag_path' => 'flags/IT.svg',
            'price_category' => 'C',
            'description' => 'Róma, Firenze, Velence és a napsütötte tengerpartok gazdag gasztronómiával és történelemmel.',
            'image_path' => 'promo/interrail-onecountrypass-italy-hero.jpg',
        ]);

        Destination::create([
            'name' => 'Benelux',
            'flag_path' => null,
            'price_category' => 'D',
            'description' => 'Belgium, Hollandia és Luxemburg hangulatos csatornái, történelmi városai és kiváló vasúthálózata.',
            'image_path' => 'promo/belgium_rozenhoedkaai_canal.jpg',
        ]);

        Destination::create([
            'name' => 'Dánia',
            'flag_path' => 'flags/DK.svg',
            'price_category' => 'D',
            'description' => 'Koppenhága színes kikötői, kerékpáros kultúra és skandináv nyugalom egy könnyen bejárható országban.',
            'image_path' => 'promo/denmark_nyhavn.jpg',
        ]);

        Destination::create([
            'name' => 'Finnország',
            'flag_path' => 'flags/FI.svg',
            'price_category' => 'D',
            'description' => 'Az ezer tó országa, modern dizájn Helsinkiben és az északi fény varázsa Lappföldön.',
            'image_path' => 'promo/finland_northern_lights.jpg',
        ]);

        Destination::create([
            'name' => 'Írország',
            'flag_path' => 'flags/IE.svg',
            'price_category' => 'D',
            'description' => 'Zöldellő dombok, drámai tengerparti sziklák és barátságos pubok Dublin és Galway között.',
            'image_path' => 'promo/ireland_cliff_of_moher.jpg',
        ]);

        Destination::create([
            'name' => 'Csehország',
            'flag_path' => 'flags/CZ.svg',
            'price_category' => 'E',
            'description' => 'Prága mesebeli hídjai, középkori kisvárosok és sűrű vasúthálózat Közép-Európa szívében.',
            'image_path' => 'promo/czech_republic_prague.jpg',
        ]);

        Destination::create([
            'name' => 'Észtország',
            'flag_path' => 'flags/EE.svg',
            'price_category' => 'E',
            'description' => 'Tallinn középkori óvárosa, digitális innováció és nyugodt balti tengerparti tájak.',
            'image_path' => 'promo/estonia_tallinn.jpg',
        ]);

        Destination::create([
            'name' => 'Görögország',
            'flag_path' => 'flags/GR.svg',
            'price_category' => 'E',
            'description' => 'Ókori műemlékek, mediterrán hangulat és felejthetetlen élmények Athéntól Szalonikiig.',
            'image_path' => 'promo/interrail-onecountrypass-greekisland-hero.jpg',
        ]);

        Destination::create([
            'name' => 'Magyarország',
            'flag_path' => 'flags/HU.svg',
            'price_category' => 'E',
            'description' => 'Budapest lenyűgöző panorámája, a Balaton partja és gazdag termálfürdő-kultúra vonattal elérhetően.',
            'image_path' => 'promo/hungary_budapest.jpg',
        ]);

        Destination::create([
            'name' => 'Portugália',
            'flag_path' => 'flags/PT.svg',
            'price_category' => 'E',
            'description' => 'Lisszabon és Porto dombjai, az Atlanti-óceán partvidéke és festői vasúti útvonalak.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Románia',
            'flag_path' => 'flags/RO.svg',
            'price_category' => 'E',
            'description' => 'A Kárpátok vadregényes hegyei, történelmi erdélyi városok és élénk fővárosi élet Bukarestben.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Bulgária',
            'flag_path' => 'flags/BG.svg',
            'price_category' => 'F',
            'description' => 'A Rila-hegység tavai, a Fekete-tenger partja és évszázados történelmi emlékek.',
            'image_path' => 'promo/bulgaria_seven_rila_lakes.jpg',
        ]);

        Destination::create([
            'name' => 'Észak-Macedónia',
            'flag_path' => 'flags/MK.svg',
            'price_category' => 'F',
            'description' => 'Hegyi tájak, az Ohridi-tó kristálytiszta vize és változatos balkáni kultúra.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Horvátország',
            'flag_path' => 'flags/HR.svg',
            'price_category' => 'F',
            'description' => 'Az Adriai-tenger partvidéke, a Plitvicei-tavak és történelmi városok Zágrábtól Splitig.',
            'image_path' => 'promo/croatia_plitvice_lakes.jpg',
        ]);

        Destination::create([
            'name' => 'Lengyelország',
            'flag_path' => 'flags/PL.svg',
            'price_category' => 'F',
            'description' => 'Krakkó óvárosa, Varsó modern negyedei és a balti tengerpart kiváló vasúti összeköttetéssel.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Lettország',
            'flag_path' => 'flags/LV.svg',
            'price_category' => 'F',
            'description' => 'Riga szecessziós építészete, hosszú homokos tengerpartok és érintetlen balti erdők.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Litvánia',
            'flag_path' => 'flags/LT.svg',
            'price_category' => 'F',
            'description' => 'Vilnius barokk óvárosa, középkori várak és hangulatos természeti tájak a Baltikumban.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Szerbia',
            'flag_path' => 'flags/RS.svg',
            'price_category' => 'F',
            'description' => 'Belgrád pezsgő hangulata, a Duna menti erődök és vendégszerető balkáni városok.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Szlovákia',
            'flag_path' => 'flags/SK.svg',
            'price_category' => 'F',
            'description' => 'A Magas-Tátra csúcsai, középkori várak és Pozsony barátságos óvárosa könnyen elérhetően.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Szlovénia',
            'flag_path' => 'flags/SI.svg',
            'price_category' => 'F',
            'description' => 'Ljubljana hangulatos utcái, a Bledi-tó és az Alpoktól az Adriáig nyúló változatos táj.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Törökország',
            'flag_path' => 'flags/TR.svg',
            'price_category' => 'F',
            'description' => 'Európa és Ázsia találkozása Isztambulban, gazdag történelem és modern vasúti összeköttetések.',
            'image_path' => null,
        ]);

        Destination::create([
            'name' => 'Németország',
            'flag_path' => 'flags/DE.svg',
            'price_category' => 'G',
            'description' => 'Berlin, München és Hamburg nagysebességű ICE vonatokkal, kastélyokkal és pezsgő kultúrával.',
            'image_path' => 'promo/germany_oberbaum_bridge.jpg',
        ]);
    }
}

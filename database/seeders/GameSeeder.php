<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class GameSeeder extends Seeder
{
    public function run()
    {
        DB::table('games')->insert([    
    [
        'title' => 'Counter-Strike 2',
        'description' => 'Counter-Strike 2, Counter-Strike serisinin en yeni oyunudur. Taktiksel nişancı oyununu olağanüstü grafikler ve yeni özelliklerle sunar.',
        'image' => 'cs 2.jpg',
        'genre' => 'Birinci Şahıs Nişancı',
        'release_date' => '2023-08-23',
        'developer' => 'Valve',
        'price' => 0, // Ücretsiz
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/730/CounterStrike_2/',
        'trailer_url' => 'https://www.youtube.com/watch?v=c80dVYcL69E',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => json_encode([
            'cs 2 -1.jpg',
            'cs2.jpg',
        ]), // Birden fazla görsel
    ],
    [
        'title' => 'Elden Ring',
        'description' => 'Elden Ring, FromSoftware tarafından geliştirilen, zorlu oynanışı ve etkileyici açık dünya tasarımı ile tanınan karanlık fantezi aksiyon RPG oyunudur.',
        'image' => 'elden ring.jpg',
        'genre' => 'Aksiyon RPG',
        'release_date' => '2022-02-25',
        'developer' => 'FromSoftware',
        'price' => 1559.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/1245620/ELDEN_RING/',
        'trailer_url' => 'https://www.youtube.com/watch?v=AKXiKBnzpBQ',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Age of Empires IV',
        'description' => 'Age of Empires IV, tarihi savaşlar ve medeniyet kurma odaklı bir gerçek zamanlı strateji oyunudur.',
        'image' => 'age of empires 4.jpg',
        'genre' => 'Gerçek Zamanlı Strateji',
        'release_date' => '2021-10-28',
        'developer' => 'Relic Entertainment',
        'price' => 779.61, // TL
        'pegi'=> 12,
        'game_url'=> 'https://store.steampowered.com/app/1466860/Age_of_Empires_IV_Anniversary_Edition/',
        'trailer_url' => 'https://www.youtube.com/watch?v=QFlVNtGJVDU',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Grand Theft Auto V',
        'description' => 'Grand Theft Auto V, Rockstar Games tarafından geliştirilen, Los Santos adlı kurgusal şehirde geçen açık dünya aksiyon-macera oyunudur.',
        'image' => 'gta 5.jpg',
        'genre' => 'Aksiyon-Macera',
        'release_date' => '2013-09-17',
        'developer' => 'Rockstar Games',
        'price' => 1169.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/3240220/Grand_Theft_Auto_V_Enhanced/',
        'trailer_url' => 'https://www.youtube.com/watch?v=3DBrG2YjqQA',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Mafia 1: Definitive Edition',
        'description' => 'Mafia 1: Definitive Edition, orijinal Mafia oyununu modernleştirilmiş görseller ve yenilenmiş oynanış ile sunan bir remake\'dir.',
        'image' => 'mafia definitive edition.jpg',
        'genre' => 'Aksiyon-Macera',
        'release_date' => '2020-09-25',
        'developer' => 'Hangar 13',
        'price' => 1559.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/1030840/Mafia_Definitive_Edition/',
        'trailer_url' => 'https://www.youtube.com/watch?v=s2lGEhSlOTY',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Forza Horizon 5',
        'description' => 'Forza Horizon 5, Meksika\'nın geniş ve canlı bir şekilde yeniden yaratıldığı açık dünya yarış oyunudur.',
        'image' => 'Forza Horizon 5.jpg',
        'genre' => 'Yarış',
        'release_date' => '2021-11-09',
        'developer' => 'Playground Games',
        'price' => 1278.42, // TL
        'pegi'=> 3,
        'game_url'=> 'https://store.steampowered.com/app/1551360/Forza_Horizon_5/',
        'trailer_url' => 'https://www.youtube.com/watch?v=Rv7xLt5yNsM', // Trailer URL
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'EA Sports FC 25',
        'description' => 'EA Sports FC 25, EA Sports futbol serisinin en son sürümüdür ve yeni oyun mekanikleri ile futbolseverlere keyifli bir deneyim sunar.',
        'image' => 'FC 25.jpg',
        'genre' => 'Spor',
        'release_date' => '2023-09-29',
        'developer' => 'EA Sports',
        'price' => 2729.61, // TL
        'pegi'=> 3,
        'game_url'=> 'https://store.steampowered.com/app/2669320/EA_SPORTS_FC_25/',
        'trailer_url' => 'https://www.youtube.com/watch?v=pBM2xyco_Kg', // Trailer URL
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'NBA 2K25',
        'description' => 'NBA 2K25, popüler basketbol simülasyon serisinin son oyunudur. Gerçekçi oyun deneyimi, geliştirilmiş grafikler ve NBA severler için yeni özellikler sunar.',
        'image' => 'NBA 2k25.jpg',
        'genre' => 'Spor',
        'release_date' => '2025-09-01',
        'developer' => 'Visual Concepts',
        'price' => 2729.61, // TL
        'pegi'=> 3,
        'game_url'=> 'https://store.steampowered.com/app/2878980/NBA_2K25/',
        'trailer_url' => 'https://www.youtube.com/watch?v=qx0A921z8mA',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],

    [
        'title' => 'PUBG: Battlegrounds',
        'description' => 'PUBG: Battlegrounds, oyuncuların her biri için hayatta kalmaya çalıştığı, gittikçe küçülen bir haritada savaşarak son hayatta kalan olmayı amaçladığı bir battle royale oyunudur.',
        'image' => 'PUBG.jpg',
        'genre' => 'Battle Royale',
        'release_date' => '2017-12-20',
        'developer' => 'PUBG Corporation',
        'price' => 0.00, // Ücretsiz
        'pegi'=> 16,
        'game_url'=> 'https://store.steampowered.com/app/578080/PUBG_BATTLEGROUNDS/',
        'trailer_url' => 'https://www.youtube.com/watch?v=_LTiEXMc5J0',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Rainbow Six Siege',
        'description' => 'Rainbow Six Siege, takım tabanlı bir taktiksel FPS oyunudur. Oyuncular, farklı operatörleri seçerek çeşitli görevleri yerine getirmeye çalışır.',
        'image' => 'Rainbow Six Siege.jpg',
        'genre' => 'Taktiksel FPS',
        'release_date' => '2015-12-01',
        'developer' => 'Ubisoft',
        'price' => 623.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/359550/Tom_Clancys_Rainbow_Six_Siege/',
        'trailer_url' => 'https://www.youtube.com/watch?v=KlbLLRdg9u8',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Red Dead Redemption 2',
        'description' => 'Red Dead Redemption 2, bir açık dünya aksiyon-macera oyunudur. Oyuncular, Arthur Morgan adlı bir haydutun hikayesine katılarak vahşi batıda hayatta kalmaya çalışır.',
        'image' => 'Red Dead Redemption 2.jpg',
        'genre' => 'Aksiyon-Macera, Açık Dünya, Zengin Hikaye',
        'release_date' => '2018-10-26',
        'developer' => 'Rockstar Games',
        'price' => 2339.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/1174180/Red_Dead_Redemption_2/',
        'trailer_url' => 'https://www.youtube.com/watch?v=HVRzx17WHVk',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Half-Life 2',
        'description' => 'Half-Life 2, birinci şahıs nişancı türünde bir aksiyon oyunudur. Oyuncular, Gordon Freeman olarak, düşmanlara karşı mücadele ederken aynı zamanda gizli bir komployu ortaya çıkarmaya çalışır.',
        'image' => 'Half Life 2.jpg',
        'genre' => 'Aksiyon, Birinci Şahıs',
        'release_date' => '2004-11-16',
        'developer' => 'Valve',
        'price' => 226.2, // TL
        'pegi'=> 16,
        'game_url'=> 'https://store.steampowered.com/app/220/HalfLife_2/',
        'trailer_url' => 'https://www.youtube.com/watch?v=UKA7JkV51Jw',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],

        [
        'title' => 'Sons of the Forest',
        'description' => 'Sons of the Forest, hayatta kalma korku oyunudur. Oyuncular, gizemli bir ormanda hayatta kalmaya çalışırken, korkunç yaratıklarla karşılaşır ve gizemleri çözmeye çalışır.',
        'image' => 'Sons of The Forest.jpg',
        'genre' => 'Hayatta Kalma, Korku',
        'release_date' => '2023-02-23',
        'developer' => 'Endnight Games',
        'price' => 585, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/1326470/Sons_Of_The_Forest/',
        'trailer_url' => 'https://www.youtube.com/watch?v=IwvhH3islZw',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'The Elder Scrolls V: Skyrim Special Edition',
        'description' => 'The Elder Scrolls V: Skyrim Special Edition, açık dünya RPG türünde bir oyundur. Oyuncular, Dragonborn olarak, Skyrim\'deki ejderhaları öldürerek ve farklı görevleri tamamlayarak dünyayı kurtarmaya çalışır.',
        'image' => 'Skyrim.jpg',
        'genre' => 'Aksiyon, RPG, Açık Dünya, Macera',
        'release_date' => '2016-10-28',
        'developer' => 'Bethesda Game Studios',
        'price' => 936, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/489830/The_Elder_Scrolls_V_Skyrim_Special_Edition/',
        'trailer_url' => 'https://www.youtube.com/watch?v=lTjRZ__-278',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'League of Legends',
        'description' => 'League of Legends, bir MOBA oyunudur. Oyuncular, çeşitli şampiyonlardan birini seçerek, rakip takımlarına karşı mücadele ederler. Hedef, rakiplerin üssünü yok etmektir.',
        'image' => 'Lol.jpg',
        'genre' => 'MOBA',
        'release_date' => '2009-10-27',
        'developer' => 'Riot Games',
        'price' => 0, // Ücretsiz
        'pegi'=> 12,
        'game_url'=> 'https://www.leagueoflegends.com/tr-tr/',
        'trailer_url' => 'https://www.youtube.com/watch?v=ZHhqwBwmRkI',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Mount and Blade II: Bannerlord',
        'description' => 'Mount and Blade II: Bannerlord, açık dünya aksiyon RPG ve strateji oyunudur. Oyuncular, büyük bir imparatorluğa sahip olabilmek için savaşlara katılır ve kendi krallıklarını kurarlar.',
        'image' => 'M&B 2 Bannerlord.jpg',
        'genre' => 'Aksiyon, RPG, Strateji',
        'release_date' => '2020-03-30',
        'developer' => 'TaleWorlds Entertainment',
        'price' => 780, // TL
        'pegi'=> 16,
        'game_url'=> 'https://store.steampowered.com/app/261550/Mount__Blade_II_Bannerlord/',
        'trailer_url' => 'https://www.youtube.com/watch?v=PxjDGRV2GKU',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'S.T.A.L.K.E.R. 2: Heart of Chornobyl',
        'description' => 'S.T.A.L.K.E.R. 2: Heart of Chornobyl, açık dünya hayatta kalma ve korku oyunudur. Zona\'da geçen bu oyunda, oyuncular mutasyona uğramış yaratıklara karşı hayatta kalmaya çalışırken, gizemli olayları çözmek zorundadırlar.',
        'image' => 'Stalker 2.jpg',
        'genre' => 'Hayatta Kalma, Korku, FPS',
        'release_date' => '2023-12-01',
        'developer' => 'GSC Game World',
        'price' => 1676.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/1643320/STALKER_2_Heart_of_Chornobyl/',
        'trailer_url' => 'https://www.youtube.com/watch?v=1dHmayETd4c',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Diablo IV',
        'description' => 'Diablo IV, efsanevi aksiyon RPG serisinin en yeni oyunudur. Karanlık dünyada, şeytani güçlere karşı savaşan oyuncular, farklı sınıflar ile karakterlerini geliştirerek büyük bir maceraya atılır.',
        'image' => 'Diablo4.jpg',
        'genre' => 'Aksiyon, RPG',
        'release_date' => '2023-06-06',
        'developer' => 'Blizzard Entertainment',
        'price' => 1949.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/2344520/Diablo_IV/',
        'trailer_url' => 'https://www.youtube.com/watch?v=tS0OtYyW384',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Hades',
        'description' => 'Hades, roguelike aksiyon RPG oyunudur. Yunan mitolojisinden ilham alan bu oyunda, oyuncular yeraltı dünyasında hayatta kalmaya çalışırken, bir yandan da babası Hades\'in tuzaklarını aşmaya çalışır.',
        'image' => 'Hades.jpg',
        'genre' => 'Aksiyon, Roguelike',
        'release_date' => '2020-09-17',
        'developer' => 'Supergiant Games',
        'price' => 139.61, // TL
        'pegi'=> 12,
        'game_url'=> 'https://store.steampowered.com/app/1145360/Hades/',
        'trailer_url' => 'https://www.youtube.com/watch?v=91t0ha9x0AE',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'The Last of Us Part I',
        'description' => 'The Last of Us Part I, post-apokaliptik bir dünyada hayatta kalmaya çalışan Joel ve Ellie\'nin hikayesini anlatan aksiyon-macera oyunudur. Zorlu hayatta kalma koşulları ve etkileyici hikayesiyle dikkat çeker.',
        'image' => 'Last of Us Part 1.jpg',
        'genre' => 'Aksiyon, Macera',
        'release_date' => '2022-09-02',
        'developer' => 'Naughty Dog',
        'price' => 2339.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/1888930/The_Last_of_Us_Part_I/',
        'trailer_url' => 'https://www.youtube.com/watch?v=X_cPTeiGMxA',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],

        [
        'title' => 'Frostpunk 2',
        'description' => 'Frostpunk 2, zorlu hayatta kalma ve şehir kurma öğelerini içeren bir strateji oyunudur. Buz devrimi sonrası, insanlığın hayatta kalabilmesi için yeni bir toplum kurmaya çalışan oyuncular, kaynak yönetimi ve zorlu seçimlerle karşı karşıya kalacaklardır.',
        'image' => 'Frostpunk 2.jpg',
        'genre' => 'Strateji, Hayatta Kalma',
        'release_date' => '2024-12-01',
        'developer' => '11 bit studios',
        'price' => 818.61, // TL
        'pegi'=> 16,
        'game_url'=> 'https://store.steampowered.com/app/1601580/Frostpunk_2/',
        'trailer_url' => 'https://www.youtube.com/watch?v=BuvJAcptUd0',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Battlefield 1',
        'description' => 'Battlefield 1, I. Dünya Savaşı\'nda geçen birinci şahıs nişancı oyunudur. Büyük savaş alanlarında, farklı cephelerde savaşırken oyuncular, tarihi bir dönemi ve çok çeşitli silahları deneyimleyecekler.',
        'image' => 'Battlefield 1.jpg',
        'genre' => 'FPS, Aksiyon',
        'release_date' => '2016-10-21',
        'developer' => 'DICE',
        'price' => 1559.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/1238840/Battlefield_1/',
        'trailer_url' => 'https://www.youtube.com/watch?v=P-UciWUiIXY',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Valorant',
        'description' => 'Valorant, takımlara dayalı birinci şahıs nişancı oyunudur. Oyuncular, benzersiz yeteneklere sahip ajanları kontrol ederek, strateji ve nişan alma becerilerini kullanarak rakip takımları yenmeye çalışırlar.',
        'image' => 'Valorant.jpg',
        'genre' => 'FPS, Takım Tabanlı',
        'release_date' => '2020-06-02',
        'developer' => 'Riot Games',
        'price' => 0, // Ücretsiz
        'pegi'=> 16,
        'game_url'=> 'https://playvalorant.com/tr-tr/?gad_source=1&gad_campaignid=10161919184&gbraid=0AAAAADidvFxLvcZs8dXYRS7LxoCqADkWf&gclid=EAIaIQobChMImeO585HQjQMV9AMGAB3mITmREAAYASAAEgI6WPD_BwE&gclsrc=aw.ds',
        'trailer_url' => 'https://www.youtube.com/watch?v=e_E9W2vsRbQ',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Assassin\'s Creed Valhalla',
        'description' => 'Assassin\'s Creed Valhalla, Vikinglerin İngiltere\'yi fethetme hikayesini anlatan aksiyon-macera oyunudur. Oyuncular, Eivor adlı bir Viking savaşçısını kontrol ederek, savaşlar yapar, keşifler yapar ve geniş bir açık dünyada özgürce hareket ederler.',
        'image' => 'AC Valhalla.jpg',
        'genre' => 'Aksiyon-Macera, RPG',
        'release_date' => '2020-11-10',
        'developer' => 'Ubisoft',
        'price' => 1871.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/2208920/Assassins_Creed_Valhalla/',
        'trailer_url' => 'https://www.youtube.com/watch?v=rKjUAWlbTJk',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Euro Truck Simulator 2',
        'description' => 'Euro Truck Simulator 2, Avrupa\'da büyük bir kamyon sürücüsünü kontrol ettiğiniz ve lojistik şirketinizi büyütmeye çalıştığınız bir simülasyon oyunudur. Gerçekçi haritalar, yük taşımacılığı ve araç özelleştirme özellikleriyle dikkat çeker.',
        'image' => 'Ets2.jpg',
        'genre' => 'Simülasyon',
        'release_date' => '2012-10-19',
        'developer' => 'SCS Software',
        'price' => 393.51, // TL
        'pegi'=> 3,
        'game_url'=> 'https://store.steampowered.com/app/227300/Euro_Truck_Simulator_2/',
        'trailer_url' => 'https://www.youtube.com/watch?v=5uvwfskYwl0',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],

    [
        'title' => 'TEKKEN 8',
        'description' => 'TEKKEN 8, ünlü dövüş oyunu serisinin en son halkasıdır. Karakterler arasındaki dövüşlerin daha hızlı ve dinamik hale geldiği bu oyunda, oyuncular serinin ikonik karakterleriyle mücadele ederler.',
        'image' => 'Tekken 8.jpg',
        'genre' => 'Dövüş',
        'release_date' => '2024-03-15',
        'developer' => 'Bandai Namco Studios',
        'price' => 1559.61, // TL
        'pegi'=> 16,
        'game_url'=> 'https://store.steampowered.com/app/1778820/TEKKEN_8/',
        'trailer_url' => 'https://www.youtube.com/watch?v=2hPuRQz6IlM',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Fallout 4',
        'description' => 'Fallout 4, post-apokaliptik bir dünyada geçen açık dünya RPG oyunudur. Oyuncular, kıyamet sonrası Boston\'u keşfederken, hayatta kalmak ve kaybolan ailesini bulmak için çeşitli görevleri tamamlar.',
        'image' => 'Fallout 4.jpg',
        'genre' => 'RPG, Aksiyon-Macera',
        'release_date' => '2015-11-10',
        'developer' => 'Bethesda Game Studios',
        'price' => 467.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/377160/Fallout_4/',
        'trailer_url' => 'https://www.youtube.com/watch?v=XW7Of3g2JME',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Valheim',
        'description' => 'Valheim, İskandinav mitolojisinden ilham alan bir hayatta kalma ve keşif oyunudur. Oyuncular, prosedürel olarak oluşturulmuş bir dünyada canavarlarla savaşır, kaynak toplar ve kendi üslerini inşa ederler.',
        'image' => 'Valheim.jpg',
        'genre' => 'Hayatta Kalma, Açık Dünya',
        'release_date' => '2021-02-02',
        'developer' => 'Iron Gate Studio',
        'price' => 514.41, // TL (20 USD × 39 TL)
        'pegi'=> 12,
        'game_url'=> 'https://store.steampowered.com/app/892970/Valheim/',
        'trailer_url' => 'https://www.youtube.com/watch?v=liQLtCLq3tc',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    
        [
        'title' => 'Batman: Arkham Knight',
        'description' => 'Batman: Arkham Knight, Rocksteady Studios tarafından geliştirilen açık dünya aksiyon-macera oyunudur. Oyuncular, Gotham City\'yi tehdit eden Scarecrow ve Arkham Knight\'a karşı mücadele eden Batman\'i kontrol eder.',
        'image' => 'Batman Arkham Knight.jpg',
        'genre' => 'Aksiyon, Macera',
        'release_date' => '2015-06-23',
        'developer' => 'Rocksteady Studios',
        'price' => 779.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/208650/Batman_Arkham_Knight/',
        'trailer_url' => 'https://www.youtube.com/watch?v=dxa34RatmSc',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => 'Far Cry 6',
        'description' => 'Far Cry 6, oyuncuları Karayipler\'de geçen kurgusal bir ada ülkesi olan Yara\'da bir gerilla savaşının içine sürüklüyor. Oyunda diktatörlüğe karşı mücadele eden Dani Rojas karakterini yönetiyorsunuz.',
        'image' => 'Far cry 6.jpg',
        'genre' => 'Aksiyon, Açık Dünya',
        'release_date' => '2021-10-07',
        'developer' => 'Ubisoft Toronto',
        'price' => 1871.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/2369390/Far_Cry_6/',
        'trailer_url' => 'https://www.youtube.com/watch?v=-IJuKT1mHO8',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],
    [
        'title' => "Baldur's Gate 3",
        'description' => "Baldur's Gate 3, zengin hikayesi ve derin rol yapma mekanikleriyle efsanevi Baldur's Gate serisinin devamıdır. Stratejik savaşlar ve özgür seçimler sunar.",
        'image' => 'Baldurs Gate III.jpg',
        'genre' => 'Rol Yapma Oyunu',
        'release_date' => '2023-08-03',
        'developer' => 'Larian Studios',
        'price' => 1364.61, // TL
        'pegi'=> 18,
        'game_url'=> 'https://store.steampowered.com/app/1086940/Baldurs_Gate_3/',
        'trailer_url' => 'https://www.youtube.com/watch?v=1T22wNvoNiU',
        'created_at' => now(),
        'updated_at' => now(),
        'average_rating' => null,
        'images' => null
    ],

    [
    'title' => 'God of War',
    'description' => 'God of War, eski Yunan tanrıları ve mitolojisi ile dolu bir aksiyon-macera oyunudur. Oyuncular, Kratos adlı savaşçıyı kontrol eder ve oğlu Atreus ile birlikte yeni dünyalarda keşif yaparken tanrılarla ve canavarlarla savaşa girerler. Zorlu dövüşler ve derin bir hikaye sunar.',
    'image' => 'GOW.jpg',
    'genre' => 'Aksiyon, Macera , Zengin Hikaye',
    'release_date' => '2018-04-20',
    'developer' => 'Santa Monica Studio',
    'price' => 1129.61, // TL
    'pegi'=> 18,
    'game_url'=> 'https://store.steampowered.com/app/1593500/God_of_War/',
    'trailer_url' => 'https://www.youtube.com/watch?v=K0u_kAWLJOA',
    'created_at' => now(),
    'updated_at' => now(),
    'average_rating' => 9.5,
    'images' => null
    ]
        ]);
    }
}











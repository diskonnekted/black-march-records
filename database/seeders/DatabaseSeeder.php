<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin User
        User::create([
            'name' => 'diskonnekted',
            'email' => 'admin@blackmarch.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // 2. Seed Settings
        Setting::setValue('site_name', 'Black March');
        Setting::setValue('whatsapp_number', '6281328128315');
        Setting::setValue('social_links', [
            'instagram' => 'https://instagram.com/blackmarch',
            'discogs' => 'https://www.discogs.com/user/oksigenhitam/collection',
            'tokopedia' => 'https://www.tokopedia.com/blackmarch'
        ]);
        Setting::setValue('theme_config', [
            'glow' => true,
            'accents' => '#8b0000',
            'particles' => true,
            'tagline' => 'Where antiquity meets darkness'
        ]);
        Setting::setValue('seo_meta', [
            'description' => 'Black March - Premium esoteric artifacts, ritual items, and extreme occult music releases on Vinyl, CD, and Tape.',
            'keywords' => 'black metal vinyl, occult antiques, esoteric ritual objects, baphomet statue, dark ambient tape, discogs indonesia'
        ]);

        // 3. Seed Categories
        $antiqueCat = Category::create([
            'name' => 'Antiques & Esoterica',
            'slug' => 'antiques-esoterica',
            'type' => 'antique',
            'icon' => 'skull',
            'description' => 'Sacred, occult, and ritual artifacts selected for their historic, aesthetic, and esoteric significance.'
        ]);

        $musicCat = Category::create([
            'name' => 'Music Records',
            'slug' => 'music-records',
            'type' => 'record',
            'icon' => 'music',
            'description' => 'Analog extreme music catalog focusing on Black Metal, Dark Ambient, Occult Rock, and Dungeon Synth.'
        ]);

        // Subcategories for Antiques
        $patung = Category::create([
            'name' => 'Patung Altar & Ritual',
            'slug' => 'patung-altar-ritual',
            'type' => 'antique',
            'parent_id' => $antiqueCat->id,
            'icon' => 'ankh',
            'description' => 'Patung perwujudan entitas, dewa-dewi kuno, dan simbol okultisme.'
        ]);

        $hiolo = Category::create([
            'name' => 'Hiolo & Pedupaan',
            'slug' => 'hiolo-pedupaan',
            'type' => 'antique',
            'parent_id' => $antiqueCat->id,
            'icon' => 'fire',
            'description' => 'Pedupaan antik logam, perunggu, dan keramik untuk ritual aromatik.'
        ]);

        $electronicCollectibles = Category::create([
            'name' => 'Vintage Electronics & Audio',
            'slug' => 'vintage-electronics-audio',
            'type' => 'antique',
            'parent_id' => $antiqueCat->id,
            'icon' => 'bolt',
            'description' => 'Vintage analog meters, studio condenser microphones, and audiophile DIY kits.'
        ]);

        $modelKits = Category::create([
            'name' => 'Collectible Model Kits',
            'slug' => 'collectible-model-kits',
            'type' => 'antique',
            'parent_id' => $antiqueCat->id,
            'icon' => 'puzzle-piece',
            'description' => 'Military armor tank models and detailed gundam mechas.'
        ]);

        // Subcategories for Music Records
        $vinyl = Category::create([
            'name' => 'Vinyl (LP)',
            'slug' => 'vinyl-lp',
            'type' => 'record',
            'parent_id' => $musicCat->id,
            'icon' => 'disc',
            'description' => 'Piringan hitam/vinyl rilis eksklusif, rare, dan limited editions.'
        ]);

        $cd = Category::create([
            'name' => 'Compact Disc (CD)',
            'slug' => 'compact-disc',
            'type' => 'record',
            'parent_id' => $musicCat->id,
            'icon' => 'circle',
            'description' => 'Rilisan audio CD Jewel Case, Digipak, dan Box Set.'
        ]);

        $cassette = Category::create([
            'name' => 'Cassette Tape',
            'slug' => 'cassette-tape',
            'type' => 'record',
            'parent_id' => $musicCat->id,
            'icon' => 'sliders',
            'description' => 'Kaset pita analog untuk sensasi lo-fi mentah khas black metal bawah tanah.'
        ]);

        // 4. Seed Products
        // A. Vinyl Records
        Product::create([
            'name' => 'Caverne – Aux Frontières Du Monde (Vinyl LP)',
            'slug' => 'caverne-aux-frontieres-du-monde-lp',
            'description' => 'Aux Frontières Du Monde by French Black Metal project Caverne. Released on Northern Heritage. Heavy jacket with uncoated texture spot varnish, includes lyrics booklet. Recorded in six days.',
            'category_id' => $vinyl->id,
            'price' => 500000,
            'stock' => 1,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1539628399213-d6aa89c93074?q=80&w=800'],
            'tags' => ['black-metal', 'vinyl', 'caverne', 'france', 'northern-heritage'],
            'is_featured' => true,
            'specs' => [
                'artist' => 'Caverne',
                'album' => 'Aux Frontières Du Monde',
                'label' => 'Northern Heritage',
                'catalog_number' => 'NH-101',
                'year' => 2017,
                'country' => 'France',
                'format' => ['Vinyl', 'LP', 'Album'],
                'genre' => ['Black Metal'],
                'style' => ['Atmospheric Black Metal'],
                'media_grading' => 'Mint (M)',
                'sleeve_grading' => 'Mint (M)',
                'notes' => 'Heavy jacket with uncoated texture spot varnish, includes lyrics booklet. Recorded in six days.',
                'tracklist' => [
                    ['position' => 'A1', 'title' => 'Le Glaive', 'duration' => ''],
                    ['position' => 'A2', 'title' => 'Moisson Eternelle', 'duration' => ''],
                    ['position' => 'A3', 'title' => "Rys D'Or Et Coquecigrues", 'duration' => ''],
                    ['position' => 'B1', 'title' => 'Sentiers Nouveaux', 'duration' => ''],
                    ['position' => 'B2', 'title' => 'Amertume (Petit Matin Et Gueule De Bois)', 'duration' => ''],
                    ['position' => 'B3', 'title' => "...Si Loin Qu'Elle En A Peur", 'duration' => '']
                ]
            ]
        ]);

        Product::create([
            'name' => 'Zemial – I Am The Dark (7" Vinyl)',
            'slug' => 'zemial-i-am-the-dark-7-vinyl',
            'description' => 'Rare 7 inch black metal vinyl release by Greek legend Zemial.',
            'category_id' => $vinyl->id,
            'price' => 300000,
            'stock' => 1,
            'condition' => 'used',
            'media' => ['https://images.unsplash.com/photo-1603048588665-791ca8aea617?q=80&w=800'],
            'tags' => ['black-metal', 'vinyl', '7inch', 'zemial'],
            'specs' => [
                'artist' => 'Zemial',
                'album' => 'I Am The Dark',
                'format' => ['Vinyl', '7"', 'Single'],
                'genre' => ['Black Metal'],
                'year' => 2000,
                'label' => 'Iron Pegasus Records'
            ]
        ]);

        Product::create([
            'name' => 'Drowning The Light – Dead Soul Requiem (7" Vinyl)',
            'slug' => 'drowning-the-light-dead-soul-requiem-7-vinyl',
            'description' => 'Atmospheric Australian Black/Death Metal EP by Drowning The Light.',
            'category_id' => $vinyl->id,
            'price' => 270000,
            'stock' => 2,
            'condition' => 'used',
            'media' => ['https://images.unsplash.com/photo-1542208998-f6dbbb27a72f?q=80&w=800'],
            'tags' => ['black-metal', 'death-metal', 'vinyl', 'drowning-the-light'],
            'specs' => [
                'artist' => 'Drowning The Light',
                'album' => 'Dead Soul Requiem',
                'format' => ['Vinyl', '7"'],
                'genre' => ['Black Metal', 'Death Metal']
            ]
        ]);

        Product::create([
            'name' => 'Houwitser – March To Die (7" Vinyl)',
            'slug' => 'houwitser-march-to-die-7-vinyl',
            'description' => 'Extreme death/black metal single release by Dutch project Houwitser.',
            'category_id' => $vinyl->id,
            'price' => 200000,
            'stock' => 1,
            'condition' => 'used',
            'media' => ['https://images.unsplash.com/photo-1583244964261-2dbdb5e7144e?q=80&w=800'],
            'tags' => ['death-metal', 'black-metal', 'vinyl', 'houwitser'],
            'specs' => [
                'artist' => 'Houwitser',
                'album' => 'March To Die',
                'format' => ['Vinyl', '7"'],
                'genre' => ['Black Metal', 'Death Metal']
            ]
        ]);

        // B. CD Albums
        Product::create([
            'name' => 'Darkthrone – A Blaze In The Northern Sky (CD)',
            'slug' => 'darkthrone-a-blaze-in-the-northern-sky-cd',
            'description' => 'Dedicated to Euronymous. Recorded at Creative Studios, August 1991. Blueprint for True Black Metal.',
            'category_id' => $cd->id,
            'price' => 400000,
            'stock' => 2,
            'condition' => 'used',
            'media' => ['https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=800'],
            'tags' => ['black-metal', 'cd', 'darkthrone', 'norway', 'classic'],
            'specs' => [
                'artist' => 'Darkthrone',
                'album' => 'A Blaze In The Northern Sky',
                'label' => 'Peaceville Records',
                'catalog_number' => 'CDVILEM 28',
                'year' => 1992,
                'country' => 'Norway',
                'format' => ['CD', 'Album'],
                'genre' => ['Black Metal'],
                'style' => ['Second Wave Black Metal'],
                'media_grading' => 'Very Good Plus (VG+)',
                'sleeve_grading' => 'Very Good Plus (VG+)',
                'notes' => 'Dedicated to Euronymous. Recorded at Creative Studios, August 1991. Blueprint for True Black Metal.'
            ]
        ]);

        Product::create([
            'name' => 'Vinterland – Welcome My Last Chapter (CD Limited Edition)',
            'slug' => 'vinterland-welcome-my-last-chapter-cd',
            'description' => 'Originally titled "Wings Of Sorrow". Spain Temple Of Darkness Reissue. Masterclass in dramatic, atmospheric melodic black metal.',
            'category_id' => $cd->id,
            'price' => 750000,
            'stock' => 1,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1514525253161-7a46d19cd819?q=80&w=800'],
            'tags' => ['black-metal', 'cd', 'vinterland', 'melodic-black-metal', 'rare'],
            'is_featured' => true,
            'specs' => [
                'artist' => 'Vinterland',
                'album' => 'Welcome My Last Chapter',
                'label' => 'Temple Of Darkness Records',
                'catalog_number' => 'TOD020',
                'year' => 2010,
                'country' => 'Spain',
                'format' => ['CD', 'Album', 'Limited Edition', 'Reissue', 'Remastered'],
                'genre' => ['Black Metal'],
                'style' => ['Melodic Black Metal'],
                'media_grading' => 'Mint (M)',
                'sleeve_grading' => 'Mint (M)',
                'notes' => 'Originally titled "Wings Of Sorrow". Masterclass in dramatic, atmospheric melodic black metal.',
                'tracklist' => [
                    ['position' => '1', 'title' => 'Our Dawn Of Glory', 'duration' => '6:09'],
                    ['position' => '2', 'title' => "I'm An Other In The Night", 'duration' => '7:05'],
                    ['position' => '3', 'title' => 'So Far Beyond... (The Great Vastforest)', 'duration' => '3:31'],
                    ['position' => '4', 'title' => 'A Castle So Crystal Clear', 'duration' => '5:28'],
                    ['position' => '5', 'title' => 'As I Behold The Dying Sun', 'duration' => '6:14'],
                    ['position' => '6', 'title' => 'Vinterskogen', 'duration' => '3:57'],
                    ['position' => '7', 'title' => 'Still The Night Is Awake', 'duration' => '3:30'],
                    ['position' => '8', 'title' => 'A Vinter Breeze', 'duration' => '4:49'],
                    ['position' => '9', 'title' => 'Wings Of Sorrow', 'duration' => '8:57']
                ]
            ]
        ]);

        Product::create([
            'name' => 'Arckanum – Kostogher (CD Digibook)',
            'slug' => 'arckanum-kostogher-cd',
            'description' => 'Kostogher CD Digibook. Intimately apocalyptic slice of blackness. One of Arckanum\'s fastest and best records.',
            'category_id' => $cd->id,
            'price' => 350000,
            'stock' => 1,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=800'],
            'tags' => ['black-metal', 'cd', 'arckanum', 'sweden', 'digibook'],
            'specs' => [
                'artist' => 'Arckanum',
                'album' => 'Kostogher',
                'label' => 'Debemur Morti Productions',
                'year' => 2009,
                'country' => 'Sweden',
                'format' => ['CD', 'Album', 'Digibook'],
                'genre' => ['Black Metal'],
                'style' => ['Raw Black Metal', 'Atmospheric Black Metal'],
                'media_grading' => 'Mint (M)',
                'sleeve_grading' => 'Mint (M)',
                'notes' => 'Limited edition digibook. Recorded at High Tech Trinity Studio, Mora, Sweden, Autumn 1995.',
                'tracklist' => [
                    ['position' => '1', 'title' => 'Skoghens Minnen Vækks', 'duration' => '7:07'],
                    ['position' => '2', 'title' => 'Yvir Min Diupe Marder', 'duration' => '4:43'],
                    ['position' => '3', 'title' => 'Øþegarðr (Del II)', 'duration' => '4:08'],
                    ['position' => '4', 'title' => 'Þæn Sum Fran Griften Gangar', 'duration' => '3:59'],
                    ['position' => '5', 'title' => 'Et Sorghetog', 'duration' => '2:43'],
                    ['position' => '6', 'title' => 'Gamall Uvermark', 'duration' => '3:39'],
                    ['position' => '7', 'title' => 'Oþer Trulhøyghda', 'duration' => '8:08'],
                    ['position' => '8', 'title' => 'Gangar For Raþan Vinder', 'duration' => '4:00'],
                    ['position' => '9', 'title' => 'Bedrøvelse', 'duration' => '5:11'],
                    ['position' => '10', 'title' => 'Ir Bister Ensaminhet Iagh Ugla', 'duration' => '3:56'],
                    ['position' => '11', 'title' => 'Græmelse Ok Væ', 'duration' => '3:55'],
                    ['position' => '12', 'title' => 'Kri Til Dødha Daghi', 'duration' => '6:22']
                ]
            ]
        ]);

        Product::create([
            'name' => 'Taake – Taake (Self-Titled CD)',
            'slug' => 'taake-taake-s-t-cd',
            'description' => 'Self-titled 4th full-length studio album. Features ice-cold Norwegian melodies and true black metal sound.',
            'category_id' => $cd->id,
            'price' => 300000,
            'stock' => 2,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1470225620780-dba8ba36b745?q=80&w=800'],
            'tags' => ['black-metal', 'cd', 'taake', 'norway'],
            'specs' => [
                'artist' => 'Taake',
                'album' => 'Taake',
                'label' => 'Dark Essence Records',
                'catalog_number' => 'KAR043',
                'year' => 2008,
                'country' => 'Norway',
                'format' => ['CD', 'Album', 'Enhanced'],
                'genre' => ['Black Metal'],
                'style' => ['True Norwegian Black Metal']
            ]
        ]);

        Product::create([
            'name' => 'Horna – Haudankylmyyden Mailla (CD)',
            'slug' => 'horna-haudankylmyyden-mailla-cd',
            'description' => 'Recorded between December 1997 and 1998. Limited digipak edition with 12-page booklet.',
            'category_id' => $cd->id,
            'price' => 245000,
            'stock' => 1,
            'condition' => 'used',
            'media' => ['https://images.unsplash.com/photo-1446057032654-9d8885b73968?q=80&w=800'],
            'tags' => ['black-metal', 'cd', 'horna', 'finland'],
            'specs' => [
                'artist' => 'Horna',
                'album' => 'Haudankylmyyden Mailla',
                'label' => 'Woodcut Records',
                'year' => 2000,
                'country' => 'Finland',
                'format' => ['CD', 'Album', 'Digipak'],
                'genre' => ['Black Metal'],
                'style' => ['Dark Ambient Black Metal'],
                'media_grading' => 'Very Good Plus (VG+)'
            ]
        ]);

        Product::create([
            'name' => 'Archgoat – Heavenly Vulga (Christ\'s Last Rites) CD',
            'slug' => 'archgoat-heavenly-vulga-cd',
            'description' => 'Extreme ritualistic Black/Death Metal mini-album by Finland legends Archgoat.',
            'category_id' => $cd->id,
            'price' => 280000,
            'stock' => 3,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1509248961158-e54f6934749c?q=80&w=800'],
            'tags' => ['black-metal', 'death-metal', 'cd', 'archgoat', 'finland'],
            'specs' => [
                'artist' => 'Archgoat',
                'album' => "Heavenly Vulga (Christ's Last Rites)",
                'format' => ['CD', 'Mini-Album'],
                'genre' => ['Black Metal', 'Death Metal']
            ]
        ]);

        Product::create([
            'name' => 'Aluk Todolo – Occult Rock (CD)',
            'slug' => 'aluk-todolo-occult-rock-cd',
            'description' => 'Fascinating instrumental occult rock/industrial black metal release by French masters Aluk Todolo.',
            'category_id' => $cd->id,
            'price' => 300000,
            'stock' => 1,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1514525253161-7a46d19cd819?q=80&w=800'],
            'tags' => ['occult-rock', 'black-metal', 'cd', 'aluk-todolo', 'france'],
            'specs' => [
                'artist' => 'Aluk Todolo',
                'album' => 'Occult Rock',
                'format' => ['CD', 'Album'],
                'genre' => ['Occult Rock', 'Black Metal']
            ]
        ]);

        // C. Indonesian Black Metal CDs
        Product::create([
            'name' => 'Fromhell – 巫峽王朝 Dynasty (CD)',
            'slug' => 'fromhell-dynasty-cd',
            'description' => 'Occult thematic Black Metal release by Indonesian band Fromhell.',
            'category_id' => $cd->id,
            'price' => 180000,
            'stock' => 2,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1534447677768-be436bb09401?q=80&w=800'],
            'tags' => ['black-metal', 'indonesia-black-metal', 'cd', 'fromhell'],
            'specs' => [
                'artist' => 'Fromhell',
                'album' => '巫峽王朝 Dynasty',
                'format' => ['CD', 'Album'],
                'genre' => ['Black Metal'],
                'country' => 'Indonesia'
            ]
        ]);

        Product::create([
            'name' => 'Fromhell – Fromhell (Cassette Tape)',
            'slug' => 'fromhell-fromhell-cassette',
            'description' => 'Self-titled album by Fromhell on analog cassette tape format.',
            'category_id' => $cassette->id,
            'price' => 225000,
            'stock' => 1,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1532274402911-5a369e4c4bb5?q=80&w=800'],
            'tags' => ['black-metal', 'indonesia-black-metal', 'cassette', 'fromhell'],
            'specs' => [
                'artist' => 'Fromhell',
                'album' => 'Fromhell',
                'format' => ['Cassette', 'Album'],
                'genre' => ['Black Metal'],
                'country' => 'Indonesia'
            ]
        ]);

        Product::create([
            'name' => 'Infinitas – Journey To Infinity (CD)',
            'slug' => 'infinitas-journey-to-infinity-cd',
            'description' => 'Cosmic atmospheric black metal by Indonesian project Infinitas.',
            'category_id' => $cd->id,
            'price' => 225000,
            'stock' => 2,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1462331940025-496dfbfc7564?q=80&w=800'],
            'tags' => ['black-metal', 'indonesia-black-metal', 'cd', 'infinitas'],
            'specs' => [
                'artist' => 'Infinitas',
                'album' => 'Journey To Infinity',
                'format' => ['CD', 'Album'],
                'genre' => ['Black Metal'],
                'country' => 'Indonesia'
            ]
        ]);

        Product::create([
            'name' => 'Vallendusk – Black Clouds Gathering (CD)',
            'slug' => 'vallendusk-black-clouds-gathering-cd',
            'description' => 'Melodic atmospheric black metal masterpiece by Jakarta-based band Vallendusk.',
            'category_id' => $cd->id,
            'price' => 350000,
            'stock' => 1,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1483702721041-b23de737a886?q=80&w=800'],
            'tags' => ['black-metal', 'atmospheric-black-metal', 'indonesia-black-metal', 'cd', 'vallendusk'],
            'specs' => [
                'artist' => 'Vallendusk',
                'album' => 'Black Clouds Gathering',
                'format' => ['CD', 'Album'],
                'genre' => ['Atmospheric Black Metal'],
                'country' => 'Indonesia'
            ]
        ]);

        Product::create([
            'name' => 'Vallendusk – Homeward Path (CD)',
            'slug' => 'vallendusk-homeward-path-cd',
            'description' => 'Beautiful melodic soundscapes and dark guitars. Classic Indonesian atmospheric black metal.',
            'category_id' => $cd->id,
            'price' => 150000,
            'stock' => 2,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1441974231531-c6227db76b6e?q=80&w=800'],
            'tags' => ['black-metal', 'atmospheric-black-metal', 'indonesia-black-metal', 'cd', 'vallendusk'],
            'specs' => [
                'artist' => 'Vallendusk',
                'album' => 'Homeward Path',
                'format' => ['CD', 'Album'],
                'genre' => ['Atmospheric Black Metal'],
                'country' => 'Indonesia'
            ]
        ]);

        Product::create([
            'name' => 'Sytris – Stronghold Of Wrath (CD)',
            'slug' => 'sytris-stronghold-of-wrath-cd',
            'description' => 'Aggressive raw black metal by Indonesian project Sytris.',
            'category_id' => $cd->id,
            'price' => 145000,
            'stock' => 4,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1533105079780-92b9be482077?q=80&w=800'],
            'tags' => ['black-metal', 'indonesia-black-metal', 'cd', 'sytris'],
            'specs' => [
                'artist' => 'Sytris',
                'album' => 'Stronghold Of Wrath',
                'format' => ['CD', 'Album'],
                'genre' => ['Black Metal'],
                'country' => 'Indonesia'
            ]
        ]);

        // D. Other Genres CDs
        Product::create([
            'name' => 'Kamelot – Poetry For The Poisoned (CD)',
            'slug' => 'kamelot-poetry-for-the-poisoned-cd',
            'description' => 'Symphonic / power progressive metal masterpiece with gothic elements.',
            'category_id' => $cd->id,
            'price' => 550000,
            'stock' => 1,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?q=80&w=800'],
            'tags' => ['power-metal', 'progressive-metal', 'cd', 'kamelot'],
            'specs' => [
                'artist' => 'Kamelot',
                'album' => 'Poetry For The Poisoned',
                'format' => ['CD', 'Album'],
                'genre' => ['Power Metal', 'Progressive Metal']
            ]
        ]);

        Product::create([
            'name' => 'Megadeth – Youthanasia (CD)',
            'slug' => 'megadeth-youthanasia-cd',
            'description' => 'Classic thrash metal release from 1994, featuring hit tracks like "A Tout Le Monde".',
            'category_id' => $cd->id,
            'price' => 155000,
            'stock' => 1,
            'condition' => 'used',
            'media' => ['https://images.unsplash.com/photo-1524567214260-904714468f5e?q=80&w=800'],
            'tags' => ['thrash-metal', 'heavy-metal', 'cd', 'megadeth'],
            'specs' => [
                'artist' => 'Megadeth',
                'album' => 'Youthanasia',
                'year' => 1994,
                'format' => ['CD', 'Album'],
                'genre' => ['Thrash Metal']
            ]
        ]);

        Product::create([
            'name' => 'Sepultura – Schizophrenia (CD)',
            'slug' => 'sepultura-schizophrenia-cd',
            'description' => 'Aggressive old school Brazilian death/thrash metal from 1987.',
            'category_id' => $cd->id,
            'price' => 225000,
            'stock' => 1,
            'condition' => 'used',
            'media' => ['https://images.unsplash.com/photo-1506157786151-b8491531f063?q=80&w=800'],
            'tags' => ['death-metal', 'thrash-metal', 'cd', 'sepultura'],
            'specs' => [
                'artist' => 'Sepultura',
                'album' => 'Schizophrenia',
                'year' => 1987,
                'format' => ['CD', 'Album'],
                'genre' => ['Death Metal', 'Thrash Metal']
            ]
        ]);

        Product::create([
            'name' => 'Yes – 90125 (CD)',
            'slug' => 'yes-90125-cd',
            'description' => 'Iconic 1983 progressive/pop rock album, featuring "Owner of a Lonely Heart".',
            'category_id' => $cd->id,
            'price' => 190000,
            'stock' => 1,
            'condition' => 'used',
            'media' => ['https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=800'],
            'tags' => ['progressive-rock', 'classic-rock', 'cd', 'yes'],
            'specs' => [
                'artist' => 'Yes',
                'album' => '90125',
                'year' => 1983,
                'format' => ['CD', 'Album'],
                'genre' => ['Progressive Rock', 'Art Rock']
            ]
        ]);

        // E. Antiques
        Product::create([
            'name' => 'Hiolo Asli Tibet Ukir Kuningan Kuno',
            'slug' => 'hiolo-asli-tibet-ukir-kuningan',
            'description' => 'Hiolo (alat pemutar doa / incense burner) asli Tibet dengan ukiran kuningan tradisional antik. Sangat istimewa dengan patina kuningan tua orisinil alami.',
            'category_id' => $hiolo->id,
            'price' => 2000000,
            'stock' => 1,
            'condition' => 'antique',
            'media' => ['https://images.unsplash.com/photo-1606744824163-985d376605aa?q=80&w=800'],
            'tags' => ['hiolo', 'kuningan', 'pedupaan', 'tibet', 'ritual'],
            'is_featured' => true,
            'specs' => [
                'era' => 'Vintage / Antique',
                'origin' => 'Tibet',
                'material' => ['Kuningan (Brass)'],
                'dimensions' => [
                    'height' => '16.0 cm',
                    'width' => '10.0 cm',
                    'depth' => '10.0 cm',
                    'weight' => '0.85 kg'
                ],
                'spiritual_significance' => 'Digunakan dalam ritual persembahan aromatik dan pembersihan energi negatif Buddhisme Tibet.',
                'condition_details' => 'Memiliki patina kuningan tua orisinil alami tanpa polesan modern.',
                'ritual_care_instructions' => 'Bersihkan sisa abu dupa secara periodik menggunakan kuas kering lembut.',
                'authenticity_cert' => false
            ]
        ]);

        Product::create([
            'name' => 'Vintage mA mili Ampere meter Weston',
            'slug' => 'vintage-ma-meter-weston',
            'description' => 'Alat ukur analog mili-ampere meter vintage dari pabrikan legendaris Weston. Estetika retro industrial yang sangat ikonik.',
            'category_id' => $electronicCollectibles->id,
            'price' => 350000,
            'stock' => 1,
            'condition' => 'antique',
            'media' => ['https://images.unsplash.com/photo-1581092160607-ee22621dd758?q=80&w=800'],
            'tags' => ['weston', 'volt-meter', 'analog', 'vintage-electronics'],
            'specs' => [
                'era' => 'Mid 20th Century (Circa 1950s)',
                'origin' => 'United States',
                'material' => ['Bakelite Case', 'Glass Face'],
                'dimensions' => [
                    'height' => '12.0 cm',
                    'width' => '12.0 cm',
                    'depth' => '6.0 cm',
                    'weight' => '0.45 kg'
                ],
                'spiritual_significance' => 'Non-spiritual. Relik teknologi era vakum tabung / analog awal.',
                'condition_details' => 'Kondisi fisik mulus, jarum bergerak lancar. Bakelite utuh tanpa retak.',
                'ritual_care_instructions' => 'Simpan di tempat kering terhindar dari kelembaban ekstrem.',
                'authenticity_cert' => false
            ]
        ]);

        // F. Audio Equipment & parts
        Product::create([
            'name' => 'Artesia AMC20 Studio Cardioid Condenser Microphone',
            'slug' => 'artesia-amc20-studio-microphone',
            'description' => 'High quality studio condenser recording microphone by Artesia. Model AMC20. Ideal for vocals and acoustic instrument tracking.',
            'category_id' => $electronicCollectibles->id,
            'price' => 950000,
            'stock' => 1,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1590602847861-f357a9332bbc?q=80&w=800'],
            'tags' => ['microphone', 'studio-gear', 'recording', 'artesia'],
            'specs' => [
                'era' => 'Modern',
                'origin' => 'United States / Brand',
                'material' => ['Metal Alloy Chassis'],
                'dimensions' => [
                    'height' => '18.0 cm',
                    'width' => '5.0 cm',
                    'depth' => '5.0 cm',
                    'weight' => '0.38 kg'
                ],
                'condition_details' => 'Baru (Brand New in Box). Lengkap dengan shockmount.',
                'ritual_care_instructions' => 'Simpan di drybox ketika tidak digunakan untuk menjaga sensitivitas kapsul kondenser.',
                'authenticity_cert' => false
            ]
        ]);

        Product::create([
            'name' => 'JCDQ11 Tube Stereo Amplifier KIT',
            'slug' => 'jcdq11-tube-stereo-amplifier-kit',
            'description' => 'JCDQ11 Tube 6N1 + 6P1 Valve Stereo Amplifier DIY KIT. Pure analog warmth for your vinyl and record playback.',
            'category_id' => $electronicCollectibles->id,
            'price' => 670000,
            'stock' => 1,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1616763355548-1b606f439f86?q=80&w=800'],
            'tags' => ['tube-amp', 'audiophile', 'diy', 'vacuum-tube'],
            'specs' => [
                'era' => 'Modern DIY Kit',
                'origin' => 'China',
                'material' => ['PCB Board', 'Tubes (6N1 + 6P1)'],
                'dimensions' => [
                    'height' => '8.0 cm',
                    'width' => '15.0 cm',
                    'depth' => '10.0 cm',
                    'weight' => '0.60 kg'
                ],
                'condition_details' => 'Unassembled DIY Kit. Tubes included (3 pcs).',
                'ritual_care_instructions' => 'Membutuhkan kemampuan solder elektronik dasar dan perakitan hati-hati.',
                'authenticity_cert' => false
            ]
        ]);

        Product::create([
            'name' => 'Capacitor PIO Russia Paper In Oil',
            'slug' => 'capacitor-pio-russia-paper-in-oil',
            'description' => 'Capacitor Paper In Oil (PIO) asli Russia untuk audio upgrade high-end. Memberikan karakter suara hangat khas analog.',
            'category_id' => $electronicCollectibles->id,
            'price' => 35000,
            'stock' => 10,
            'condition' => 'new',
            'media' => ['https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?q=80&w=800'],
            'tags' => ['capacitor', 'pio', 'russia', 'audio-parts'],
            'specs' => [
                'era' => 'Cold War Vintage Stock',
                'origin' => 'USSR / Russia',
                'material' => ['Aluminum Container', 'Paper In Oil'],
                'dimensions' => [
                    'height' => '4.0 cm',
                    'width' => '1.5 cm',
                    'depth' => '1.5 cm',
                    'weight' => '0.02 kg'
                ],
                'condition_details' => 'New Old Stock (NOS). Teruji penuh dan siap pakai.',
                'ritual_care_instructions' => 'Perhatikan polaritas dan tegangan kerja maksimum.',
                'authenticity_cert' => false
            ]
        ]);

        // G. Model Kits
        Product::create([
            'name' => 'Tiger Tank Military Model Kit 1/35',
            'slug' => 'tiger-tank-military-model-kit',
            'description' => 'Tiger Tank Military Model Kit scale 1/35. Highly detailed, professionally painted, featuring inner cockpit and crew compartments detail.',
            'category_id' => $modelKits->id,
            'price' => 550000,
            'stock' => 1,
            'condition' => 'used',
            'media' => ['https://images.unsplash.com/photo-1599819811279-d5ad9cccf838?q=80&w=800'],
            'tags' => ['model-kit', 'military-model', 'tiger-tank', 'scale-1-35'],
            'specs' => [
                'era' => 'WWII Era Subject',
                'origin' => 'Germany (Subject) / Painted Locally',
                'material' => ['Polystyrene Plastic', 'Acrylic Paints'],
                'dimensions' => [
                    'height' => '8.5 cm',
                    'width' => '10.5 cm',
                    'depth' => '24.0 cm',
                    'weight' => '0.35 kg'
                ],
                'condition_details' => 'Fully assembled and painted. Minor details completed with interior engine details.',
                'ritual_care_instructions' => 'Bersihkan hanya dengan semprotan udara bertekanan rendah atau kuas makeup lembut kering.',
                'authenticity_cert' => false
            ]
        ]);

        Product::create([
            'name' => 'MG Unicorn Destroy Mode Daban Bekas 1/100',
            'slug' => 'mg-unicorn-destroy-mode-daban-gundam',
            'description' => 'MG Unicorn Destroy Mode Gundam. Scale 1/100. Manufacturer: Daban. Fully assembled, secondhand condition.',
            'category_id' => $modelKits->id,
            'price' => 300000,
            'stock' => 1,
            'condition' => 'used',
            'media' => ['https://images.unsplash.com/photo-1534943485081-30f1464aa651?q=80&w=800'],
            'tags' => ['gundam', 'model-kit', 'robot', 'daban', 'scale-1-100'],
            'specs' => [
                'era' => 'Modern Sci-Fi Subject',
                'origin' => 'China (Daban)',
                'material' => ['Polystyrene Plastic'],
                'dimensions' => [
                    'height' => '21.0 cm',
                    'width' => '12.0 cm',
                    'depth' => '8.0 cm',
                    'weight' => '0.28 kg'
                ],
                'condition_details' => 'Secondhand (Bekas). Sudah dirakit rapi. Tidak ada patah.',
                'ritual_care_instructions' => 'Hindari terpapar sinar matahari langsung agar warna plastik tidak menguning.',
                'authenticity_cert' => false
            ]
        ]);
    }
}

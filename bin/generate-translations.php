#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Generate resources/lang/{locale}/launcher.php for every Filament locale.
 *
 * Usage: php bin/generate-translations.php
 */
$packageRoot = dirname(__DIR__);
$filamentLang = $packageRoot.'/vendor/filament/filament/resources/lang';

if (! is_dir($filamentLang)) {
    fwrite(STDERR, "Filament lang path not found: {$filamentLang}\n");
    exit(1);
}

$locales = array_values(array_filter(
    scandir($filamentLang) ?: [],
    fn (string $name): bool => $name !== '.' && $name !== '..' && is_dir("{$filamentLang}/{$name}"),
));

sort($locales);

/** @var array<string, array{applications: string, open: string, close: string, empty: string, current: string}> $translations */
$translations = [
    'en' => [
        'applications' => 'Applications',
        'open' => 'Open applications',
        'close' => 'Close applications',
        'empty' => 'No panels available.',
        'current' => 'Current',
    ],
    'am' => [
        'applications' => 'መተግበሪያዎች',
        'open' => 'መተግበሪያዎችን ክፈት',
        'close' => 'መተግበሪያዎችን ዝጋ',
        'empty' => 'ምንም ፓነሎች አይገኙም።',
        'current' => 'አሁን ያለ',
    ],
    'ar' => [
        'applications' => 'التطبيقات',
        'open' => 'فتح التطبيقات',
        'close' => 'إغلاق التطبيقات',
        'empty' => 'لا توجد لوحات متاحة.',
        'current' => 'الحالية',
    ],
    'az' => [
        'applications' => 'Tətbiqlər',
        'open' => 'Tətbiqləri aç',
        'close' => 'Tətbiqləri bağla',
        'empty' => 'Mövcud panel yoxdur.',
        'current' => 'Cari',
    ],
    'bg' => [
        'applications' => 'Приложения',
        'open' => 'Отвори приложения',
        'close' => 'Затвори приложения',
        'empty' => 'Няма налични панели.',
        'current' => 'Текущ',
    ],
    'bn' => [
        'applications' => 'অ্যাপ্লিকেশন',
        'open' => 'অ্যাপ্লিকেশন খুলুন',
        'close' => 'অ্যাপ্লিকেশন বন্ধ করুন',
        'empty' => 'কোনো প্যানেল নেই।',
        'current' => 'বর্তমান',
    ],
    'bs' => [
        'applications' => 'Aplikacije',
        'open' => 'Otvori aplikacije',
        'close' => 'Zatvori aplikacije',
        'empty' => 'Nema dostupnih panela.',
        'current' => 'Trenutni',
    ],
    'ca' => [
        'applications' => 'Aplicacions',
        'open' => 'Obrir aplicacions',
        'close' => 'Tancar aplicacions',
        'empty' => 'No hi ha panells disponibles.',
        'current' => 'Actual',
    ],
    'ckb' => [
        'applications' => 'بەرنامەکان',
        'open' => 'کردنەوەی بەرنامەکان',
        'close' => 'داخستنی بەرنامەکان',
        'empty' => 'هیچ پانێڵێک بەردەست نییە.',
        'current' => 'ئێستا',
    ],
    'cs' => [
        'applications' => 'Aplikace',
        'open' => 'Otevřít aplikace',
        'close' => 'Zavřít aplikace',
        'empty' => 'Nejsou k dispozici žádné panely.',
        'current' => 'Aktuální',
    ],
    'da' => [
        'applications' => 'Applikationer',
        'open' => 'Åbn applikationer',
        'close' => 'Luk applikationer',
        'empty' => 'Ingen paneler tilgængelige.',
        'current' => 'Nuværende',
    ],
    'de' => [
        'applications' => 'Anwendungen',
        'open' => 'Anwendungen öffnen',
        'close' => 'Anwendungen schließen',
        'empty' => 'Keine Panels verfügbar.',
        'current' => 'Aktuell',
    ],
    'el' => [
        'applications' => 'Εφαρμογές',
        'open' => 'Άνοιγμα εφαρμογών',
        'close' => 'Κλείσιμο εφαρμογών',
        'empty' => 'Δεν υπάρχουν διαθέσιμα πάνελ.',
        'current' => 'Τρέχον',
    ],
    'es' => [
        'applications' => 'Aplicaciones',
        'open' => 'Abrir aplicaciones',
        'close' => 'Cerrar aplicaciones',
        'empty' => 'No hay paneles disponibles.',
        'current' => 'Actual',
    ],
    'et' => [
        'applications' => 'Rakendused',
        'open' => 'Ava rakendused',
        'close' => 'Sulge rakendused',
        'empty' => 'Paneele pole saadaval.',
        'current' => 'Praegune',
    ],
    'eu' => [
        'applications' => 'Aplikazioak',
        'open' => 'Ireki aplikazioak',
        'close' => 'Itxi aplikazioak',
        'empty' => 'Ez dago panelik erabilgarri.',
        'current' => 'Unekoa',
    ],
    'fa' => [
        'applications' => 'برنامه‌ها',
        'open' => 'باز کردن برنامه‌ها',
        'close' => 'بستن برنامه‌ها',
        'empty' => 'هیچ پنلی در دسترس نیست.',
        'current' => 'فعلی',
    ],
    'fi' => [
        'applications' => 'Sovellukset',
        'open' => 'Avaa sovellukset',
        'close' => 'Sulje sovellukset',
        'empty' => 'Ei paneeleja saatavilla.',
        'current' => 'Nykyinen',
    ],
    'fil' => [
        'applications' => 'Mga Application',
        'open' => 'Buksan ang mga application',
        'close' => 'Isara ang mga application',
        'empty' => 'Walang available na panel.',
        'current' => 'Kasalukuyan',
    ],
    'fr' => [
        'applications' => 'Applications',
        'open' => 'Ouvrir les applications',
        'close' => 'Fermer les applications',
        'empty' => 'Aucun panneau disponible.',
        'current' => 'Actuel',
    ],
    'he' => [
        'applications' => 'יישומים',
        'open' => 'פתח יישומים',
        'close' => 'סגור יישומים',
        'empty' => 'אין לוחות זמינים.',
        'current' => 'נוכחי',
    ],
    'hi' => [
        'applications' => 'एप्लिकेशन',
        'open' => 'एप्लिकेशन खोलें',
        'close' => 'एप्लिकेशन बंद करें',
        'empty' => 'कोई पैनल उपलब्ध नहीं है।',
        'current' => 'वर्तमान',
    ],
    'hr' => [
        'applications' => 'Aplikacije',
        'open' => 'Otvori aplikacije',
        'close' => 'Zatvori aplikacije',
        'empty' => 'Nema dostupnih panela.',
        'current' => 'Trenutni',
    ],
    'hu' => [
        'applications' => 'Alkalmazások',
        'open' => 'Alkalmazások megnyitása',
        'close' => 'Alkalmazások bezárása',
        'empty' => 'Nincs elérhető panel.',
        'current' => 'Jelenlegi',
    ],
    'hy' => [
        'applications' => 'Հավելվածներ',
        'open' => 'Բացել հավելվածները',
        'close' => 'Փակել հավելվածները',
        'empty' => 'Հասանելի վահանակներ չկան։',
        'current' => 'Ընթացիկ',
    ],
    'id' => [
        'applications' => 'Aplikasi',
        'open' => 'Buka aplikasi',
        'close' => 'Tutup aplikasi',
        'empty' => 'Tidak ada panel tersedia.',
        'current' => 'Saat ini',
    ],
    'it' => [
        'applications' => 'Applicazioni',
        'open' => 'Apri applicazioni',
        'close' => 'Chiudi applicazioni',
        'empty' => 'Nessun pannello disponibile.',
        'current' => 'Corrente',
    ],
    'ja' => [
        'applications' => 'アプリケーション',
        'open' => 'アプリケーションを開く',
        'close' => 'アプリケーションを閉じる',
        'empty' => '利用可能なパネルがありません。',
        'current' => '現在',
    ],
    'ka' => [
        'applications' => 'აპლიკაციები',
        'open' => 'აპლიკაციების გახსნა',
        'close' => 'აპლიკაციების დახურვა',
        'empty' => 'პანელები ხელმისაწვდომი არ არის.',
        'current' => 'მიმდინარე',
    ],
    'km' => [
        'applications' => 'កម្មវិធី',
        'open' => 'បើកកម្មវិធី',
        'close' => 'បិទកម្មវិធី',
        'empty' => 'មិនមានផ្ទាំងទេ។',
        'current' => 'បច្ចុប្បន្ន',
    ],
    'ko' => [
        'applications' => '애플리케이션',
        'open' => '애플리케이션 열기',
        'close' => '애플리케이션 닫기',
        'empty' => '사용 가능한 패널이 없습니다.',
        'current' => '현재',
    ],
    'ku' => [
        'applications' => 'Sepan',
        'open' => 'Sepanan veke',
        'close' => 'Sepanan bigire',
        'empty' => 'Panelên berdest tune ne.',
        'current' => 'Niha',
    ],
    'lt' => [
        'applications' => 'Programos',
        'open' => 'Atidaryti programas',
        'close' => 'Uždaryti programas',
        'empty' => 'Nėra galimų skydelių.',
        'current' => 'Dabartinis',
    ],
    'lus' => [
        'applications' => 'Applications',
        'open' => 'Applications hawn rawh',
        'close' => 'Applications khar rawh',
        'empty' => 'Panel awm lo.',
        'current' => 'Tun',
    ],
    'lv' => [
        'applications' => 'Lietotnes',
        'open' => 'Atvērt lietotnes',
        'close' => 'Aizvērt lietotnes',
        'empty' => 'Nav pieejamu paneļu.',
        'current' => 'Pašreizējais',
    ],
    'mk' => [
        'applications' => 'Апликации',
        'open' => 'Отвори апликации',
        'close' => 'Затвори апликации',
        'empty' => 'Нема достапни панели.',
        'current' => 'Тековен',
    ],
    'mn' => [
        'applications' => 'Аппликейшнүүд',
        'open' => 'Аппликейшн нээх',
        'close' => 'Аппликейшн хаах',
        'empty' => 'Боломжтой самбар байхгүй.',
        'current' => 'Одоогийн',
    ],
    'ms' => [
        'applications' => 'Aplikasi',
        'open' => 'Buka aplikasi',
        'close' => 'Tutup aplikasi',
        'empty' => 'Tiada panel tersedia.',
        'current' => 'Semasa',
    ],
    'my' => [
        'applications' => 'အပလီကေးရှင်းများ',
        'open' => 'အပလီကေးရှင်းများ ဖွင့်ရန်',
        'close' => 'အပလီကေးရှင်းများ ပိတ်ရန်',
        'empty' => 'ရရှိနိုင်သော ပန်နယ် မရှိပါ။',
        'current' => 'လက်ရှိ',
    ],
    'nb' => [
        'applications' => 'Applikasjoner',
        'open' => 'Åpne applikasjoner',
        'close' => 'Lukk applikasjoner',
        'empty' => 'Ingen paneler tilgjengelig.',
        'current' => 'Gjeldende',
    ],
    'ne' => [
        'applications' => 'एप्लिकेसनहरू',
        'open' => 'एप्लिकेसनहरू खोल्नुहोस्',
        'close' => 'एप्लिकेसनहरू बन्द गर्नुहोस्',
        'empty' => 'कुनै प्यानल उपलब्ध छैन।',
        'current' => 'हालको',
    ],
    'nl' => [
        'applications' => 'Applicaties',
        'open' => 'Applicaties openen',
        'close' => 'Applicaties sluiten',
        'empty' => 'Geen panelen beschikbaar.',
        'current' => 'Huidig',
    ],
    'pl' => [
        'applications' => 'Aplikacje',
        'open' => 'Otwórz aplikacje',
        'close' => 'Zamknij aplikacje',
        'empty' => 'Brak dostępnych paneli.',
        'current' => 'Bieżący',
    ],
    'pt' => [
        'applications' => 'Aplicações',
        'open' => 'Abrir aplicações',
        'close' => 'Fechar aplicações',
        'empty' => 'Nenhum painel disponível.',
        'current' => 'Atual',
    ],
    'pt_BR' => [
        'applications' => 'Aplicativos',
        'open' => 'Abrir aplicativos',
        'close' => 'Fechar aplicativos',
        'empty' => 'Nenhum painel disponível.',
        'current' => 'Atual',
    ],
    'ro' => [
        'applications' => 'Aplicații',
        'open' => 'Deschide aplicațiile',
        'close' => 'Închide aplicațiile',
        'empty' => 'Nu există panouri disponibile.',
        'current' => 'Curent',
    ],
    'ru' => [
        'applications' => 'Приложения',
        'open' => 'Открыть приложения',
        'close' => 'Закрыть приложения',
        'empty' => 'Нет доступных панелей.',
        'current' => 'Текущая',
    ],
    'si' => [
        'applications' => 'යෙදුම්',
        'open' => 'යෙදුම් විවෘත කරන්න',
        'close' => 'යෙදුම් වසන්න',
        'empty' => 'පැනල නොමැත.',
        'current' => 'වත්මන්',
    ],
    'sk' => [
        'applications' => 'Aplikácie',
        'open' => 'Otvoriť aplikácie',
        'close' => 'Zavrieť aplikácie',
        'empty' => 'Nie sú dostupné žiadne panely.',
        'current' => 'Aktuálny',
    ],
    'sl' => [
        'applications' => 'Aplikacije',
        'open' => 'Odpri aplikacije',
        'close' => 'Zapri aplikacije',
        'empty' => 'Ni razpoložljivih panelov.',
        'current' => 'Trenutni',
    ],
    'sq' => [
        'applications' => 'Aplikacionet',
        'open' => 'Hap aplikacionet',
        'close' => 'Mbyll aplikacionet',
        'empty' => 'Nuk ka panele të disponueshme.',
        'current' => 'Aktual',
    ],
    'sr_Cyrl' => [
        'applications' => 'Апликације',
        'open' => 'Отвори апликације',
        'close' => 'Затвори апликације',
        'empty' => 'Нема доступних панела.',
        'current' => 'Тренутни',
    ],
    'sr_Latn' => [
        'applications' => 'Aplikacije',
        'open' => 'Otvori aplikacije',
        'close' => 'Zatvori aplikacije',
        'empty' => 'Nema dostupnih panela.',
        'current' => 'Trenutni',
    ],
    'sv' => [
        'applications' => 'Applikationer',
        'open' => 'Öppna applikationer',
        'close' => 'Stäng applikationer',
        'empty' => 'Inga paneler tillgängliga.',
        'current' => 'Aktuell',
    ],
    'sw' => [
        'applications' => 'Programu',
        'open' => 'Fungua programu',
        'close' => 'Funga programu',
        'empty' => 'Hakuna paneli zinazopatikana.',
        'current' => 'Ya sasa',
    ],
    'tg' => [
        'applications' => 'Барномаҳо',
        'open' => 'Кушодани барномаҳо',
        'close' => 'Пӯшидани барномаҳо',
        'empty' => 'Панелҳои дастрас нестанд.',
        'current' => 'Ҷорӣ',
    ],
    'th' => [
        'applications' => 'แอปพลิเคชัน',
        'open' => 'เปิดแอปพลิเคชัน',
        'close' => 'ปิดแอปพลิเคชัน',
        'empty' => 'ไม่มีแผงควบคุม',
        'current' => 'ปัจจุบัน',
    ],
    'tr' => [
        'applications' => 'Uygulamalar',
        'open' => 'Uygulamaları aç',
        'close' => 'Uygulamaları kapat',
        'empty' => 'Kullanılabilir panel yok.',
        'current' => 'Geçerli',
    ],
    'uk' => [
        'applications' => 'Застосунки',
        'open' => 'Відкрити застосунки',
        'close' => 'Закрити застосунки',
        'empty' => 'Немає доступних панелей.',
        'current' => 'Поточна',
    ],
    'ur' => [
        'applications' => 'ایپلی کیشنز',
        'open' => 'ایپلی کیشنز کھولیں',
        'close' => 'ایپلی کیشنز بند کریں',
        'empty' => 'کوئی پینل دستیاب نہیں۔',
        'current' => 'موجودہ',
    ],
    'uz' => [
        'applications' => 'Ilovalar',
        'open' => 'Ilovalarni ochish',
        'close' => 'Ilovalarni yopish',
        'empty' => 'Mavjud panellar yo‘q.',
        'current' => 'Joriy',
    ],
    'vi' => [
        'applications' => 'Ứng dụng',
        'open' => 'Mở ứng dụng',
        'close' => 'Đóng ứng dụng',
        'empty' => 'Không có panel nào.',
        'current' => 'Hiện tại',
    ],
    'zh_CN' => [
        'applications' => '应用',
        'open' => '打开应用',
        'close' => '关闭应用',
        'empty' => '没有可用的面板。',
        'current' => '当前',
    ],
    'zh_HK' => [
        'applications' => '應用程式',
        'open' => '開啟應用程式',
        'close' => '關閉應用程式',
        'empty' => '沒有可用的面板。',
        'current' => '目前',
    ],
    'zh_TW' => [
        'applications' => '應用程式',
        'open' => '開啟應用程式',
        'close' => '關閉應用程式',
        'empty' => '沒有可用的面板。',
        'current' => '目前',
    ],
];

$missing = [];

foreach ($locales as $locale) {
    if (! isset($translations[$locale])) {
        $missing[] = $locale;
        $strings = $translations['en'];
    } else {
        $strings = $translations[$locale];
    }

    $dir = "{$packageRoot}/resources/lang/{$locale}";
    if (! is_dir($dir) && ! mkdir($dir, 0777, true) && ! is_dir($dir)) {
        fwrite(STDERR, "Unable to create {$dir}\n");
        exit(1);
    }

    $lines = ['<?php', '', 'declare(strict_types=1);', '', 'return ['];
    foreach ($strings as $key => $value) {
        $lines[] = '    '.var_export($key, true).' => '.var_export($value, true).',';
    }
    $lines[] = '];';
    $contents = implode("\n", $lines)."\n";

    file_put_contents("{$dir}/launcher.php", $contents);
    echo "Wrote {$locale}/launcher.php\n";
}

if ($missing !== []) {
    fwrite(STDERR, 'Fallback to English for: '.implode(', ', $missing)."\n");
    exit(1);
}

fwrite(STDOUT, 'Generated translations for '.count($locales)." locales.\n");
exit(0);

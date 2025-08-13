<?php

namespace Yakov\Yiddish;

/**
 * Yiddish Text Processing Library
 * A PHP library for processing Yiddish text
 * Based on the Python library: https://github.com/ibleaman/yiddish/
 */
class Yiddish
{
    private $pairs = [
        ['וּ', 'וּ'],
        ['יִ', 'יִ'],
        ['ײַ', 'ײַ'],
        ['וו', 'װ'],
        ['וי', 'ױ'],
        ['יי', 'ײ'],
        ['אַ', 'אַ'],
        ['אָ', 'אָ'],
        ['בֿ', 'בֿ'],
        ['כּ', 'כּ'],
        ['פּ', 'פּ'],
        ['פֿ', 'פֿ'],
        ['שׂ', 'שׂ'],
        ['תּ', 'תּ'],
    ];

    private $respellings_list;
    private $lk = [];
    private $reverse_lk = [];

    private $germanic_semitic_homographs = [
        "אין",
        "צום",
        "בין",
        "ברי",
        "מיד",
        "קין",
        "שער",
        "מעגן",
        "צו",
        "מאַנס",
        "טוען",
        "מערער"
    ];

    private $less_common_lk_pronunciations = [
        "אַדױשעם",
        "כאַנוקע",
        "גדױלע",
        "כאַװײרע",
        "מיכיע",
        "כאָװער",
        "אָרעװ",
        "מאָסער",
        "כיִעס",
        "זקאָנים",
        "נעװאָלע",
        "מאַשלעם",
        "כפֿאָצים",
        "כאַכאָמע",
        "טאַנאָיִם",
        "יאָסעף",
        "יאָסעפֿס",
        "יאָסעפֿן"
    ];

    private $translit_table = [
        ['דזש', 'dzh'],
        ['זש', 'zh'],
        ['טש', 'tsh'],
        ['ײַ', 'ay'],
        ['אַ', 'a'],
        ['אָ', 'o'],
        ['בֿ', 'v'],
        ['יִ', 'i'],
        ['ײ', 'ey'],
        ['ױ', 'oy'],
        ['וּ', 'u'],
        ['װ', 'v'],
        ['כּ', 'k'],
        ['פּ', 'p'],
        ['פֿ', 'f'],
        ['שׂ', 's'],
        ['תּ', 't'],
        ['א', ''],
        ['ב', 'b'],
        ['ג', 'g'],
        ['ד', 'd'],
        ['ה', 'h'],
        ['ו', 'u'],
        ['ז', 'z'],
        ['ח', 'kh'],
        ['ט', 't'],
        ['י', 'j'],
        ['כ', 'kh'],
        ['ך', 'kh'],
        ['ל', 'l'],
        ['מ', 'm'],
        ['ם', 'm'],
        ['נ', 'n'],
        ['ן', 'n'],
        ['ס', 's'],
        ['ע', 'e'],
        ['פ', 'f'],
        ['ף', 'f'],
        ['צ', 'ts'],
        ['ץ', 'ts'],
        ['ק', 'k'],
        ['ר', 'r'],
        ['ש', 'sh'],
        ['ת', 's'],
        ['־', '-'],
    ];

    private $loc_translit_table = [
        ['זש', 'zsh'],
        ['בּ', 'b'],
        ['װ', 'ṿ'],
        ['ח', 'ḥ'],
        ['ט', 'ṭ'],
        ['ק', 'ḳ'],
        ['שׂ', 'ś'],
        ['ת', 's̀'],
    ];

    private $reverse_translit_table = [
        ['/\\bay/', 'אײַ'],
        ['/\\bey/', 'אײ'],
        ['/\\boy/', 'אױ'],
        ['/\\bu/', 'או'],
        ['/\\bi/', 'אי'],
        ['/kh\\b/', 'ך'],
        ['/m\\b/', 'ם'],
        ['/n\\b/', 'ן'],
        ['/f\\b/', 'ף'],
        ['/ts\\b/', 'ץ'],
        ['/ayi/', 'ײַיִ'],
        ['/eyi/', 'ײיִ'],
        ['/oyi/', 'ױיִ'],
        ['/ay/', 'ײַ'],
        ['/ey/', 'ײ'],
        ['/oy/', 'ױ'],
        ['/zh/', 'זש'],
        ['/kh/', 'כ'],
        ['/sh/', 'ש'],
        ['/ts/', 'צ'],
        ['/ia/', 'יִאַ'],
        ['/ai/', 'אַיִ'],
        ['/ie/', 'יִע'],
        ['/ei/', 'עיִ'],
        ['/ii/', 'יִיִ'],
        ['/io/', 'יִאָ'],
        ['/oi/', 'אָיִ'],
        ['/iu/', 'יִו'],
        ['/ui/', 'ויִ'],
        ['/iyi/', 'יִייִ'],
        ['/yi/', 'ייִ'],
        ['/iy/', 'יִי'],
        ['/uvu/', 'וּװוּ'],
        ['/uv/', 'וּװ'],
        ['/vu/', 'װוּ'],
        ['/uu/', 'וּו'],
        ['/uy/', 'וּי'],
        ['/a/', 'אַ'],
        ['/b/', 'ב'],
        ['/d/', 'ד'],
        ['/e/', 'ע'],
        ['/f/', 'פֿ'],
        ['/g/', 'ג'],
        ['/h/', 'ה'],
        ['/i/', 'י'],
        ['/k/', 'ק'],
        ['/l/', 'ל'],
        ['/m/', 'מ'],
        ['/n/', 'נ'],
        ['/o/', 'אָ'],
        ['/p/', 'פּ'],
        ['/r/', 'ר'],
        ['/s/', 'ס'],
        ['/t/', 'ט'],
        ['/u/', 'ו'],
        ['/v/', 'װ'],
        ['/y/', 'י'],
        ['/z/', 'ז'],
        ['/ך(\'|")/', 'כ$1'],
        ['/ם(\'|")/', 'מ$1'],
        ['/ן(\'|")/', 'נ$1'],
        ['/ף(\'|")/', 'פֿ$1'],
        ['/ץ(\'|")/', 'צ$1'],
        ['/(?<!\')\\bך/', 'כ'],
        ['/(?<!\')\\bם/', 'מ'],
        ['/(?<!\')\\bן/', 'נ'],
        ['/(?<!\')\\bף/', 'פֿ'],
        ['/(?<!\')\\bץ/', 'צ'],
    ];

    private $reverse_translit_exceptions = [
        ['/\\bfarey/', 'פֿאַראײ'],
        ['/\\bantiintel/', 'אַנטיאינטעל'],
        ['/\\bbizitst/', 'ביזאיצט'],
        ['/\\boybnoy/', 'אױבנאױ'],
        ['/\\boysib/', 'אױסאיב'],
        ['/geibt/', 'געאיבט'],
        ['/geiblt/', 'געאיבלט'],
        ['/tsuibn\\b/', 'צואיבן'],
        ['/\\boyseydl/', 'אױסאײדל'],
        ['/geeydl/', 'געאײדל'],
        ['/tsueydl/', 'צואײדל'],
        ['/\\bayneyg/', 'אײַנאײג'],
        ['/geey/', 'געאײ'],
        ['/tsuey/', 'צואײ'],
        ['/geindlt/', 'געאינדלט'],
        ['/\\bumoys/', 'אומאױס'],
        ['/\\bumayn/', 'אומאײַנ'],
        ['/\\bumeydl/', 'אומאײדל'],
        ['/\\bumeydel/', 'אומאײדעל'],
        ['/\\bureynikl/', 'אוראײניקל'],
        ['/\\bbaayn/', 'באַאײַנ'],
        ['/\\bbaumr/', 'באַאומר'],
        ['/geayn/', 'געאײַנ'],
        ['/tsuayn/', 'צואײַנ'],
        ['/durkhayl/', 'דורכאײַל'],
        ['/farbayayl/', 'פֿאַרבײַאײַל'],
        ['/geay/', 'געאײַ'],
        ['/tsuayl/', 'צואײַל'],
        ['/geirtst/', 'געאירצט'],
        ['/tsuirtsn\\b/', 'צואירצן'],
        ['/grobayz/', 'גראָבאײַז'],
        ['/presayz/', 'פּרעסאײַז'],
        ['/halbindzl/', 'האַלבאינדזל'],
        ['/hinteroyg/', 'הינטעראױג'],
        ['/zunoyfgang/', 'זונאױפֿגאַנג'],
        ['/moyleyzl/', 'מױלאײזל'],
        ['/\\bfarum/', 'פֿאַראומ'],
        ['/\\bfarur/', 'פֿאַראור'],
        ['/\\bforur/', 'פֿאָראור'],
        ['/\\bfaribl/', 'פֿאַראיבל'],
        ['/\\bfarinteres/', 'פֿאַראינטערעס'],
        ['/\\brayon\\b/', 'ראַיאָן'],
        ['/\\brayonen\\b/', 'ראַיאָנען'],
        ['/bayornt/', 'באַיאָרנט'],
        ['/bayort/', 'באַיאָרט'],
        ['/mayontik/', 'מאַיאָנטיק'],
        ['/mayontkes/', 'מאַיאָנטקעס'],
        ['/mayonez/', 'מאַיאָנעז'],
        ['/mayestet/', 'מאַיעסטעט'],
        ['/payats\\b/', 'פּאַיאַץ'],
        ['/payatsn\\b/', 'פּאַיאַצן'],
        ['/payatseve/', 'פּאַיאַצעװע'],
        ['/\\bfayants\\b/', 'פֿאַיאַנץ'],
        ['/farayorik/', 'פֿאַראַיאָריק'],
        ['/\\bkayor/', 'קאַיאָר'],
        ['/\\bayed/', 'אַיעד'],
        ['/\\bayo\\b/', 'אַיאָ'],
        ['/\\bhayom\\b/', 'האַיאָם'],
        ['/geyogt/', 'געיאָגט'],
        ['/geyeg/', 'געיעג'],
        ['/\\bgeyog\\b/', 'געיאָג'],
        ['/geyavet/', 'געיאַװעט'],
        ['/geyadet/', 'געיאַדעט'],
        ['/geyopet/', 'געיאָפּעט'],
        ['/geyabede/', 'געיאַבעדע'],
        ['/geyakhmert/', 'געיאַכמערט'],
        ['/tseyakhmert/', 'צעיאַכמערט'],
        ['/tseyakhmet/', 'צעיאַכמעט'],
        ['/geyodlt/', 'געיאָדלט'],
        ['/geyomer/', 'געיאָמער'],
        ['/tseyomer/', 'צעיאָמער'],
        ['/geyutshet/', 'געיוטשעט'],
        ['/geyoyr/', 'געיױר'],
        ['/\\bgeyet(\\b|er|e|n|s|ns)/', 'געיעט$1'],
        ['/geyentst/', 'געיענצט'],
        ['/geyenket/', 'געיענקעט'],
        ['/geyekt/', 'געיעקט'],
        ['/\\bgeyert\\b/', 'געיערט'],
        ['/pleyade/', 'פּלעיאַדע'],
        ['/proyekt/', 'פּראָיעקט'],
        ['/umloyal/', 'אומלאָיאַל'],
        ['/loyal/', 'לאָיאַל'],
        ['/paranoye/', 'פּאַראַנאָיע'],
        ['/poyezd/', 'פּאָיעזד'],
        ['/tstu\\b/', 'טסטו'],
        ['/\\beltst/', 'עלטסט'],
        ['/\\bkeltst/', 'קעלטסט'],
        ['/\\bkalts\\b/', 'קאַלטס'],
        ['/\\bbalibtst/', 'באַליבטסט'],
        ['/\\bgeburts/', 'געבורטס'],
        ['/\\barbets/', 'אַרבעטס'],
        ['/\\barbayts/', 'אַרבײַטס'],
        ['/\\bdemolts/', 'דעמאָלטס'],
        ['/\\bgots/', 'גאָטס'],
        ['/\\bguts/', 'גוטס'],
        ['/\\bgeshefts/', 'געשעפֿטס'],
        ['/(.+)haltst/', '$1האַלטסט'],
        ['/\\bfets\\b/', 'פֿעטס'],
        ['/\\bnentst/', 'נענטסט'],
        ['/\\bneentst/', 'נעענטסט'],
        ['/\\bnoentst/', 'נאָענטסט'],
        ['/\\bshlekhts\\b/', 'שלעכטס'],
        ['/(.+)shpaltst/', '$1שפּאַלטסט'],
        ['/(.+)shpreytst/', '$1שפּרײטסט'],
        ['/shpetst/', 'שפּעטסט'],
        ['/\\brekhts\\b/', 'רעכטס'],
        ['/du shatst/', 'דו שאַטסט'],
        ['/\\bforverts\\b/', 'פֿאָרװערטס'],
        ['/\\bayngemakhts/', 'אײַנגעמאַכטס'],
        ['/\\bmasatshusets/', 'מאַסאַטשוסעטס'],
        ['/\\bhundertst/', 'הונדערטסט'],
        ['/\\bvoltst/', 'װאָלטסט'],
        ['/\\btrakhtst\\b/', 'טראַכטסט'],
        ['/\\bsoldats/', 'סאָלדאַטס'],
        ['/\\bpikhol/', 'פּיקהאָל'],
        ['/\\btsurikhalt/', 'צוריקהאַלט'],
        ['/\\bkrikhalt/', 'קריקהאַלט'],
        ['/\\bshtokhol/', 'שטאָקהאָל'],
        ['/\\bstokhol/', 'סטאָקהאָל'],
        ['/\\bavekharg/', 'אַװעקהאַרג'],
        ['/\\boysh(?!ers?\\b|vits(er)?\\b)/', 'אױסה'],
        ['/\\baroysh/', 'אַרױסה'],
    ];

    private $semitic_germanic_homophones = [
        'אָדער',
        'אױפֿן',
        'איבער',
        'אײן',
        'אים',
        'בױ',
        'דאַן',
        'דינע',
        'װײס',
        'װעסט',
        'זאַל',
        'זאָל',
        'זאָקן',
        'טאָמער',
        'טו',
        'לױט',
        'לײען',
        'מאָגן',
        'מאַסע',
        'מאַן',
        'מוטער',
        'מײַנע',
        'מע',
        'נעמען',
        'עלעף',
        'עמער',
        'פּױלן',
        'קאַשע',
        'קוש',
        'קעלער',
        'קעץ',
        'קערן',
        'רוס',
        'שװאַך',
        'שיִער',
        'שנײ'
    ];

    private $whole_word_variants = [];
    private $prefix_variants = [];
    private $suffix_variants = [];
    private $anywhere_variants = [];
    private $lkizmen = [];
    private $word_group_variants = [];
    private $ik_exceptions = [];
    private $lekh_exceptions = [];
    private $last_minute_fixes = [];

    private $reformatting = [
        ['וּװוּ', 'ואוואו'],
        ['ײיִ', 'ייאי'],
        ['ײַיִ', 'ייאי'],
        ['וּװ', 'ואוו'],
        ['װוּ', 'וואו'],
        ['װױ', 'וואוי'],
        ['יִו', 'יאו'],
        ['ויִ', 'ואי'],
        ['וּיִ', 'ואי'],
        ['יִוּ', 'יאו'],
        ['יִיִ', 'יאי'],
        ['וּוּ', 'ואו'],
        ['ױ(ו|וּ)', 'ויאו'],
        ['װ', 'וו'],
        ['ױ', 'וי'],
        ['ײ', 'יי'],
        ['ײַ', 'יי'],
        ['["״″‟„]', '"'],
        ['׳', "'"],
    ];

    public function __construct($respellings_path = null)
    {
        if ($respellings_path) {
            $this->loadRespellings($respellings_path);
        }
    }

    private function loadRespellings($path)
    {
        if (file_exists($path)) {
            $content = file_get_contents($path);
            $this->respellings_list = array_filter(explode("\n", $content));

            foreach ($this->respellings_list as $line) {
                $parts = explode("\t", $line);
                if (count($parts) >= 2) {
                    $key = trim($this->replaceWithPrecombined($parts[0]));
                    $key = $this->replacePunctuation($key);
                    $entries = trim($this->replaceWithPrecombined($parts[1]));
                    $entries = $this->replacePunctuation($entries);

                    if (!isset($this->lk[$key])) {
                        $this->lk[$key] = array_map('trim', explode(',', $entries));
                    }

                    foreach (explode(',', $entries) as $entry) {
                        $entry = trim($entry);
                        if (!isset($this->reverse_lk[$entry])) {
                            $this->reverse_lk[$entry] = $key;
                        }
                    }
                }
            }
        }
    }

    public function replaceWithPrecombined($string)
    {
        foreach ($this->pairs as $pair) {
            $string = preg_replace('/' . preg_quote($pair[0], '/') . '/u', $pair[1], $string);
        }
        $string = preg_replace('/בּ/u', 'ב', $string);
        $string = preg_replace('/בּ/u', 'ב', $string);
        return $string;
    }

    public function replaceWithDecomposed($string, $vov_yud = false)
    {
        foreach ($this->pairs as $pair) {
            if ($vov_yud && in_array($pair[1], ['װ', 'ױ', 'ײ'])) {
                continue;
            } else {
                $string = preg_replace('/' . preg_quote($pair[1], '/') . '/u', $pair[0], $string);
            }
        }
        $string = preg_replace('/ייַ/u', 'ײַ', $string);
        $string = preg_replace('/בּ/u', 'ב', $string);
        $string = preg_replace('/בּ/u', 'ב', $string);
        return $string;
    }

    public function replacePunctuation($string)
    {
        $string = preg_replace('/-/u', '־', $string);
        $string = preg_replace('/[′׳]/u', "'", $string);
        $string = preg_replace('/[″״]/u', '"', $string);
        return $string;
    }

    public function stripDiacritics($string)
    {
        $string = $this->replaceWithDecomposed($string);
        return preg_replace('/[ִַַָּּּּֿֿׂ]/u', '', $string);
    }

    public function transilterate($string, $loshn_koydesh = false, $loc = false)
    {
        $romanized = $this->replaceWithPrecombined($string);

        if ($loshn_koydesh && !empty($this->lk)) {
            preg_match_all('/[אאַאָבבֿגדהוװוּױזחטייִײײַככּךלמםנןסעפּפֿףצץקרששׂתּת\-־\']+|[^אאַאָבבֿגדהוװוּױזחטייִײײַככּךלמםנןסעפּפֿףצץקרששׂתּת\-־\']/u', $romanized, $matches);
            $tokens = $matches[0];
            $new_tokens = [];

            foreach ($tokens as $token) {
                if (isset($this->lk[$token]) && !in_array($token, $this->germanic_semitic_homographs)) {
                    if (in_array($this->lk[$token][0], $this->less_common_lk_pronunciations) && count($this->lk[$token]) > 1) {
                        $new_tokens[] = str_replace('־', '-', $this->lk[$token][1]);
                    } else {
                        $new_tokens[] = str_replace('־', '-', $this->lk[$token][0]);
                    }
                } else {
                    $new_tokens[] = $token;
                }
            }

            $romanized = implode('', $new_tokens);
        }

        if ($loc) {
            foreach ($this->loc_translit_table as $pair) {
                $romanized = preg_replace('/' . preg_quote($pair[0], '/') . '/u', $pair[1], $romanized);
            }
            $romanized = preg_replace('/סה/u', 'סʹה', $romanized);
        }

        foreach ($this->translit_table as $pair) {
            $romanized = preg_replace('/' . preg_quote($pair[0], '/') . '/u', $pair[1], $romanized);
        }

        $romanized = preg_replace('/j$/u', 'i', $romanized);
        $romanized = preg_replace('/j(?![aeiou])/u', 'i', $romanized);
        $romanized = preg_replace('/j/u', 'y', $romanized);

        return $romanized;
    }

    public function detransliterate($string, $loshn_koydesh = false)
    {
        $string = strtolower($string);

        foreach ($this->reverse_translit_exceptions as $pair) {
            $string = preg_replace($pair[0], $pair[1], $string);
        }

        foreach ($this->reverse_translit_table as $pair) {
            $string = preg_replace($pair[0], $pair[1], $string);
        }

        if ($loshn_koydesh) {
            $tokens = preg_split('/([^\w\-־]+)/', $string, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
            $new_tokens = [];

            foreach ($tokens as $token) {
                $token_with_maqaf = str_replace('-', '־', $token);
                if (isset($this->reverse_lk[$token_with_maqaf]) && !in_array($token, $this->semitic_germanic_homophones)) {
                    $new_tokens[] = str_replace('־', '-', $this->reverse_lk[$token_with_maqaf]);
                } else {
                    $new_tokens[] = $token;
                }
            }

            $string = implode('', $new_tokens);
        }

        return $string;
    }

    public function romaniseGerman($text)
    {
        $rom = [
            "א" => "",
            "אַ" => "a",
            "אָ" => "o",
            "ב" => "b",
            "בּ" => "b",
            "בֿ" => "w",
            "ג" => "g",
            "ד" => "d",
            "ה" => "h",
            "ו" => "u",
            "וּ" => "u",
            "װ" => "w",
            "ױ" => "eu",
            "ז" => "s",
            "ח" => "ch",
            "ט" => "t",
            "י" => "i",
            "יִ" => "i",
            "ײ" => "ei",
            "ײַ" => "ei",
            "כּ" => "k",
            "כ" => "ch",
            "ך" => "ch",
            "ל" => "l",
            "מ" => "m",
            "ם" => "m",
            "נ" => "n",
            "ן" => "n",
            "ס" => "ss",
            "ע" => "e",
            "פּ" => "p",
            "פֿ" => "f",
            "פ" => "f",
            "ף" => "f",
            "צ" => "z",
            "ץ" => "z",
            "ק" => "k",
            "ר" => "r",
            "ש" => "sch",
            "שׂ" => "ss",
            "תּ" => "t",
            "ת" => "ss"
        ];

        $output = "";
        $chars = mb_str_split($text, 1, 'UTF-8');
        foreach ($chars as $c) {
            if (isset($rom[$c])) {
                $output .= $rom[$c];
            } else {
                $output .= $c;
            }
        }

        $output = preg_replace('/־/', '-', $output);
        $output = preg_replace('/schp/', 'sp', $output);
        $output = preg_replace('/scht([aeiour])/', 'st$1', $output);
        $output = preg_replace('/\\bpun\\b/', 'fun', $output);
        $output = preg_replace('/eup/', 'euf', $output);
        $output = preg_replace('/\\bi([aeiou])/', 'j$1', $output);
        $output = preg_replace('/([^aeiou])([nl])\\b/', '$1e$2', $output);

        return $output;
    }

    public function respellLoshnKoydesh($text)
    {
        $text = $this->replaceWithPrecombined($text);

        $keys = array_keys($this->lk);
        usort($keys, function ($a, $b) {
            return mb_strlen($b) - mb_strlen($a);
        });

        foreach ($keys as $key) {
            if (!in_array($key, $this->germanic_semitic_homographs)) {
                if (in_array($this->lk[$key][0], $this->less_common_lk_pronunciations) && count($this->lk[$key]) > 1) {
                    $replacement = $this->lk[$key][1];
                } else {
                    $replacement = $this->lk[$key][0];
                }

                $escaped_key = preg_quote($key, '/');
                $pattern = '/(?<![אאַאָבבֿגדהװווּזחטייִײײַױכּכךלמםנןסעפּפפֿףצץקרששׂתּתΔ])' . $escaped_key . '(?![\'אאַאָבבֿגדהװווּזחטייִײײַױכּכךלמםנןסעפּפפֿףצץקרששׂתּת])/u';
                $text = preg_replace($pattern, 'Δ' . $replacement, $text);
            }
        }

        $fixes = ["ר'" => "רעב"];
        foreach ($fixes as $key => $value) {
            $escaped_key = preg_quote($key, '/');
            $pattern = '/(?<![אאַאָבבֿגדהװווּזחטייִײײַױכּכךלמםנןסעפּפפֿףצץקרששׂתּתΔ])' . $escaped_key . '(?![\'אאַאָבבֿגדהװווּזחטייִײײַױכּכךלמםנןסעפּפפֿףצץקרששׂתּת])/u';
            $text = preg_replace($pattern, $value, $text);
        }

        $text = preg_replace('/Δ/', '', $text);

        $mistakes = [
            'יוד"שין' => "יאַש",
            "יוד״שין" => "יאַש",
        ];
        foreach ($mistakes as $key => $value) {
            $escaped_key = preg_quote($key, '/');
            $pattern = '/(?<![אאַאָבבֿגדהװווּזחטייִײײַױכּכךלמםנןסעפּפפֿףצץקרששׂתּת])' . $escaped_key . '(?![\'אאַאָבבֿגדהװווּזחטייִײײַױכּכךלמםנןסעפּפפֿףצץקרששׂתּת])/u';
            $text = preg_replace($pattern, $value, $text);
        }

        return $text;
    }

    public function spellLoshnKoydesh($text)
    {
        $text = $this->replaceWithPrecombined($text);

        $keys = array_keys($this->reverse_lk);
        usort($keys, function ($a, $b) {
            return mb_strlen($b) - mb_strlen($a);
        });

        foreach ($keys as $key) {
            if (!in_array($key, $this->semitic_germanic_homophones)) {
                $replacement = $this->reverse_lk[$key];

                $escaped_key = preg_quote($key, '/');
                $pattern = '/(?<![אאַאָבבֿגדהװווּזחטייִײײַױכּכךלמםנןסעפּפפֿףצץקרששׂתּתΔ])' . $escaped_key . '(?![\'אאַאָבבֿגדהװווּזחטייִײײַױכּכךלמםנןסעפּפפֿףצץקרששׂתּת])/u';
                $text = preg_replace($pattern, 'Δ' . $replacement, $text);
            }
        }

        $text = preg_replace('/Δ/', '', $text);

        return $text;
    }

    public function loadHasidifyData($base_path)
    {
        $files = [
            'whole_word_variants.csv' => 'whole_word_variants',
            'prefix_variants.csv' => 'prefix_variants',
            'suffix_variants.csv' => 'suffix_variants',
            'anywhere_variants.csv' => 'anywhere_variants',
            'lkizmen.csv' => 'lkizmen',
            'word_group_variants.csv' => 'word_group_variants',
            'ik_exceptions.csv' => 'ik_exceptions',
            'lekh_exceptions.csv' => 'lekh_exceptions',
            'last_minute_fixes.csv' => 'last_minute_fixes'
        ];

        foreach ($files as $filename => $property) {
            $filepath = $base_path . '/' . $filename;
            if (file_exists($filepath)) {
                $this->loadCsvData($filepath, $property);
            }
        }
    }

    private function loadCsvData($filepath, $property)
    {
        $handle = fopen($filepath, 'r');
        if ($handle !== false) {
            $header = fgetcsv($handle);

            while (($data = fgetcsv($handle)) !== false) {
                if (in_array($property, ['lkizmen', 'ik_exceptions', 'lekh_exceptions'])) {
                    $this->{$property}[] = $this->replaceWithPrecombined($data[0]);
                } else {
                    if (count($data) >= 2) {
                        $key = $this->replaceWithPrecombined($data[0]);
                        $value = $this->replaceWithPrecombined($data[1]);
                        $this->{$property}[$key] = $value;
                    }
                }
            }
            fclose($handle);
        }
    }

    public function hasidify($text)
    {
        $text = $this->replaceWithPrecombined($text);
        $parts = preg_split("/([^אאַאָבבֿגדהווּװױזחטייִײײַכּכךלמםנןסעפּפֿףצץקרששׂתּתA-Za-z']+)/u", $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        $text = 'Γ' . implode('Γ', $parts) . 'Γ';

        foreach ($this->whole_word_variants as $key => $value) {
            $pattern = '/(?<=Γ)' . preg_quote($key, '/') . '(?=Γ)/u';
            $text = preg_replace($pattern, $value, $text);
        }

        foreach ($this->lkizmen as $lkizm) {
            $escaped_lkizm = preg_quote($lkizm, '/');
            $text = preg_replace("/(?<![בהל'Γ])" . $escaped_lkizm . '/u', "'" . $lkizm, $text);
            $text = preg_replace('/' . $escaped_lkizm . "(?!ים|ימ|ות|'|Γ)/u", $lkizm . "'", $text);
        }

        foreach ($this->prefix_variants as $key => $value) {
            $pattern = '/(?<=Γ)' . preg_quote($key, '/') . '/u';
            $text = preg_replace($pattern, $value, $text);
        }

        foreach ($this->suffix_variants as $key => $value) {
            $pattern = '/' . preg_quote($key, '/') . '(?=Γ)/u';
            $text = preg_replace($pattern, $value, $text);
        }

        foreach ($this->anywhere_variants as $key => $value) {
            $pattern = '/' . preg_quote($key, '/') . '/u';
            $text = preg_replace($pattern, $value, $text);
        }

        foreach ($this->ik_exceptions as $exception) {
            $pattern = '/' . preg_quote($exception, '/') . '(?!Δ)/u';
            $text = preg_replace($pattern, $exception . 'Δ', $text);
        }

        foreach ($this->lekh_exceptions as $exception) {
            $pattern = '/' . preg_quote($exception, '/') . '(?!Δ)/u';
            $text = preg_replace($pattern, $exception . 'Δ', $text);
        }

        $text = preg_replace('/(?<![ΓΔ])(י|יִ)ק(?!Δ)(?=Γ|ערΓ|עΓ|ןΓ|סטΓ|סΓ|טΓ|טעΓ|טערΓ|טןΓ|טסΓ|ערעΓ|ערןΓ|ערסΓ|סטעΓ|סטערΓ|סטןΓ|סטנסΓ|ונגΓ|ונגען)(?!Δ)/u', '$1ג', $text);
        $text = preg_replace('/(?<![ΓΔ])לעך(?!Δ)/u', 'ליך', $text);
        $text = preg_replace('/(?<![ΓΔ])לעכ(?!Δ)(?=Γ|עΓ|ערΓ|ןΓ|סΓ|טΓ|סטΓ|ערעΓ|ערןΓ|ערסΓ|סטעΓ|סטערΓ|סטןΓ|סטנסΓ|קײטΓ|קײטן)(?!Δ)/u', 'ליכ', $text);

        $text = str_replace('Δ', '', $text);
        $text = str_replace('Γ', '', $text);

        foreach ($this->word_group_variants as $key => $value) {
            $pattern = '/' . preg_quote($key, '/') . '/u';
            $text = preg_replace($pattern, $value, $text);
        }

        foreach ($this->reformatting as $pair) {
            $pattern = '/' . preg_quote($pair[0], '/') . '/u';
            $text = preg_replace($pattern, $pair[1], $text);
        }

        foreach ($this->last_minute_fixes as $key => $value) {
            $pattern = '/' . preg_quote($key, '/') . '/u';
            $text = preg_replace($pattern, $value, $text);
        }

        $text = $this->stripDiacritics($text);

        return $text;
    }

    public function desovietify($text)
    {
        $text = $this->replaceWithPrecombined($text);
        $parts = preg_split("/([^אאַאָבבֿגדהווּװױזחטייִײײַכּכךלמםנןסעפפּפֿףצץקרששׂתּתA-Za-z']+)/u", $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        $text = 'Γ' . implode('Γ', $parts) . 'Γ';

        $text = preg_replace('/א(?![י|יִ|ײ|ײַ|וּ|ױ|ו])/u', 'אַ', $text);
        $text = preg_replace('/פ/u', 'פֿ', $text);

        $text = preg_replace('/כ(?=Γ)/u', 'ך', $text);
        $text = preg_replace('/מ(?=Γ)/u', 'ם', $text);
        $text = preg_replace('/נ(?=Γ)/u', 'ן', $text);
        $text = preg_replace('/צ(?=Γ)/u', 'ץ', $text);
        $text = preg_replace('/פֿ(?=Γ)/u', 'ף', $text);

        $text = preg_replace('/(?<=Γ)אַף(?=Γ)/u', 'אױף', $text);
        $text = preg_replace('/(?<=Γ)אַפֿן(?=Γ)/u', 'אױפֿן', $text);
        $text = preg_replace('/(?<=Γ)אוף(?=Γ)/u', 'אױף', $text);
        $text = preg_replace('/(?<=Γ)אופֿ/u', 'אױפֿ', $text);
        $text = preg_replace('/(?<=Γ)באַ(?=Γ)/u', 'בײַ', $text);
        $text = preg_replace('/(?<=Γ)באַם(?=Γ)/u', 'בײַם', $text);

        $text = $this->spellLoshnKoydesh($text);

        $text = str_replace('Δ', '', $text);
        $text = str_replace('Γ', '', $text);

        return $text;
    }
}

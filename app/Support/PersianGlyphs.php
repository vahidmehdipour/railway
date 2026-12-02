<?php

namespace App\Support;

/**
 * Arabic/Persian presentation forms used to shape text for DomPDF.
 *
 * DomPDF renders characters in logical order and does not apply the Unicode
 * bidi algorithm, so Persian strings must be converted to their contextual
 * presentation forms and reordered before they are handed to the renderer.
 */
final class PersianGlyphs
{
    /**
     * @var array<string, array<string, string>>
     */
    public const FORMS = [
        'ء' => ['isolated' => "\u{FE80}"],
        'آ' => ['isolated' => "\u{FE81}", 'final' => "\u{FE82}"],
        'أ' => ['isolated' => "\u{FE83}", 'final' => "\u{FE84}"],
        'ؤ' => ['isolated' => "\u{FE85}", 'final' => "\u{FE86}"],
        'إ' => ['isolated' => "\u{FE87}", 'final' => "\u{FE88}"],
        'ئ' => ['isolated' => "\u{FE89}", 'final' => "\u{FE8A}", 'initial' => "\u{FE8B}", 'medial' => "\u{FE8C}"],
        'ا' => ['isolated' => "\u{FE8D}", 'final' => "\u{FE8E}"],
        'ب' => ['isolated' => "\u{FE8F}", 'final' => "\u{FE90}", 'initial' => "\u{FE91}", 'medial' => "\u{FE92}"],
        'ة' => ['isolated' => "\u{FE93}", 'final' => "\u{FE94}"],
        'ت' => ['isolated' => "\u{FE95}", 'final' => "\u{FE96}", 'initial' => "\u{FE97}", 'medial' => "\u{FE98}"],
        'ث' => ['isolated' => "\u{FE99}", 'final' => "\u{FE9A}", 'initial' => "\u{FE9B}", 'medial' => "\u{FE9C}"],
        'ج' => ['isolated' => "\u{FE9D}", 'final' => "\u{FE9E}", 'initial' => "\u{FE9F}", 'medial' => "\u{FEA0}"],
        'ح' => ['isolated' => "\u{FEA1}", 'final' => "\u{FEA2}", 'initial' => "\u{FEA3}", 'medial' => "\u{FEA4}"],
        'خ' => ['isolated' => "\u{FEA5}", 'final' => "\u{FEA6}", 'initial' => "\u{FEA7}", 'medial' => "\u{FEA8}"],
        'د' => ['isolated' => "\u{FEA9}", 'final' => "\u{FEAA}"],
        'ذ' => ['isolated' => "\u{FEAB}", 'final' => "\u{FEAC}"],
        'ر' => ['isolated' => "\u{FEAD}", 'final' => "\u{FEAE}"],
        'ز' => ['isolated' => "\u{FEAF}", 'final' => "\u{FEB0}"],
        'س' => ['isolated' => "\u{FEB1}", 'final' => "\u{FEB2}", 'initial' => "\u{FEB3}", 'medial' => "\u{FEB4}"],
        'ش' => ['isolated' => "\u{FEB5}", 'final' => "\u{FEB6}", 'initial' => "\u{FEB7}", 'medial' => "\u{FEB8}"],
        'ص' => ['isolated' => "\u{FEB9}", 'final' => "\u{FEBA}", 'initial' => "\u{FEBB}", 'medial' => "\u{FEBC}"],
        'ض' => ['isolated' => "\u{FEBD}", 'final' => "\u{FEBE}", 'initial' => "\u{FEBF}", 'medial' => "\u{FEC0}"],
        'ط' => ['isolated' => "\u{FEC1}", 'final' => "\u{FEC2}", 'initial' => "\u{FEC3}", 'medial' => "\u{FEC4}"],
        'ظ' => ['isolated' => "\u{FEC5}", 'final' => "\u{FEC6}", 'initial' => "\u{FEC7}", 'medial' => "\u{FEC8}"],
        'ع' => ['isolated' => "\u{FEC9}", 'final' => "\u{FECA}", 'initial' => "\u{FECB}", 'medial' => "\u{FECC}"],
        'غ' => ['isolated' => "\u{FECD}", 'final' => "\u{FECE}", 'initial' => "\u{FECF}", 'medial' => "\u{FED0}"],
        'ف' => ['isolated' => "\u{FED1}", 'final' => "\u{FED2}", 'initial' => "\u{FED3}", 'medial' => "\u{FED4}"],
        'ق' => ['isolated' => "\u{FED5}", 'final' => "\u{FED6}", 'initial' => "\u{FED7}", 'medial' => "\u{FED8}"],
        'ك' => ['isolated' => "\u{FED9}", 'final' => "\u{FEDA}", 'initial' => "\u{FEDB}", 'medial' => "\u{FEDC}"],
        'ل' => ['isolated' => "\u{FEDD}", 'final' => "\u{FEDE}", 'initial' => "\u{FEDF}", 'medial' => "\u{FEE0}"],
        'م' => ['isolated' => "\u{FEE1}", 'final' => "\u{FEE2}", 'initial' => "\u{FEE3}", 'medial' => "\u{FEE4}"],
        'ن' => ['isolated' => "\u{FEE5}", 'final' => "\u{FEE6}", 'initial' => "\u{FEE7}", 'medial' => "\u{FEE8}"],
        'ه' => ['isolated' => "\u{FEE9}", 'final' => "\u{FEEA}", 'initial' => "\u{FEEB}", 'medial' => "\u{FEEC}"],
        'و' => ['isolated' => "\u{FEED}", 'final' => "\u{FEEE}"],
        'ى' => ['initial' => "\u{FBE8}", 'medial' => "\u{FBE9}", 'isolated' => "\u{FEEF}", 'final' => "\u{FEF0}"],
        'ي' => ['isolated' => "\u{FEF1}", 'final' => "\u{FEF2}", 'initial' => "\u{FEF3}", 'medial' => "\u{FEF4}"],
        'ٱ' => ['isolated' => "\u{FB50}", 'final' => "\u{FB51}"],
        'ٹ' => ['isolated' => "\u{FB66}", 'final' => "\u{FB67}", 'initial' => "\u{FB68}", 'medial' => "\u{FB69}"],
        'ٺ' => ['isolated' => "\u{FB5E}", 'final' => "\u{FB5F}", 'initial' => "\u{FB60}", 'medial' => "\u{FB61}"],
        'ٻ' => ['isolated' => "\u{FB52}", 'final' => "\u{FB53}", 'initial' => "\u{FB54}", 'medial' => "\u{FB55}"],
        'پ' => ['isolated' => "\u{FB56}", 'final' => "\u{FB57}", 'initial' => "\u{FB58}", 'medial' => "\u{FB59}"],
        'ٿ' => ['isolated' => "\u{FB62}", 'final' => "\u{FB63}", 'initial' => "\u{FB64}", 'medial' => "\u{FB65}"],
        'ڀ' => ['isolated' => "\u{FB5A}", 'final' => "\u{FB5B}", 'initial' => "\u{FB5C}", 'medial' => "\u{FB5D}"],
        'ڃ' => ['isolated' => "\u{FB76}", 'final' => "\u{FB77}", 'initial' => "\u{FB78}", 'medial' => "\u{FB79}"],
        'ڄ' => ['isolated' => "\u{FB72}", 'final' => "\u{FB73}", 'initial' => "\u{FB74}", 'medial' => "\u{FB75}"],
        'چ' => ['isolated' => "\u{FB7A}", 'final' => "\u{FB7B}", 'initial' => "\u{FB7C}", 'medial' => "\u{FB7D}"],
        'ڇ' => ['isolated' => "\u{FB7E}", 'final' => "\u{FB7F}", 'initial' => "\u{FB80}", 'medial' => "\u{FB81}"],
        'ڈ' => ['isolated' => "\u{FB88}", 'final' => "\u{FB89}"],
        'ڌ' => ['isolated' => "\u{FB84}", 'final' => "\u{FB85}"],
        'ڍ' => ['isolated' => "\u{FB82}", 'final' => "\u{FB83}"],
        'ڎ' => ['isolated' => "\u{FB86}", 'final' => "\u{FB87}"],
        'ڑ' => ['isolated' => "\u{FB8C}", 'final' => "\u{FB8D}"],
        'ژ' => ['isolated' => "\u{FB8A}", 'final' => "\u{FB8B}"],
        'ڤ' => ['isolated' => "\u{FB6A}", 'final' => "\u{FB6B}", 'initial' => "\u{FB6C}", 'medial' => "\u{FB6D}"],
        'ڦ' => ['isolated' => "\u{FB6E}", 'final' => "\u{FB6F}", 'initial' => "\u{FB70}", 'medial' => "\u{FB71}"],
        'ک' => ['isolated' => "\u{FB8E}", 'final' => "\u{FB8F}", 'initial' => "\u{FB90}", 'medial' => "\u{FB91}"],
        'ڭ' => ['isolated' => "\u{FBD3}", 'final' => "\u{FBD4}", 'initial' => "\u{FBD5}", 'medial' => "\u{FBD6}"],
        'گ' => ['isolated' => "\u{FB92}", 'final' => "\u{FB93}", 'initial' => "\u{FB94}", 'medial' => "\u{FB95}"],
        'ڱ' => ['isolated' => "\u{FB9A}", 'final' => "\u{FB9B}", 'initial' => "\u{FB9C}", 'medial' => "\u{FB9D}"],
        'ڳ' => ['isolated' => "\u{FB96}", 'final' => "\u{FB97}", 'initial' => "\u{FB98}", 'medial' => "\u{FB99}"],
        'ں' => ['isolated' => "\u{FB9E}", 'final' => "\u{FB9F}"],
        'ڻ' => ['isolated' => "\u{FBA0}", 'final' => "\u{FBA1}", 'initial' => "\u{FBA2}", 'medial' => "\u{FBA3}"],
        'ھ' => ['isolated' => "\u{FBAA}", 'final' => "\u{FBAB}", 'initial' => "\u{FBAC}", 'medial' => "\u{FBAD}"],
        'ہ' => ['isolated' => "\u{FBA6}", 'final' => "\u{FBA7}", 'initial' => "\u{FBA8}", 'medial' => "\u{FBA9}"],
        'ۅ' => ['isolated' => "\u{FBE0}", 'final' => "\u{FBE1}"],
        'ۆ' => ['isolated' => "\u{FBD9}", 'final' => "\u{FBDA}"],
        'ۇ' => ['isolated' => "\u{FBD7}", 'final' => "\u{FBD8}"],
        'ۈ' => ['isolated' => "\u{FBDB}", 'final' => "\u{FBDC}"],
        'ۉ' => ['isolated' => "\u{FBE2}", 'final' => "\u{FBE3}"],
        'ۋ' => ['isolated' => "\u{FBDE}", 'final' => "\u{FBDF}"],
        'ی' => ['isolated' => "\u{FBFC}", 'final' => "\u{FBFD}", 'initial' => "\u{FBFE}", 'medial' => "\u{FBFF}"],
        'ې' => ['isolated' => "\u{FBE4}", 'final' => "\u{FBE5}", 'initial' => "\u{FBE6}", 'medial' => "\u{FBE7}"],
        'ے' => ['isolated' => "\u{FBAE}", 'final' => "\u{FBAF}"],
    ];

    /**
     * @var array<string, array<string, string>>
     */
    public const LIGATURES = [
        'لآ' => ['isolated' => "\u{FEF5}", 'final' => "\u{FEF6}"],
        'لأ' => ['isolated' => "\u{FEF7}", 'final' => "\u{FEF8}"],
        'لإ' => ['isolated' => "\u{FEF9}", 'final' => "\u{FEFA}"],
        'لا' => ['isolated' => "\u{FEFB}", 'final' => "\u{FEFC}"],
    ];
}

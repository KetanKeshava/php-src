--TEST--
GH-26617 (bind_textdomain_codeset() accepts codesets that are not NUL-terminated)
--EXTENSIONS--
gettext
--FILE--
<?php
$rejected = [
    'UTF-7', 'utf-7', 'UTF7', 'UTF-7//TRANSLIT',
    'UTF-16', 'UTF-16LE', 'UTF-16BE', 'UTF16',
    'UTF-32', 'UTF-32LE', 'UTF-32BE', 'UTF32',
    'UCS-2', 'UCS2', 'UCS-4', 'UCS4',
    'UNICODE', 'csUnicode', 'csUCS4', 'WCHAR_T',
];
foreach ($rejected as $codeset) {
    try {
        bind_textdomain_codeset('messages', $codeset);
        echo "$codeset: accepted\n";
    } catch (ValueError $e) {
        echo "$codeset: {$e->getMessage()}\n";
    }
}

// Not checking the return value, as it is false on musl prior to v1.2.6.
foreach (['UTF-8', 'utf8', 'ISO-8859-1', 'EUC-JP', null] as $codeset) {
    bind_textdomain_codeset('messages', $codeset);
    echo $codeset ?? 'null', ": accepted\n";
}
?>
--EXPECT--
UTF-7: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
utf-7: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UTF7: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UTF-7//TRANSLIT: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UTF-16: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UTF-16LE: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UTF-16BE: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UTF16: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UTF-32: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UTF-32LE: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UTF-32BE: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UTF32: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UCS-2: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UCS2: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UCS-4: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UCS4: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UNICODE: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
csUnicode: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
csUCS4: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
WCHAR_T: bind_textdomain_codeset(): Argument #2 ($codeset) must not be a UTF-7, UTF-16, UTF-32, UCS-2, or UCS-4 encoding
UTF-8: accepted
utf8: accepted
ISO-8859-1: accepted
EUC-JP: accepted
null: accepted

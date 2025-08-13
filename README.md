# Yiddish PHP Library

A PHP library for processing Yiddish text, including transliteration, loshn-koydesh pronunciation, and text normalization.

This is a PHP port of the [original Python yiddish library](https://github.com/ibleaman/yiddish/) by Isaac L. Bleaman.

## Installation

Install via Composer:

```bash
composer require yakov/yiddish-php
```

## Features

- **Transliteration**: Convert Yiddish text to Latin characters
- **Loshn-koydesh support**: Proper pronunciation of Hebrew/Aramaic words in Yiddish
- **Character normalization**: Convert between precombined and decomposed Unicode forms
- **Hasidic orthography**: Convert YIVO orthography to Hasidic spelling conventions
- **Soviet orthography conversion**: Convert Soviet-style Yiddish to standard orthography

## Usage

### Basic Transliteration

```php
use Yakov\Yiddish\Yiddish;

// Basic transliteration
$yiddish = new Yiddish();
$result = $yiddish->transilterate('שלום עליכם');
echo $result; // "sholem aleykhem"
```

### Loshn-koydesh Transliteration

```php
use Yakov\Yiddish\Yiddish;

// With loshn-koydesh pronunciation data
$yiddish = new Yiddish('path/to/orthographic-to-phonetic.txt');
$result = $yiddish->transilterate('משפּחה', true);
echo $result; // "mishpokhe" (instead of "mshpkhh")
```

### Text Normalization

```php
use Yakov\Yiddish\Yiddish;

$yiddish = new Yiddish();

// Convert to precombined Unicode characters
$precombined = $yiddish->replaceWithPrecombined('יי');
echo $precombined; // "ײ"

// Strip diacritics
$stripped = $yiddish->stripDiacritics('שלום');
echo $stripped;

// Replace punctuation
$punctuation = $yiddish->replacePunctuation("test-word");
echo $punctuation; // "test־word"
```

### Hasidic Orthography

```php
use Yakov\Yiddish\Yiddish;

$yiddish = new Yiddish();
$yiddish->loadHasidifyData('path/to/hasidify_lexicon');
$hasidic = $yiddish->hasidify('YIVO text here');
```

### Soviet Orthography

```php
use Yakov\Yiddish\Yiddish;

$yiddish = new Yiddish();
$standard = $yiddish->desovietify('Soviet orthography text');
```

## API Reference

### Constructor

```php
public function __construct(?string $respellings_path = null)
```

- `$respellings_path`: Optional path to loshn-koydesh pronunciation data file

### Methods

#### Transliteration

```php
public function transilterate(string $string, bool $loshn_koydesh = false, bool $loc = false): string
```

- `$string`: Yiddish text to transliterate
- `$loshn_koydesh`: Use loshn-koydesh pronunciation (requires data file)
- `$loc`: Use Library of Congress transliteration with diacritics

#### Text Processing

```php
public function replaceWithPrecombined(string $string): string
public function replaceWithDecomposed(string $string, bool $vov_yud = false): string
public function replacePunctuation(string $string): string
public function stripDiacritics(string $string): string
```

#### Orthography Conversion

```php
public function hasidify(string $text): string
public function desovietify(string $text): string
public function respellLoshnKoydesh(string $text): string
public function spellLoshnKoydesh(string $text): string
```

#### German Romanization

```php
public function romaniseGerman(string $text): string
```

For automatic segmentation using German orthographic conventions.

## Data Files

The library requires the `orthographic-to-phonetic.txt` file for loshn-koydesh functionality. This file contains mappings from orthographic Hebrew/Aramaic words to their Yiddish pronunciations.

For Hasidic orthography conversion, additional CSV files are needed in the `hasidify_lexicon` directory.

## Requirements

- PHP 7.4 or higher
- mbstring extension (for Unicode support)

## License

MIT License

## Credits

Based on the original Python library by Isaac L. Bleaman:
- GitHub: https://github.com/ibleaman/yiddish/
- Documentation: [Yiddish NLP resources](https://github.com/ibleaman/yiddish/)

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.
# ISO Data Dictionary

This dictionary describes the bundled PHP data and the corresponding SQL tables. Column names below match the stored names exactly. SQL table names may have an application-specific prefix.

All identifiers and codes are strings, including 3 digit numeric codes such as `036` and `009`. Preserve their leading zeros. `null` means that a value is absent; it is not an empty string, zero or `false`. The browsers display null values as "(not set)".

The five public record models expose their primary key through the read-only `$id` alias. `id` is not an additional stored column. The two association tables have composite primary keys and are accessed through model relations.

## ISO 3166 - Countries

### iso_country

Column                   | Description
------------------------ | -----------
alpha_3                  | The unique 3 letter code for the country or territory.
alpha_2                  | The 2 letter code for the country or territory (primary key).
numeric                  | The 3 digit numeric code for the country or territory; null where none is assigned in this dataset.
name_en                  | The country name in English.
name_fr                  | The country name in French.
name_es                  | The country name in Spanish.
name_ru                  | The country name in Russian.
name_zh                  | The country name in Chinese.
name_ar                  | The country name in Arabic.
continent_code           | The 2 letter continent code; references `iso_continent.continent_code`.
region_code              | The 3 digit geographic region code; references `iso_region.region_code`, or null if not assigned.
sub_region_code          | The 3 digit geographic subregion code; references `iso_region.region_code`, or null if not assigned.
intermediate_region_code | The 3 digit intermediate geographic region code; references `iso_region.region_code`, or null if not assigned.

The bundled data includes Kosovo as `XK` / `XKX`, with no numeric code.

### iso_continent

Column         | Description
-------------- | -----------
continent_code | The 2 letter code for the continent (primary key).
continent_en   | The continent name in English.
continent_fr   | The continent name in French.
continent_es   | The continent name in Spanish.
continent_ru   | The continent name in Russian.
continent_zh   | The continent name in Chinese.
continent_ar   | The continent name in Arabic.

The continent codes used by this package are `AF` (Africa), `AN` (Antarctica), `AS` (Asia), `EU` (Europe), `NA` (North America), `OC` (Oceania) and `SA` (South America). They are separate from the numeric geographic region codes.

### iso_region

Column         | Description
-------------- | -----------
region_code    | The 3 digit geographic code for the region, subregion or intermediate region (primary key). Includes `001` for World.
parent_region  | The 3 digit code for the immediate parent; references `iso_region.region_code`, or null for the root region.
region_name_en | The region name in English.
region_name_fr | The region name in French.
region_name_es | The region name in Spanish.
region_name_ru | The region name in Russian.
region_name_zh | The region name in Chinese.
region_name_ar | The region name in Arabic.

The geographic hierarchy uses UN M49 region codes. For example, `053` (Australia and New Zealand) has parent `009` (Oceania), whose parent is `001` (World). See the [UN M49 geographic classification](https://unstats.un.org/unsd/methodology/M49/).

## ISO 639 - Languages

### iso_language

Column        | Description
------------- | -----------
iso639_3      | The 3 letter ISO 639-3 language identifier (primary key).
part2b        | The 3 letter ISO 639-2 bibliographic code, or null if none is provided.
part2t        | The 3 letter ISO 639-2 terminology code, or null if none is provided.
part1         | The 2 letter ISO 639-1 code, or null if none is provided.
ref_name      | The reference name associated with the language identifier; not an automatically translated display name.
scope         | The identifier scope: `I` for an individual language, `M` for a macrolanguage, or `S` for a special code.
language_type | The language type. Values in this dataset are `L` (living), `E` (extinct), `H` (historical), `C` (constructed) and `S` (special).
level         | An additional classification retained from the source dataset: `language`, `family` or `dialect`. This is separate from the ISO scope and language type fields.

`print_name` is not stored in this package. Use `ref_name` for the supplied reference name. For details of bibliographic and terminology codes, see the [Library of Congress ISO 639-2 documentation](https://www.loc.gov/standards/iso639-2/ascii_8bits.html).

A language record identifies a language; it does not specify which languages an application enables, provide application message translations, or determine a script and country locale.

### iso_country_language

Column     | Description
---------- | -----------
country_id | The 2 letter country code; references `iso_country.alpha_2`.
iso639_3   | The 3 letter language identifier; references `iso_language.iso639_3`.

The pair (`country_id`, `iso639_3`) is the composite primary key. Each row associates a language with a country in the bundled data. It does not indicate official status, speaker population, preference order or the application's supported languages.

## ISO 4217 - Currencies

### iso_currency

Column         | Description
-------------- | -----------
iso4217        | The 3 letter code for the currency or monetary unit (primary key).
numeric        | The unique 3 digit numeric code, stored as a string.
name_en        | The currency name in English.
name_es        | The currency name in Spanish, or null if not provided.
name_fr        | The currency name in French, or null if not provided.
symbol         | The supplied currency symbol or display abbreviation.
suffix         | A boolean display hint: `true` places the symbol after the amount; `false` places it before the amount.
minor_unit     | The number of decimal places in the minor unit, or null if unspecified or not applicable. For a value `n`, one minor unit is `10^-n` major units; for example, `2` means one hundredth. Zero is a valid value.
marked_as_fund | A boolean recording whether the source data marks the entry as a fund. `false` means it is not marked in this dataset.

`suffix` and `marked_as_fund` are PHP booleans in the bundled arrays and integer flags (`1` / `0`) in SQL records. The browsers render both forms as `true` or `false`. `minor_unit` is an integer when present; it is not a code string.

Symbol placement is a supplied display hint rather than a locale-aware formatting rule. A null `minor_unit` must not be interpreted as zero decimal places. The fund flag records the source marker and is not a comprehensive classification of monetary units.

### iso_currency_country

Column     | Description
---------- | -----------
iso4217    | The 3 letter currency code; references `iso_currency.iso4217`.
country_id | The 2 letter country code; references `iso_country.alpha_2`.

The pair (`iso4217`, `country_id`) is the composite primary key. Each row associates a currency with a country in the bundled data. Multiple currencies can be associated with one country, and one currency can be associated with multiple countries. The association does not include effective dates or a preferred currency.

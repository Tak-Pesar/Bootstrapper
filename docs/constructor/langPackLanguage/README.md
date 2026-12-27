[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / langPackLanguage

# langPackLanguage

Identifies a localization pack

```tl
langPackLanguage#eeca5ce3 flags:# official:flags.0?true rtl:flags.2?true beta:flags.3?true name:string native_name:string lang_code:string base_lang_code:flags.1?string plural_code:string strings_count:int translated_count:int translations_url:string = LangPackLanguage;
```

* ID : `#eeca5ce3`
* Schema : API , Layer 233
* Added : [Layer 67](../../layer/67/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/langPackLanguage/](https://tl.liveproto.dev/constructor/langPackLanguage/)
* Telegram docs : [core.telegram.org/constructor/langPackLanguage](https://core.telegram.org/constructor/langPackLanguage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `official` | `true` | Flag `flags.0` | Whether the language pack is official |
| `rtl` | `true` | Flag `flags.2` | Is this a localization pack for an RTL language |
| `beta` | `true` | Flag `flags.3` | Is this a beta localization pack? |
| `name` | `string` | Required | Language name |
| `native_name` | `string` | Required | Language name in the language itself |
| `lang_code` | `string` | Required | Language code (pack identifier) |
| `base_lang_code` | `string` | Optional `flags.1` | Identifier of a base language pack; may be empty. If a string is missed in the language pack, then it should be fetched from base language pack. Unsupported in custom language packs |
| `plural_code` | `string` | Required | A language code to be used to apply plural forms. See https://www.unicode.org/cldr/charts/latest/supplemental/language\_plural\_rules.html for more info |
| `strings_count` | `int` | Required | Total number of non-deleted strings from the language pack |
| `translated_count` | `int` | Required | Total number of translated strings from the language pack |
| `translations_url` | `string` | Required | Link to language translation interface; empty for custom local language packs |

## Type

[`LangPackLanguage`](../../type/LangPackLanguage/README.md)

## Related

[`langPackDifference`](../../constructor/langPackDifference/README.md) , [`langPackString`](../../constructor/langPackString/README.md) , [`updateLangPack`](../../constructor/updateLangPack/README.md) , [`langPackStringDeleted`](../../constructor/langPackStringDeleted/README.md) , [`langPackStringPluralized`](../../constructor/langPackStringPluralized/README.md) , [`updateLangPackTooLong`](../../constructor/updateLangPackTooLong/README.md) , [`emojiLanguage`](../../constructor/emojiLanguage/README.md) , [`stickerPack`](../../constructor/stickerPack/README.md)

## Layer history

* [Layer 90](../../layer/90/README.md) : Changed
* [Layer 89](../../layer/89/README.md) : Changed
* [Layer 87](../../layer/87/README.md) : Changed
* [Layer 67](../../layer/67/README.md) : Added

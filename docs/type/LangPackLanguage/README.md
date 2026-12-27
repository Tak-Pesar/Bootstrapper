[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / LangPackLanguage

# LangPackLanguage

Language pack language

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/LangPackLanguage/](https://tl.liveproto.dev/type/LangPackLanguage/)
* Telegram docs : [core.telegram.org/type/LangPackLanguage](https://core.telegram.org/type/LangPackLanguage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`langPackLanguage`](../../constructor/langPackLanguage/README.md) | `#eeca5ce3` | Identifies a localization pack |

## Signature

```tl
langPackLanguage#eeca5ce3 flags:# official:flags.0?true rtl:flags.2?true beta:flags.3?true name:string native_name:string lang_code:string base_lang_code:flags.1?string plural_code:string strings_count:int translated_count:int translations_url:string = LangPackLanguage;
```

## Used by

### Returned by 2

[`langpack.getLanguage`](../../method/langpack.getLanguage/README.md) , [`langpack.getLanguages`](../../method/langpack.getLanguages/README.md)

## Layer history

* [Layer 67](../../layer/67/README.md) : Added

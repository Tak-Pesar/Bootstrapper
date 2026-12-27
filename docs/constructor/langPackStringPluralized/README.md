[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / langPackStringPluralized

# langPackStringPluralized

A language pack string which has different forms based on the number of some object it mentions. See https://www.unicode.org/cldr/charts/latest/supplemental/language\_plural\_rules.html for more info

```tl
langPackStringPluralized#6c47ac9f flags:# key:string zero_value:flags.0?string one_value:flags.1?string two_value:flags.2?string few_value:flags.3?string many_value:flags.4?string other_value:string = LangPackString;
```

* ID : `#6c47ac9f`
* Schema : API , Layer 233
* Added : [Layer 67](../../layer/67/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/langPackStringPluralized/](https://tl.liveproto.dev/constructor/langPackStringPluralized/)
* Telegram docs : [core.telegram.org/constructor/langPackStringPluralized](https://core.telegram.org/constructor/langPackStringPluralized)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `key` | `string` | Required | Localization key |
| `zero_value` | `string` | Optional `flags.0` | Value for zero objects |
| `one_value` | `string` | Optional `flags.1` | Value for one object |
| `two_value` | `string` | Optional `flags.2` | Value for two objects |
| `few_value` | `string` | Optional `flags.3` | Value for a few objects |
| `many_value` | `string` | Optional `flags.4` | Value for many objects |
| `other_value` | `string` | Required | Default value |

## Type

[`LangPackString`](../../type/LangPackString/README.md)

Other constructors of this type : [`langPackString`](../../constructor/langPackString/README.md) , [`langPackStringDeleted`](../../constructor/langPackStringDeleted/README.md)

## Related

[`langPackString`](../../constructor/langPackString/README.md) , [`langPackStringDeleted`](../../constructor/langPackStringDeleted/README.md) , [`langPackDifference`](../../constructor/langPackDifference/README.md) , [`langPackLanguage`](../../constructor/langPackLanguage/README.md) , [`updateLangPack`](../../constructor/updateLangPack/README.md) , [`updateLangPackTooLong`](../../constructor/updateLangPackTooLong/README.md) , [`jsonString`](../../constructor/jsonString/README.md) , [`stickerPack`](../../constructor/stickerPack/README.md)

## Layer history

* [Layer 67](../../layer/67/README.md) : Added

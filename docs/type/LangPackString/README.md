[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / LangPackString

# LangPackString

Language pack string

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/LangPackString/](https://tl.liveproto.dev/type/LangPackString/)
* Telegram docs : [core.telegram.org/type/LangPackString](https://core.telegram.org/type/LangPackString)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`langPackString`](../../constructor/langPackString/README.md) | `#cad181f6` | Translated localization string |
| [`langPackStringPluralized`](../../constructor/langPackStringPluralized/README.md) | `#6c47ac9f` | A language pack string which has different forms based on the number of some object it mentions. See https://www.unicode.org/cldr/charts/latest/suppl… |
| [`langPackStringDeleted`](../../constructor/langPackStringDeleted/README.md) | `#2979eeb2` | Deleted localization string |

## Signature

```tl
langPackString#cad181f6 key:string value:string = LangPackString;
langPackStringPluralized#6c47ac9f flags:# key:string zero_value:flags.0?string one_value:flags.1?string two_value:flags.2?string few_value:flags.3?string many_value:flags.4?string other_value:string = LangPackString;
langPackStringDeleted#2979eeb2 key:string = LangPackString;
```

## Used by

### Returned by 1

[`langpack.getStrings`](../../method/langpack.getStrings/README.md)

### Contained in 1

[`langPackDifference`](../../constructor/langPackDifference/README.md)

## Layer history

* [Layer 67](../../layer/67/README.md) : Added

[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / LangPackDifference

# LangPackDifference

Language pack changes

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/LangPackDifference/](https://tl.liveproto.dev/type/LangPackDifference/)
* Telegram docs : [core.telegram.org/type/LangPackDifference](https://core.telegram.org/type/LangPackDifference)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`langPackDifference`](../../constructor/langPackDifference/README.md) | `#f385c1f6` | Changes to the app's localization pack |

## Signature

```tl
langPackDifference#f385c1f6 lang_code:string from_version:int version:int strings:Vector<LangPackString> = LangPackDifference;
```

## Used by

### Returned by 2

[`langpack.getDifference`](../../method/langpack.getDifference/README.md) , [`langpack.getLangPack`](../../method/langpack.getLangPack/README.md)

### Contained in 1

[`updateLangPack`](../../constructor/updateLangPack/README.md)

## Layer history

* [Layer 67](../../layer/67/README.md) : Added

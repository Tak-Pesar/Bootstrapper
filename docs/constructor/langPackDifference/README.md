[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / langPackDifference

# langPackDifference

Changes to the app's localization pack

```tl
langPackDifference#f385c1f6 lang_code:string from_version:int version:int strings:Vector<LangPackString> = LangPackDifference;
```

* ID : `#f385c1f6`
* Schema : API , Layer 233
* Added : [Layer 67](../../layer/67/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/langPackDifference/](https://tl.liveproto.dev/constructor/langPackDifference/)
* Telegram docs : [core.telegram.org/constructor/langPackDifference](https://core.telegram.org/constructor/langPackDifference)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_code` | `string` | Required | Language code |
| `from_version` | `int` | Required | Previous version number |
| `version` | `int` | Required | New version number |
| `strings` | `Vector<`[`LangPackString`](../../type/LangPackString/README.md)`>` | Required | Localized strings |

## Type

[`LangPackDifference`](../../type/LangPackDifference/README.md)

## Related

[`langPackLanguage`](../../constructor/langPackLanguage/README.md) , [`langPackString`](../../constructor/langPackString/README.md) , [`updateLangPack`](../../constructor/updateLangPack/README.md) , [`langPackStringDeleted`](../../constructor/langPackStringDeleted/README.md) , [`langPackStringPluralized`](../../constructor/langPackStringPluralized/README.md) , [`updateLangPackTooLong`](../../constructor/updateLangPackTooLong/README.md) , [`stickerPack`](../../constructor/stickerPack/README.md) , [`emojiKeywordsDifference`](../../constructor/emojiKeywordsDifference/README.md)

## Layer history

* [Layer 67](../../layer/67/README.md) : Added

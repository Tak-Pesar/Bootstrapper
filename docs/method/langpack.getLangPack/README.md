[Overview](../../README.md) / [Methods](../../methods.md) / [langpack](../../methods.md#langpack) / getLangPack

# langpack.getLangPack

Get localization pack strings

```tl
langpack.getLangPack#f2f2330a lang_pack:string lang_code:string = LangPackDifference;
```

* ID : `#f2f2330a`
* Schema : API , Layer 233
* Added : [Layer 67](../../layer/67/README.md)
* LiveProto TL : [tl.liveproto.dev/method/langpack.getLangPack/](https://tl.liveproto.dev/method/langpack.getLangPack/)
* Telegram docs : [core.telegram.org/method/langpack.getLangPack](https://core.telegram.org/method/langpack.getLangPack)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_pack` | `string` | Required | Platform identifier (i.e. android, tdesktop, etc) |
| `lang_code` | `string` | Required | Either an ISO 639-1 language code or a language pack name obtained from a language pack link |

## Result

[`LangPackDifference`](../../type/LangPackDifference/README.md)

Constructors that can be returned : [`langPackDifference`](../../constructor/langPackDifference/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `LANGUAGE_INVALID` | The specified lang\_code is invalid |
| 400 | `LANG_CODE_NOT_SUPPORTED` | The specified language code is not supported |
| 400 | `LANG_PACK_INVALID` | The provided language pack is invalid |

## Layer history

* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 67](../../layer/67/README.md) : Added

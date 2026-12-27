[Overview](../../README.md) / [Methods](../../methods.md) / [langpack](../../methods.md#langpack) / getDifference

# langpack.getDifference

Get new strings in language pack

```tl
langpack.getDifference#cd984aa5 lang_pack:string lang_code:string from_version:int = LangPackDifference;
```

* ID : `#cd984aa5`
* Schema : API , Layer 233
* Added : [Layer 67](../../layer/67/README.md)
* LiveProto TL : [tl.liveproto.dev/method/langpack.getDifference/](https://tl.liveproto.dev/method/langpack.getDifference/)
* Telegram docs : [core.telegram.org/method/langpack.getDifference](https://core.telegram.org/method/langpack.getDifference)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_pack` | `string` | Required | Platform identifier (i.e. android, tdesktop, etc) |
| `lang_code` | `string` | Required | Either an ISO 639-1 language code or a language pack name obtained from a language pack link |
| `from_version` | `int` | Required | Previous localization pack version |

## Result

[`LangPackDifference`](../../type/LangPackDifference/README.md)

Constructors that can be returned : [`langPackDifference`](../../constructor/langPackDifference/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `LANG_PACK_INVALID` | The provided language pack is invalid |

## Layer history

* [Layer 95](../../layer/95/README.md) : Changed
* [Layer 87](../../layer/87/README.md) : Changed
* [Layer 67](../../layer/67/README.md) : Added

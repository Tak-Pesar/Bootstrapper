[Overview](../../README.md) / [Methods](../../methods.md) / [langpack](../../methods.md#langpack) / getLanguage

# langpack.getLanguage

Get information about a language in a localization pack

```tl
langpack.getLanguage#6a596502 lang_pack:string lang_code:string = LangPackLanguage;
```

* ID : `#6a596502`
* Schema : API , Layer 233
* Added : [Layer 87](../../layer/87/README.md)
* LiveProto TL : [tl.liveproto.dev/method/langpack.getLanguage/](https://tl.liveproto.dev/method/langpack.getLanguage/)
* Telegram docs : [core.telegram.org/method/langpack.getLanguage](https://core.telegram.org/method/langpack.getLanguage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_pack` | `string` | Required | Platform identifier (i.e. android, tdesktop, etc) |
| `lang_code` | `string` | Required | Either an ISO 639-1 language code or a language pack name obtained from a language pack link |

## Result

[`LangPackLanguage`](../../type/LangPackLanguage/README.md)

Constructors that can be returned : [`langPackLanguage`](../../constructor/langPackLanguage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `LANG_CODE_NOT_SUPPORTED` | The specified language code is not supported |
| 400 | `LANG_PACK_INVALID` | The provided language pack is invalid |

## Related

[`langpack.getLanguages`](../../method/langpack.getLanguages/README.md)

## Layer history

* [Layer 87](../../layer/87/README.md) : Added

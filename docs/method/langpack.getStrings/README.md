[Overview](../../README.md) / [Methods](../../methods.md) / [langpack](../../methods.md#langpack) / getStrings

# langpack.getStrings

Get strings from a language pack

```tl
langpack.getStrings#efea3803 lang_pack:string lang_code:string keys:Vector<string> = Vector<LangPackString>;
```

* ID : `#efea3803`
* Schema : API , Layer 233
* Added : [Layer 67](../../layer/67/README.md)
* LiveProto TL : [tl.liveproto.dev/method/langpack.getStrings/](https://tl.liveproto.dev/method/langpack.getStrings/)
* Telegram docs : [core.telegram.org/method/langpack.getStrings](https://core.telegram.org/method/langpack.getStrings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_pack` | `string` | Required | Platform identifier (i.e. android, tdesktop, etc) |
| `lang_code` | `string` | Required | Either an ISO 639-1 language code or a language pack name obtained from a language pack link |
| `keys` | `Vector<string>` | Required | Strings to get |

## Result

`Vector<`[`LangPackString`](../../type/LangPackString/README.md)`>`

Constructors that can be returned : [`langPackString`](../../constructor/langPackString/README.md) , [`langPackStringPluralized`](../../constructor/langPackStringPluralized/README.md) , [`langPackStringDeleted`](../../constructor/langPackStringDeleted/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `LANG_CODE_NOT_SUPPORTED` | The specified language code is not supported |
| 400 | `LANG_PACK_INVALID` | The provided language pack is invalid |

## Layer history

* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 67](../../layer/67/README.md) : Added

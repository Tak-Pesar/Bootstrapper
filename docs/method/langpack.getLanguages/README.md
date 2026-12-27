[Overview](../../README.md) / [Methods](../../methods.md) / [langpack](../../methods.md#langpack) / getLanguages

# langpack.getLanguages

Get information about all languages in a localization pack

```tl
langpack.getLanguages#42c6978f lang_pack:string = Vector<LangPackLanguage>;
```

* ID : `#42c6978f`
* Schema : API , Layer 233
* Added : [Layer 67](../../layer/67/README.md)
* LiveProto TL : [tl.liveproto.dev/method/langpack.getLanguages/](https://tl.liveproto.dev/method/langpack.getLanguages/)
* Telegram docs : [core.telegram.org/method/langpack.getLanguages](https://core.telegram.org/method/langpack.getLanguages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_pack` | `string` | Required | Platform identifier (i.e. android, tdesktop, etc) |

## Result

`Vector<`[`LangPackLanguage`](../../type/LangPackLanguage/README.md)`>`

Constructors that can be returned : [`langPackLanguage`](../../constructor/langPackLanguage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `LANG_PACK_INVALID` | The provided language pack is invalid |

## Related

[`langpack.getLanguage`](../../method/langpack.getLanguage/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 67](../../layer/67/README.md) : Added

[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / passportConfig

# help.passportConfig

Telegram passport configuration

```tl
help.passportConfig#a098d6af hash:int countries_langs:DataJSON = help.PassportConfig;
```

* ID : `#a098d6af`
* Schema : API , Layer 233
* Added : [Layer 85](../../layer/85/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.passportConfig/](https://tl.liveproto.dev/constructor/help.passportConfig/)
* Telegram docs : [core.telegram.org/constructor/help.passportConfig](https://core.telegram.org/constructor/help.passportConfig)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |
| `countries_langs` | [`DataJSON`](../../type/DataJSON/README.md) | Required | Localization |

## Type

[`help.PassportConfig`](../../type/help.PassportConfig/README.md)

Other constructors of this type : [`help.passportConfigNotModified`](../../constructor/help.passportConfigNotModified/README.md)

## Related

[`help.passportConfigNotModified`](../../constructor/help.passportConfigNotModified/README.md) , [`help.appConfig`](../../constructor/help.appConfig/README.md) , [`help.configSimple`](../../constructor/help.configSimple/README.md) , [`help.appConfigNotModified`](../../constructor/help.appConfigNotModified/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Added

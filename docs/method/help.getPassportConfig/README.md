[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / getPassportConfig

# help.getPassportConfig

Get passport configuration

```tl
help.getPassportConfig#c661ad08 hash:int = help.PassportConfig;
```

* ID : `#c661ad08`
* Schema : API , Layer 233
* Added : [Layer 85](../../layer/85/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.getPassportConfig/](https://tl.liveproto.dev/method/help.getPassportConfig/)
* Telegram docs : [core.telegram.org/method/help.getPassportConfig](https://core.telegram.org/method/help.getPassportConfig)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Result

[`help.PassportConfig`](../../type/help.PassportConfig/README.md)

Constructors that can be returned : [`help.passportConfigNotModified`](../../constructor/help.passportConfigNotModified/README.md) , [`help.passportConfig`](../../constructor/help.passportConfig/README.md)

## Related

[`help.getConfig`](../../method/help.getConfig/README.md) , [`help.getAppConfig`](../../method/help.getAppConfig/README.md) , [`help.getCdnConfig`](../../method/help.getCdnConfig/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Added

[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / getAppConfig

# help.getAppConfig

Get app-specific configuration, see client configuration for more info on the result

```tl
help.getAppConfig#61e3f854 hash:int = help.AppConfig;
```

* ID : `#61e3f854`
* Schema : API , Layer 233
* Added : [Layer 90](../../layer/90/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.getAppConfig/](https://tl.liveproto.dev/method/help.getAppConfig/)
* Telegram docs : [core.telegram.org/method/help.getAppConfig](https://core.telegram.org/method/help.getAppConfig)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Result

[`help.AppConfig`](../../type/help.AppConfig/README.md)

Constructors that can be returned : [`help.appConfigNotModified`](../../constructor/help.appConfigNotModified/README.md) , [`help.appConfig`](../../constructor/help.appConfig/README.md)

## Related

[`help.getConfig`](../../method/help.getConfig/README.md) , [`help.getAppUpdate`](../../method/help.getAppUpdate/README.md) , [`help.getCdnConfig`](../../method/help.getCdnConfig/README.md) , [`help.getPassportConfig`](../../method/help.getPassportConfig/README.md) , [`help.saveAppLog`](../../method/help.saveAppLog/README.md)

## Layer history

* [Layer 153](../../layer/153/README.md) : Changed
* [Layer 90](../../layer/90/README.md) : Added

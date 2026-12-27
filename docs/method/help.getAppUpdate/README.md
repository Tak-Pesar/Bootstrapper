[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / getAppUpdate

# help.getAppUpdate

Returns information on update availability for the current application

```tl
help.getAppUpdate#522d5a7d source:string = help.AppUpdate;
```

* ID : `#522d5a7d`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.getAppUpdate/](https://tl.liveproto.dev/method/help.getAppUpdate/)
* Telegram docs : [core.telegram.org/method/help.getAppUpdate](https://core.telegram.org/method/help.getAppUpdate)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `source` | `string` | Required | Source |

## Result

[`help.AppUpdate`](../../type/help.AppUpdate/README.md)

Constructors that can be returned : [`help.appUpdate`](../../constructor/help.appUpdate/README.md) , [`help.noAppUpdate`](../../constructor/help.noAppUpdate/README.md)

## Related

[`help.getAppConfig`](../../method/help.getAppConfig/README.md) , [`help.saveAppLog`](../../method/help.saveAppLog/README.md)

## Layer history

* [Layer 83](../../layer/83/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added

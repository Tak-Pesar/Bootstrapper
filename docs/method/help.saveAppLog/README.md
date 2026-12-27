[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / saveAppLog

# help.saveAppLog

Saves logs of application on the server

```tl
help.saveAppLog#6f02f748 events:Vector<InputAppEvent> = Bool;
```

* ID : `#6f02f748`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.saveAppLog/](https://tl.liveproto.dev/method/help.saveAppLog/)
* Telegram docs : [core.telegram.org/method/help.saveAppLog](https://core.telegram.org/method/help.saveAppLog)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `events` | `Vector<`[`InputAppEvent`](../../type/InputAppEvent/README.md)`>` | Required | List of input events |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`help.getAppConfig`](../../method/help.getAppConfig/README.md) , [`help.getAppUpdate`](../../method/help.getAppUpdate/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added

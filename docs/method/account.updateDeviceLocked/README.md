[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateDeviceLocked

# account.updateDeviceLocked

When client-side passcode lock feature is enabled, will not show message texts in incoming PUSH notifications

```tl
account.updateDeviceLocked#38df3532 period:int = Bool;
```

* ID : `#38df3532`
* Schema : API , Layer 233
* Added : [Layer 25](../../layer/25/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateDeviceLocked/](https://tl.liveproto.dev/method/account.updateDeviceLocked/)
* Telegram docs : [core.telegram.org/method/account.updateDeviceLocked](https://core.telegram.org/method/account.updateDeviceLocked)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `period` | `int` | Required | Inactivity period after which to start hiding message texts in PUSH notifications |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.registerDevice`](../../method/account.registerDevice/README.md) , [`account.unregisterDevice`](../../method/account.unregisterDevice/README.md)

## Layer history

* [Layer 25](../../layer/25/README.md) : Added

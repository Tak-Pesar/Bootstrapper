[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / reportAntiSpamFalsePositive

# channels.reportAntiSpamFalsePositive

Report a native antispam false positive

```tl
channels.reportAntiSpamFalsePositive#a850a693 channel:InputChannel msg_id:int = Bool;
```

* ID : `#a850a693`
* Schema : API , Layer 233
* Added : [Layer 150](../../layer/150/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.reportAntiSpamFalsePositive/](https://tl.liveproto.dev/method/channels.reportAntiSpamFalsePositive/)
* Telegram docs : [core.telegram.org/method/channels.reportAntiSpamFalsePositive](https://core.telegram.org/method/channels.reportAntiSpamFalsePositive)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Supergroup ID |
| `msg_id` | `int` | Required | Message ID that was mistakenly deleted by the native antispam system, taken from the admin log |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Related

[`channels.toggleAntiSpam`](../../method/channels.toggleAntiSpam/README.md) , [`channels.reportSpam`](../../method/channels.reportSpam/README.md)

## Layer history

* [Layer 150](../../layer/150/README.md) : Added

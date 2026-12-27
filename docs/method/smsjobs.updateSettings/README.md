[Overview](../../README.md) / [Methods](../../methods.md) / [smsjobs](../../methods.md#smsjobs) / updateSettings

# smsjobs.updateSettings

Update SMS job settings (official clients only)

```tl
smsjobs.updateSettings#93fa0bf flags:# allow_international:flags.0?true = Bool;
```

* ID : `#093fa0bf`
* Schema : API , Layer 233
* Added : [Layer 175](../../layer/175/README.md)
* LiveProto TL : [tl.liveproto.dev/method/smsjobs.updateSettings/](https://tl.liveproto.dev/method/smsjobs.updateSettings/)
* Telegram docs : [core.telegram.org/method/smsjobs.updateSettings](https://core.telegram.org/method/smsjobs.updateSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `allow_international` | `true` | Flag `flags.0` | Allow international numbers? |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `NOT_JOINED` | The current user hasn't joined the Peer-to-Peer Login Program |

## Layer history

* [Layer 175](../../layer/175/README.md) : Added

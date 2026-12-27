[Overview](../../README.md) / [Methods](../../methods.md) / [smsjobs](../../methods.md#smsjobs) / leave

# smsjobs.leave

Disable SMS jobs (official clients only)

```tl
smsjobs.leave#9898ad73 = Bool;
```

* ID : `#9898ad73`
* Schema : API , Layer 233
* Added : [Layer 175](../../layer/175/README.md)
* LiveProto TL : [tl.liveproto.dev/method/smsjobs.leave/](https://tl.liveproto.dev/method/smsjobs.leave/)
* Telegram docs : [core.telegram.org/method/smsjobs.leave](https://core.telegram.org/method/smsjobs.leave)

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `NOT_JOINED` | The current user hasn't joined the Peer-to-Peer Login Program |

## Layer history

* [Layer 175](../../layer/175/README.md) : Added

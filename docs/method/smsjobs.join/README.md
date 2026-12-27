[Overview](../../README.md) / [Methods](../../methods.md) / [smsjobs](../../methods.md#smsjobs) / join

# smsjobs.join

Enable SMS jobs (official clients only)

```tl
smsjobs.join#a74ece2d = Bool;
```

* ID : `#a74ece2d`
* Schema : API , Layer 233
* Added : [Layer 175](../../layer/175/README.md)
* LiveProto TL : [tl.liveproto.dev/method/smsjobs.join/](https://tl.liveproto.dev/method/smsjobs.join/)
* Telegram docs : [core.telegram.org/method/smsjobs.join](https://core.telegram.org/method/smsjobs.join)

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `NOT_ELIGIBLE` | The current user is not eligible to join the Peer-to-Peer Login Program |

## Layer history

* [Layer 175](../../layer/175/README.md) : Added

[Overview](../../README.md) / [Methods](../../methods.md) / [smsjobs](../../methods.md#smsjobs) / getStatus

# smsjobs.getStatus

Get SMS jobs status (official clients only)

```tl
smsjobs.getStatus#10a698e8 = smsjobs.Status;
```

* ID : `#10a698e8`
* Schema : API , Layer 233
* Added : [Layer 175](../../layer/175/README.md)
* LiveProto TL : [tl.liveproto.dev/method/smsjobs.getStatus/](https://tl.liveproto.dev/method/smsjobs.getStatus/)
* Telegram docs : [core.telegram.org/method/smsjobs.getStatus](https://core.telegram.org/method/smsjobs.getStatus)

## Result

[`smsjobs.Status`](../../type/smsjobs.Status/README.md)

Constructors that can be returned : [`smsjobs.status`](../../constructor/smsjobs.status/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `NOT_JOINED` | The current user hasn't joined the Peer-to-Peer Login Program |

## Layer history

* [Layer 175](../../layer/175/README.md) : Added

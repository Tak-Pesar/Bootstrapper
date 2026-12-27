[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getFactCheck

# messages.getFactCheck

Fetch one or more factchecks, see here for the full flow

```tl
messages.getFactCheck#b9cdc5ee peer:InputPeer msg_id:Vector<int> = Vector<FactCheck>;
```

* ID : `#b9cdc5ee`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getFactCheck/](https://tl.liveproto.dev/method/messages.getFactCheck/)
* Telegram docs : [core.telegram.org/method/messages.getFactCheck](https://core.telegram.org/method/messages.getFactCheck)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the messages were sent |
| `msg_id` | `Vector<int>` | Required | Messages that have associated [factCheck](../../constructor/factCheck/README.md) constructors with the need\_check flag set |

## Result

`Vector<`[`FactCheck`](../../type/FactCheck/README.md)`>`

Constructors that can be returned : [`factCheck`](../../constructor/factCheck/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deleteFactCheck`](../../method/messages.deleteFactCheck/README.md) , [`messages.editFactCheck`](../../method/messages.editFactCheck/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Added

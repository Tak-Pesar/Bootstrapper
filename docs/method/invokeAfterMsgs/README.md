[Overview](../../README.md) / [Methods](../../methods.md) / [global](../../methods.md#global) / invokeAfterMsgs

# invokeAfterMsgs

Invokes a query after a successful completion of previous queries

```tl
invokeAfterMsgs#3dc4b4f0 {X:Type} msg_ids:Vector<long> query:!X = X;
```

* ID : `#3dc4b4f0`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/invokeAfterMsgs/](https://tl.liveproto.dev/method/invokeAfterMsgs/)
* Telegram docs : [core.telegram.org/method/invokeAfterMsgs](https://core.telegram.org/method/invokeAfterMsgs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `msg_ids` | `Vector<long>` | Required | List of messages on which a current query depends |
| `query` | `!X` | Required | The query itself |

## Result

`X`

## Related

[`invokeAfterMsg`](../../method/invokeAfterMsg/README.md) , [`invokeWithLayer`](../../method/invokeWithLayer/README.md) , [`invokeWithoutUpdates`](../../method/invokeWithoutUpdates/README.md) , [`invokeWithTakeout`](../../method/invokeWithTakeout/README.md) , [`invokeWithApnsSecret`](../../method/invokeWithApnsSecret/README.md) , [`invokeWithBusinessConnection`](../../method/invokeWithBusinessConnection/README.md) , [`invokeWithMessagesRange`](../../method/invokeWithMessagesRange/README.md) , [`invokeWithReCaptcha`](../../method/invokeWithReCaptcha/README.md)

## Layer history

* [Layer 25](../../layer/25/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added

[Overview](../../README.md) / [Methods](../../methods.md) / [global](../../methods.md#global) / invokeAfterMsg

# invokeAfterMsg

Invokes a query after successful completion of one of the previous queries

```tl
invokeAfterMsg#cb9f372d {X:Type} msg_id:long query:!X = X;
```

* ID : `#cb9f372d`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/invokeAfterMsg/](https://tl.liveproto.dev/method/invokeAfterMsg/)
* Telegram docs : [core.telegram.org/method/invokeAfterMsg](https://core.telegram.org/method/invokeAfterMsg)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `msg_id` | `long` | Required | Message identifier on which a current query depends |
| `query` | `!X` | Required | The query itself |

## Result

`X`

## Related

[`invokeAfterMsgs`](../../method/invokeAfterMsgs/README.md) , [`invokeWithLayer`](../../method/invokeWithLayer/README.md) , [`invokeWithoutUpdates`](../../method/invokeWithoutUpdates/README.md) , [`invokeWithTakeout`](../../method/invokeWithTakeout/README.md) , [`invokeWithApnsSecret`](../../method/invokeWithApnsSecret/README.md) , [`invokeWithBusinessConnection`](../../method/invokeWithBusinessConnection/README.md) , [`invokeWithMessagesRange`](../../method/invokeWithMessagesRange/README.md) , [`invokeWithReCaptcha`](../../method/invokeWithReCaptcha/README.md)

## Layer history

* [Layer 25](../../layer/25/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added

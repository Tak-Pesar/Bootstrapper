[Overview](../../README.md) / [Methods](../../methods.md) / [global](../../methods.md#global) / invokeWithoutUpdates

# invokeWithoutUpdates

Invoke a request without subscribing the used connection for updates (this is enabled by default for file queries)

```tl
invokeWithoutUpdates#bf9459b7 {X:Type} query:!X = X;
```

* ID : `#bf9459b7`
* Schema : API , Layer 233
* Added : [Layer 28](../../layer/28/README.md)
* LiveProto TL : [tl.liveproto.dev/method/invokeWithoutUpdates/](https://tl.liveproto.dev/method/invokeWithoutUpdates/)
* Telegram docs : [core.telegram.org/method/invokeWithoutUpdates](https://core.telegram.org/method/invokeWithoutUpdates)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `query` | `!X` | Required | The query |

## Result

`X`

## Related

[`invokeAfterMsg`](../../method/invokeAfterMsg/README.md) , [`invokeAfterMsgs`](../../method/invokeAfterMsgs/README.md) , [`invokeWithLayer`](../../method/invokeWithLayer/README.md) , [`invokeWithTakeout`](../../method/invokeWithTakeout/README.md) , [`invokeWithApnsSecret`](../../method/invokeWithApnsSecret/README.md) , [`invokeWithBusinessConnection`](../../method/invokeWithBusinessConnection/README.md) , [`invokeWithMessagesRange`](../../method/invokeWithMessagesRange/README.md) , [`invokeWithReCaptcha`](../../method/invokeWithReCaptcha/README.md)

## Layer history

* [Layer 28](../../layer/28/README.md) : Added

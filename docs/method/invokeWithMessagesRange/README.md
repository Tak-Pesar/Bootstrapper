[Overview](../../README.md) / [Methods](../../methods.md) / [global](../../methods.md#global) / invokeWithMessagesRange

# invokeWithMessagesRange

Invoke with the given message range

```tl
invokeWithMessagesRange#365275f2 {X:Type} range:MessageRange query:!X = X;
```

* ID : `#365275f2`
* Schema : API , Layer 233
* Added : [Layer 81](../../layer/81/README.md)
* LiveProto TL : [tl.liveproto.dev/method/invokeWithMessagesRange/](https://tl.liveproto.dev/method/invokeWithMessagesRange/)
* Telegram docs : [core.telegram.org/method/invokeWithMessagesRange](https://core.telegram.org/method/invokeWithMessagesRange)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `range` | [`MessageRange`](../../type/MessageRange/README.md) | Required | Message range |
| `query` | `!X` | Required | Query |

## Result

`X`

## Related

[`invokeWithLayer`](../../method/invokeWithLayer/README.md) , [`invokeWithTakeout`](../../method/invokeWithTakeout/README.md) , [`invokeWithApnsSecret`](../../method/invokeWithApnsSecret/README.md) , [`invokeWithBusinessConnection`](../../method/invokeWithBusinessConnection/README.md) , [`invokeWithReCaptcha`](../../method/invokeWithReCaptcha/README.md) , [`invokeWithGooglePlayIntegrity`](../../method/invokeWithGooglePlayIntegrity/README.md) , [`invokeAfterMsg`](../../method/invokeAfterMsg/README.md) , [`invokeAfterMsgs`](../../method/invokeAfterMsgs/README.md)

## Layer history

* [Layer 81](../../layer/81/README.md) : Added

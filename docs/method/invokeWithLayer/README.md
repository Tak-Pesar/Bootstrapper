[Overview](../../README.md) / [Methods](../../methods.md) / [global](../../methods.md#global) / invokeWithLayer

# invokeWithLayer

Invoke the specified query using the specified API layer

```tl
invokeWithLayer#da9b0d0d {X:Type} layer:int query:!X = X;
```

* ID : `#da9b0d0d`
* Schema : API , Layer 233
* Added : [Layer 25](../../layer/25/README.md)
* LiveProto TL : [tl.liveproto.dev/method/invokeWithLayer/](https://tl.liveproto.dev/method/invokeWithLayer/)
* Telegram docs : [core.telegram.org/method/invokeWithLayer](https://core.telegram.org/method/invokeWithLayer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `layer` | `int` | Required | The layer to use |
| `query` | `!X` | Required | The query |

## Result

`X`

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AUTH_BYTES_INVALID` | The provided authorization is invalid |
| 400 | `CDN_METHOD_INVALID` | You can't call this method in a CDN DC |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `CONNECTION_API_ID_INVALID` | The provided API id is invalid |
| 400 | `CONNECTION_LAYER_INVALID` | Layer invalid |
| 406 | `INVITE_HASH_EXPIRED` | The invite link has expired |

## Related

[`invokeWithTakeout`](../../method/invokeWithTakeout/README.md) , [`invokeWithApnsSecret`](../../method/invokeWithApnsSecret/README.md) , [`invokeWithBusinessConnection`](../../method/invokeWithBusinessConnection/README.md) , [`invokeWithMessagesRange`](../../method/invokeWithMessagesRange/README.md) , [`invokeWithReCaptcha`](../../method/invokeWithReCaptcha/README.md) , [`invokeWithGooglePlayIntegrity`](../../method/invokeWithGooglePlayIntegrity/README.md) , [`invokeAfterMsg`](../../method/invokeAfterMsg/README.md) , [`invokeAfterMsgs`](../../method/invokeAfterMsgs/README.md)

## Layer history

* [Layer 25](../../layer/25/README.md) : Added

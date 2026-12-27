[Overview](../../README.md) / [Methods](../../methods.md) / [global](../../methods.md#global) / invokeWithApnsSecret

# invokeWithApnsSecret

Official clients only, invoke with Apple push verification

```tl
invokeWithApnsSecret#0dae54f8 {X:Type} nonce:string secret:string query:!X = X;
```

* ID : `#0dae54f8`
* Schema : API , Layer 233
* Added : [Layer 180](../../layer/180/README.md)
* LiveProto TL : [tl.liveproto.dev/method/invokeWithApnsSecret/](https://tl.liveproto.dev/method/invokeWithApnsSecret/)
* Telegram docs : [core.telegram.org/method/invokeWithApnsSecret](https://core.telegram.org/method/invokeWithApnsSecret)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `nonce` | `string` | Required | Nonce |
| `secret` | `string` | Required | Secret |
| `query` | `!X` | Required | Query |

## Result

`X`

## Related

[`invokeWithLayer`](../../method/invokeWithLayer/README.md) , [`invokeWithTakeout`](../../method/invokeWithTakeout/README.md) , [`invokeWithBusinessConnection`](../../method/invokeWithBusinessConnection/README.md) , [`invokeWithMessagesRange`](../../method/invokeWithMessagesRange/README.md) , [`invokeWithReCaptcha`](../../method/invokeWithReCaptcha/README.md) , [`invokeWithGooglePlayIntegrity`](../../method/invokeWithGooglePlayIntegrity/README.md) , [`invokeAfterMsg`](../../method/invokeAfterMsg/README.md) , [`invokeAfterMsgs`](../../method/invokeAfterMsgs/README.md)

## Layer history

* [Layer 180](../../layer/180/README.md) : Added

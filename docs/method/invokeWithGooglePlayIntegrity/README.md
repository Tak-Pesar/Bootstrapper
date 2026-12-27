[Overview](../../README.md) / [Methods](../../methods.md) / [global](../../methods.md#global) / invokeWithGooglePlayIntegrity

# invokeWithGooglePlayIntegrity

Official clients only, invoke with Google Play Integrity token

```tl
invokeWithGooglePlayIntegrity#1df92984 {X:Type} nonce:string token:string query:!X = X;
```

* ID : `#1df92984`
* Schema : API , Layer 233
* Added : [Layer 180](../../layer/180/README.md)
* LiveProto TL : [tl.liveproto.dev/method/invokeWithGooglePlayIntegrity/](https://tl.liveproto.dev/method/invokeWithGooglePlayIntegrity/)
* Telegram docs : [core.telegram.org/method/invokeWithGooglePlayIntegrity](https://core.telegram.org/method/invokeWithGooglePlayIntegrity)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `nonce` | `string` | Required | Nonce |
| `token` | `string` | Required | Token |
| `query` | `!X` | Required | Query |

## Result

`X`

## Related

[`invokeWithLayer`](../../method/invokeWithLayer/README.md) , [`invokeWithTakeout`](../../method/invokeWithTakeout/README.md) , [`invokeWithApnsSecret`](../../method/invokeWithApnsSecret/README.md) , [`invokeWithBusinessConnection`](../../method/invokeWithBusinessConnection/README.md) , [`invokeWithMessagesRange`](../../method/invokeWithMessagesRange/README.md) , [`invokeWithReCaptcha`](../../method/invokeWithReCaptcha/README.md) , [`invokeAfterMsg`](../../method/invokeAfterMsg/README.md) , [`invokeAfterMsgs`](../../method/invokeAfterMsgs/README.md)

## Layer history

* [Layer 180](../../layer/180/README.md) : Added

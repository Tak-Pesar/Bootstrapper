[Overview](../../README.md) / [Methods](../../methods.md) / [global](../../methods.md#global) / invokeWithReCaptcha

# invokeWithReCaptcha

Official clients only: re-execute a method call that required reCAPTCHA verification via a RECAPTCHA\_CHECK\_%s\_\_%s, where the first placeholder is the action, and the second one is the reCAPTCHA key ID

```tl
invokeWithReCaptcha#adbb0f94 {X:Type} token:string query:!X = X;
```

* ID : `#adbb0f94`
* Schema : API , Layer 233
* Added : [Layer 199](../../layer/199/README.md)
* LiveProto TL : [tl.liveproto.dev/method/invokeWithReCaptcha/](https://tl.liveproto.dev/method/invokeWithReCaptcha/)
* Telegram docs : [core.telegram.org/method/invokeWithReCaptcha](https://core.telegram.org/method/invokeWithReCaptcha)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `token` | `string` | Required | reCAPTCHA token received after verification |
| `query` | `!X` | Required | The original method call |

## Result

`X`

## Related

[`invokeWithLayer`](../../method/invokeWithLayer/README.md) , [`invokeWithTakeout`](../../method/invokeWithTakeout/README.md) , [`invokeWithApnsSecret`](../../method/invokeWithApnsSecret/README.md) , [`invokeWithBusinessConnection`](../../method/invokeWithBusinessConnection/README.md) , [`invokeWithMessagesRange`](../../method/invokeWithMessagesRange/README.md) , [`invokeWithGooglePlayIntegrity`](../../method/invokeWithGooglePlayIntegrity/README.md) , [`invokeAfterMsg`](../../method/invokeAfterMsg/README.md) , [`invokeAfterMsgs`](../../method/invokeAfterMsgs/README.md)

## Layer history

* [Layer 199](../../layer/199/README.md) : Added

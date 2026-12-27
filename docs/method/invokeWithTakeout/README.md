[Overview](../../README.md) / [Methods](../../methods.md) / [global](../../methods.md#global) / invokeWithTakeout

# invokeWithTakeout

Invoke a method within a takeout session, see here for more info

```tl
invokeWithTakeout#aca9fd2e {X:Type} takeout_id:long query:!X = X;
```

* ID : `#aca9fd2e`
* Schema : API , Layer 233
* Added : [Layer 81](../../layer/81/README.md)
* LiveProto TL : [tl.liveproto.dev/method/invokeWithTakeout/](https://tl.liveproto.dev/method/invokeWithTakeout/)
* Telegram docs : [core.telegram.org/method/invokeWithTakeout](https://core.telegram.org/method/invokeWithTakeout)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `takeout_id` | `long` | Required | Takeout session ID |
| `query` | `!X` | Required | Query |

## Result

`X`

## Related

[`invokeWithLayer`](../../method/invokeWithLayer/README.md) , [`invokeWithApnsSecret`](../../method/invokeWithApnsSecret/README.md) , [`invokeWithBusinessConnection`](../../method/invokeWithBusinessConnection/README.md) , [`invokeWithMessagesRange`](../../method/invokeWithMessagesRange/README.md) , [`invokeWithReCaptcha`](../../method/invokeWithReCaptcha/README.md) , [`invokeWithGooglePlayIntegrity`](../../method/invokeWithGooglePlayIntegrity/README.md) , [`invokeAfterMsg`](../../method/invokeAfterMsg/README.md) , [`invokeAfterMsgs`](../../method/invokeAfterMsgs/README.md)

## Layer history

* [Layer 81](../../layer/81/README.md) : Added

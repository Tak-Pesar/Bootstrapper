[Overview](../../README.md) / [Methods](../../methods.md) / [global](../../methods.md#global) / invokeWithBusinessConnection

# invokeWithBusinessConnection

Invoke a method using a Telegram Business Bot connection, see here for more info, including a list of the methods that can be wrapped in this constructor

```tl
invokeWithBusinessConnection#dd289f8e {X:Type} connection_id:string query:!X = X;
```

* ID : `#dd289f8e`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/invokeWithBusinessConnection/](https://tl.liveproto.dev/method/invokeWithBusinessConnection/)
* Telegram docs : [core.telegram.org/method/invokeWithBusinessConnection](https://core.telegram.org/method/invokeWithBusinessConnection)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `connection_id` | `string` | Required | Business connection ID |
| `query` | `!X` | Required | The actual query |

## Result

`X`

## Related

[`invokeWithLayer`](../../method/invokeWithLayer/README.md) , [`invokeWithTakeout`](../../method/invokeWithTakeout/README.md) , [`invokeWithApnsSecret`](../../method/invokeWithApnsSecret/README.md) , [`invokeWithMessagesRange`](../../method/invokeWithMessagesRange/README.md) , [`invokeWithReCaptcha`](../../method/invokeWithReCaptcha/README.md) , [`invokeWithGooglePlayIntegrity`](../../method/invokeWithGooglePlayIntegrity/README.md) , [`initConnection`](../../method/initConnection/README.md) , [`invokeAfterMsg`](../../method/invokeAfterMsg/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added

[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / declineUrlAuth

# messages.declineUrlAuth

Decline an incoming OAuth authorization request , notifying the server that the user refused the login request

```tl
messages.declineUrlAuth#35436bbc url:string = Bool;
```

* ID : `#35436bbc`
* Schema : API , Layer 233
* Added : [Layer 223](../../layer/223/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.declineUrlAuth/](https://tl.liveproto.dev/method/messages.declineUrlAuth/)
* Telegram docs : [core.telegram.org/method/messages.declineUrlAuth](https://core.telegram.org/method/messages.declineUrlAuth)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | The OAuth deep link from the OAUTH\_REQUEST push notification or the oauth\_request web event |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `URL_INVALID` | Invalid URL provided |

## Related

[`messages.acceptUrlAuth`](../../method/messages.acceptUrlAuth/README.md) , [`messages.requestUrlAuth`](../../method/messages.requestUrlAuth/README.md) , [`messages.checkUrlAuthMatchCode`](../../method/messages.checkUrlAuthMatchCode/README.md) , [`messages.getEmojiURL`](../../method/messages.getEmojiURL/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Added

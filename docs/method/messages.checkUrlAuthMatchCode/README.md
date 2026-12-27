[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / checkUrlAuthMatchCode

# messages.checkUrlAuthMatchCode

Validate the match code selected by the user against the code shown on the login page, as part of the OAuth authorization flow

```tl
messages.checkUrlAuthMatchCode#c9a47b0b url:string match_code:string = Bool;
```

* ID : `#c9a47b0b`
* Schema : API , Layer 233
* Added : [Layer 223](../../layer/223/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.checkUrlAuthMatchCode/](https://tl.liveproto.dev/method/messages.checkUrlAuthMatchCode/)
* Telegram docs : [core.telegram.org/method/messages.checkUrlAuthMatchCode](https://core.telegram.org/method/messages.checkUrlAuthMatchCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | The OAuth deep link |
| `match_code` | `string` | Required | The emoji or code selected by the user from the list in [urlAuthResultRequest](../../constructor/urlAuthResultRequest/README.md).match\_codes |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `URL_INVALID` | Invalid URL provided |

## Related

[`messages.acceptUrlAuth`](../../method/messages.acceptUrlAuth/README.md) , [`messages.declineUrlAuth`](../../method/messages.declineUrlAuth/README.md) , [`messages.requestUrlAuth`](../../method/messages.requestUrlAuth/README.md) , [`messages.getEmojiURL`](../../method/messages.getEmojiURL/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Added

[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / requestUrlAuth

# messages.requestUrlAuth

Get more info about a Seamless Telegram Login authorization request, for more info click here

```tl
messages.requestUrlAuth#894cc99c flags:# peer:flags.1?InputPeer msg_id:flags.1?int button_id:flags.1?int url:flags.2?string in_app_origin:flags.3?string = UrlAuthResult;
```

* ID : `#894cc99c`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.requestUrlAuth/](https://tl.liveproto.dev/method/messages.requestUrlAuth/)
* Telegram docs : [core.telegram.org/method/messages.requestUrlAuth](https://core.telegram.org/method/messages.requestUrlAuth)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.1` | Peer where the message is located |
| `msg_id` | `int` | Optional `flags.1` | The message |
| `button_id` | `int` | Optional `flags.1` | The ID of the button with the authorization request |
| `url` | `string` | Optional `flags.2` | URL used for link URL authorization, click here for more info |
| `in_app_origin` | `string` | Optional `flags.3` | For OAuth authorization from mini apps : the origin of the webview that originated the OAuth request, in the format scheme://host (or scheme://host:port for non-default ports) |

## Result

[`UrlAuthResult`](../../type/UrlAuthResult/README.md)

Constructors that can be returned : [`urlAuthResultRequest`](../../constructor/urlAuthResultRequest/README.md) , [`urlAuthResultAccepted`](../../constructor/urlAuthResultAccepted/README.md) , [`urlAuthResultDefault`](../../constructor/urlAuthResultDefault/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 500 | `OAUTH_REQUEST_INVALID` | The specified OAuth request is invalid |
| 400 | `URL_EXPIRED` | The specified OAuth request has expired |
| 400 | `URL_INVALID` | Invalid URL provided |

## Related

[`messages.acceptUrlAuth`](../../method/messages.acceptUrlAuth/README.md) , [`messages.declineUrlAuth`](../../method/messages.declineUrlAuth/README.md) , [`messages.checkUrlAuthMatchCode`](../../method/messages.checkUrlAuthMatchCode/README.md) , [`messages.getEmojiURL`](../../method/messages.getEmojiURL/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 125](../../layer/125/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added

[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / acceptUrlAuth

# messages.acceptUrlAuth

Use this to accept a Seamless Telegram Login authorization request, for more info click here

```tl
messages.acceptUrlAuth#18dd4e92 flags:# write_allowed:flags.0?true share_phone_number:flags.3?true peer:flags.1?InputPeer msg_id:flags.1?int button_id:flags.1?int url:flags.2?string match_code:flags.4?string tonconnect_session:flags.5?InputTonConnectOauthSession = UrlAuthResult;
```

* ID : `#18dd4e92`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.acceptUrlAuth/](https://tl.liveproto.dev/method/messages.acceptUrlAuth/)
* Telegram docs : [core.telegram.org/method/messages.acceptUrlAuth](https://core.telegram.org/method/messages.acceptUrlAuth)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `write_allowed` | `true` | Flag `flags.0` | Set this flag to allow the bot to send messages to you (if requested) |
| `share_phone_number` | `true` | Flag `flags.3` | Set this flag to share the user's phone number with the bot (if requested via [urlAuthResultRequest](../../constructor/urlAuthResultRequest/README.md).request\_phone\_number and consented to by the user) |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.1` | The location of the message |
| `msg_id` | `int` | Optional `flags.1` | Message ID of the message with the login button |
| `button_id` | `int` | Optional `flags.1` | ID of the login button |
| `url` | `string` | Optional `flags.2` | URL used for link URL authorization, click here for more info |
| `match_code` | `string` | Optional `flags.4` | If [urlAuthResultRequest](../../constructor/urlAuthResultRequest/README.md).match\_codes was set, the emoji or code selected by the user from the provided list; must always be provided when match\_codes is set, even if match\_codes\_first was set and the code was already validated via [messages.checkUrlAuthMatchCode](../../method/messages.checkUrlAuthMatchCode/README.md) |
| `tonconnect_session` | [`InputTonConnectOauthSession`](../../type/InputTonConnectOauthSession/README.md) | Optional `flags.5` |  |

## Result

[`UrlAuthResult`](../../type/UrlAuthResult/README.md)

Constructors that can be returned : [`urlAuthResultRequest`](../../constructor/urlAuthResultRequest/README.md) , [`urlAuthResultAccepted`](../../constructor/urlAuthResultAccepted/README.md) , [`urlAuthResultDefault`](../../constructor/urlAuthResultDefault/README.md)

## Related

[`messages.declineUrlAuth`](../../method/messages.declineUrlAuth/README.md) , [`messages.requestUrlAuth`](../../method/messages.requestUrlAuth/README.md) , [`messages.checkUrlAuthMatchCode`](../../method/messages.checkUrlAuthMatchCode/README.md) , [`messages.getEmojiURL`](../../method/messages.getEmojiURL/README.md)

## Layer history

* [Layer 231](../../layer/231/README.md) : Changed
* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 125](../../layer/125/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added

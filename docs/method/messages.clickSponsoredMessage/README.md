[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / clickSponsoredMessage

# messages.clickSponsoredMessage

Informs the server that the user has interacted with a sponsored message in one of the ways listed here

```tl
messages.clickSponsoredMessage#8235057e flags:# media:flags.0?true fullscreen:flags.1?true random_id:bytes = Bool;
```

* ID : `#8235057e`
* Schema : API , Layer 233
* Added : [Layer 192](../../layer/192/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.clickSponsoredMessage/](https://tl.liveproto.dev/method/messages.clickSponsoredMessage/)
* Telegram docs : [core.telegram.org/method/messages.clickSponsoredMessage](https://core.telegram.org/method/messages.clickSponsoredMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `media` | `true` | Flag `flags.0` | The user clicked on the media |
| `fullscreen` | `true` | Flag `flags.1` | The user expanded the video to full screen, and then clicked on it |
| `random_id` | `bytes` | Required | The ad's unique ID. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.getSponsoredMessages`](../../method/messages.getSponsoredMessages/README.md) , [`messages.reportSponsoredMessage`](../../method/messages.reportSponsoredMessage/README.md) , [`messages.viewSponsoredMessage`](../../method/messages.viewSponsoredMessage/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Changed
* [Layer 192](../../layer/192/README.md) : Added

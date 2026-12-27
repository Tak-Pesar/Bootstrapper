[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / viewSponsoredMessage

# messages.viewSponsoredMessage

Mark a specific sponsored message as read

```tl
messages.viewSponsoredMessage#269e3643 random_id:bytes = Bool;
```

* ID : `#269e3643`
* Schema : API , Layer 233
* Added : [Layer 192](../../layer/192/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.viewSponsoredMessage/](https://tl.liveproto.dev/method/messages.viewSponsoredMessage/)
* Telegram docs : [core.telegram.org/method/messages.viewSponsoredMessage](https://core.telegram.org/method/messages.viewSponsoredMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `random_id` | `bytes` | Required | The ad's unique ID. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md) , [`messages.getSponsoredMessages`](../../method/messages.getSponsoredMessages/README.md) , [`messages.reportSponsoredMessage`](../../method/messages.reportSponsoredMessage/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Changed
* [Layer 192](../../layer/192/README.md) : Added

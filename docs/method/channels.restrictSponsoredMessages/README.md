[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / restrictSponsoredMessages

# channels.restrictSponsoredMessages

Disable ads on the specified channel, for all users

```tl
channels.restrictSponsoredMessages#9ae91519 channel:InputChannel restricted:Bool = Updates;
```

* ID : `#9ae91519`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.restrictSponsoredMessages/](https://tl.liveproto.dev/method/channels.restrictSponsoredMessages/)
* Telegram docs : [core.telegram.org/method/channels.restrictSponsoredMessages](https://core.telegram.org/method/channels.restrictSponsoredMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The channel |
| `restricted` | [`Bool`](../../type/Bool/README.md) | Required | Whether to disable or re-enable ads |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Related

[`channels.deleteMessages`](../../method/channels.deleteMessages/README.md) , [`channels.getMessages`](../../method/channels.getMessages/README.md) , [`channels.exportMessageLink`](../../method/channels.exportMessageLink/README.md) , [`channels.getMessageAuthor`](../../method/channels.getMessageAuthor/README.md) , [`channels.readMessageContents`](../../method/channels.readMessageContents/README.md) , [`channels.updatePaidMessagesPrice`](../../method/channels.updatePaidMessagesPrice/README.md) , [`channels.toggleViewForumAsMessages`](../../method/channels.toggleViewForumAsMessages/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added

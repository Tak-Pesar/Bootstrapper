[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / updatePaidMessagesPrice

# channels.updatePaidMessagesPrice

Enable or disable paid messages in this supergroup or monoforum

```tl
channels.updatePaidMessagesPrice#4b12327b flags:# broadcast_messages_allowed:flags.0?true channel:InputChannel send_paid_messages_stars:long = Updates;
```

* ID : `#4b12327b`
* Schema : API , Layer 233
* Added : [Layer 200](../../layer/200/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.updatePaidMessagesPrice/](https://tl.liveproto.dev/method/channels.updatePaidMessagesPrice/)
* Telegram docs : [core.telegram.org/method/channels.updatePaidMessagesPrice](https://core.telegram.org/method/channels.updatePaidMessagesPrice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `broadcast_messages_allowed` | `true` | Flag `flags.0` | Only usable for channels, enables or disables the associated monoforum aka direct messages |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Pass the supergroup ID for supergroups and the ID of the channel to modify the setting in the associated monoforum |
| `send_paid_messages_stars` | `long` | Required | Specifies the required amount of Telegram Stars users must pay to send messages to the supergroup or monoforum |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_MONOFORUM_UNSUPPORTED` | Monoforums do not support this feature |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `STARS_AMOUNT_INVALID` | The specified amount in stars is invalid |

## Related

[`channels.deleteMessages`](../../method/channels.deleteMessages/README.md) , [`channels.getMessages`](../../method/channels.getMessages/README.md) , [`channels.exportMessageLink`](../../method/channels.exportMessageLink/README.md) , [`channels.getMessageAuthor`](../../method/channels.getMessageAuthor/README.md) , [`channels.readMessageContents`](../../method/channels.readMessageContents/README.md) , [`channels.restrictSponsoredMessages`](../../method/channels.restrictSponsoredMessages/README.md) , [`channels.toggleViewForumAsMessages`](../../method/channels.toggleViewForumAsMessages/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Added

[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / exportMessageLink

# channels.exportMessageLink

Get link and embed info of a message in a channel/supergroup

```tl
channels.exportMessageLink#e63fadeb flags:# grouped:flags.0?true thread:flags.1?true channel:InputChannel id:int = ExportedMessageLink;
```

* ID : `#e63fadeb`
* Schema : API , Layer 233
* Added : [Layer 48](../../layer/48/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.exportMessageLink/](https://tl.liveproto.dev/method/channels.exportMessageLink/)
* Telegram docs : [core.telegram.org/method/channels.exportMessageLink](https://core.telegram.org/method/channels.exportMessageLink)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `grouped` | `true` | Flag `flags.0` | Whether to include other grouped media (for albums) |
| `thread` | `true` | Flag `flags.1` | Whether to also include a thread ID, if available, inside of the link |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel |
| `id` | `int` | Required | Message ID |

## Result

[`ExportedMessageLink`](../../type/ExportedMessageLink/README.md)

Constructors that can be returned : [`exportedMessageLink`](../../constructor/exportedMessageLink/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`channels.deleteMessages`](../../method/channels.deleteMessages/README.md) , [`channels.getMessages`](../../method/channels.getMessages/README.md) , [`channels.getMessageAuthor`](../../method/channels.getMessageAuthor/README.md) , [`channels.readMessageContents`](../../method/channels.readMessageContents/README.md) , [`channels.restrictSponsoredMessages`](../../method/channels.restrictSponsoredMessages/README.md) , [`channels.updatePaidMessagesPrice`](../../method/channels.updatePaidMessagesPrice/README.md) , [`channels.toggleViewForumAsMessages`](../../method/channels.toggleViewForumAsMessages/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 74](../../layer/74/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Added
